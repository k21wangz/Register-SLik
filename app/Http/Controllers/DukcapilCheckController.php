<?php

namespace App\Http\Controllers;

use App\Models\DukcapilCheck;
use App\Models\SlikRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DukcapilCheckController extends Controller
{
    public function store(Request $request, SlikRequest $slikRequest)
    {
        $request->validate([
            'status' => 'required|in:Valid,Invalid',
            'proof_files' => 'required_if:status,Invalid|array',
            'proof_files.*' => 'image|max:5120', // 5MB max per image
            'notes' => 'nullable|string',
        ]);

        $proofPaths = [];
        if ($request->hasFile('proof_files')) {
            foreach ($request->file('proof_files') as $file) {
                $proofPaths[] = $file->store('uploads/dukcapil_diff', 'public');
            }
        }

        // Create Check History
        $check = DukcapilCheck::create([
            'slik_request_id' => $slikRequest->id,
            'user_id' => auth()->id(),
            'status' => $request->status,
            'notes' => $request->notes,
            'proof_file_path' => !empty($proofPaths) ? json_encode($proofPaths) : null,
        ]);

        // Update Parent Status
        $slikRequest->status = $request->status === 'Valid' ? 'Dukcapil Valid' : 'Dukcapil Invalid';
        $slikRequest->dukcapil_status = $request->status;
        $slikRequest->dukcapil_checked_by = auth()->id();
        $slikRequest->dukcapil_checked_at = now();
        // For backward compatibility or just taking the first one if multiple
        $slikRequest->dukcapil_diff_file_path = !empty($proofPaths) ? $proofPaths[0] : null; 
        $slikRequest->save();

        return back()->with('success', 'Hasil verifikasi Dukcapil berhasil disimpan.');
    }

    public function destroy(DukcapilCheck $dukcapilCheck)
    {
        $slikRequest = $dukcapilCheck->slik_request_id; // Get parent ID
        
        // Check permissions: only the creator or admin can delete
        if (auth()->id() !== $dukcapilCheck->user_id && auth()->user()->role !== 'Admin') {
            return back()->with('error', 'Unauthorized action.');
        }

        $dukcapilCheck->delete();

        // Re-calculate parent status
        $latestCheck = DukcapilCheck::where('slik_request_id', $slikRequest)->latest()->first();
        $parent = \App\Models\SlikRequest::find($slikRequest);

        if ($latestCheck) {
            $parent->dukcapil_status = $latestCheck->status;
            $parent->status = $latestCheck->status === 'Valid' ? 'Dukcapil Valid' : 'Dukcapil Invalid';
            $parent->dukcapil_checked_by = $latestCheck->user_id;
            $parent->dukcapil_checked_at = $latestCheck->created_at;
            
            // Handle proof path (can be string or JSON)
            $proof = $latestCheck->proof_file_path;
            if ($proof && ($json = json_decode($proof)) && is_array($json)) {
                 $proof = $json[0] ?? null;
            }
            $parent->dukcapil_diff_file_path = $proof;
        } else {
            // No checks left, revert to New
            $parent->dukcapil_status = null;
            $parent->status = 'New';
            $parent->dukcapil_checked_by = null;
            $parent->dukcapil_checked_at = null;
            $parent->dukcapil_diff_file_path = null;
        }
        $parent->save();

        return back()->with('success', 'Riwayat verifikasi berhasil dihapus.');
    }
}
