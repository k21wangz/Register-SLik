<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $logo = GeneralSetting::where('key', 'logo_path')->value('value');
        return view('settings.index', compact('logo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $oldLogo = GeneralSetting::where('key', 'logo_path')->value('value');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('logo')->store('uploads/settings', 'public');
            
            GeneralSetting::updateOrCreate(
                ['key' => 'logo_path'],
                ['value' => $path]
            );
        }

        return back()->with('success', 'Logo berhasil diperbarui.');
    }
}
