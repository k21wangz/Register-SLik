<?php

namespace App\Http\Controllers;

use App\Models\SlikRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SlikRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = SlikRequest::latest();

        if ($request->has('status')) {
            if ($request->status == 'need_dukcapil') {
                $query->where('status', 'New');
            } elseif ($request->status == 'need_slik') {
                $query->whereIn('status', ['Dukcapil Valid', 'Dukcapil Invalid']);
            } elseif ($request->status == 'completed') {
                $query->where('status', 'SLIK Done');
            }
        }

        // Search feature
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('applicant_name', 'like', "%{$search}%")
                  ->orWhere('register_number', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(10);
        $counts = [
            'total' => SlikRequest::count(),
            'need_dukcapil' => SlikRequest::where('status', 'New')->count(),
            'need_slik' => SlikRequest::whereIn('status', ['Dukcapil Valid', 'Dukcapil Invalid'])->count(),
            'completed' => SlikRequest::where('status', 'SLIK Done')->count(),
        ];

        return view('slik.index', compact('requests', 'counts'));
    }

    public function create()
    {
        $user = auth()->user();
        $aos = [];
        
        if ($user->role === 'CS') {
            $aos = \App\Models\User::where('branch_code', $user->branch_code)
                    ->where('role', 'AO')
                    ->get();
        }

        return view('slik.create', compact('aos'));
    }

    public function reapply(SlikRequest $slik)
    {
        return view('slik.create', ['replicateFrom' => $slik]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        // Determines Rules based on Type
        if ($request->jenis_permohonan === 'Perusahaan') {
            $rules = [
                'applicant_name' => 'required|string|max:255', // Nama Perusahaan
                'nik_pemohon' => 'required|string|max:50', // NPWP (reuse nik column)
                'file_npwp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
                
                // Optional Fields
                'tempat_lahir' => 'nullable|string', // Tempat Pendirian
                'tanggal_lahir' => 'nullable|date', // Tanggal Pendirian
                'plafond' => 'nullable|numeric',
                'kategori_kredit' => 'nullable|string',
                
                // Nullable for Company
                'ktp' => 'nullable',
                'kk' => 'nullable',
                'ktp_pasangan' => 'nullable',
                'buku_nikah' => 'nullable',
                'surat_bersedia' => 'nullable',
                'supporting_docs.*' => 'nullable|image|max:10240',
            ];
        } else {
             $rules = [
                'applicant_name' => 'required|string|max:255',
                'ktp' => 'required|image|max:10240',
                'ktp_pasangan' => 'nullable|image|max:10240',
                // 'kk' is nullable by default here, enforced below based on logic
                'kk' => 'nullable|image|max:10240', 
                'buku_nikah' => 'nullable|image|max:10240',
                'surat_bersedia' => 'required|image|max:10240',
                'supporting_docs.*' => 'nullable|image|max:10240',
            ];
             // Enforce KK Required ONLY for Konvensional & Karisma
            if (in_array($request->jenis_permohonan, ['Konvensional', 'Karisma'])) {
                 $rules['kk'] = 'required|image|max:10240';
            }
        }

        // --- Logic to Relax Rules if Existing Files are Used (Re-Apply) ---
        $fileKeys = ['ktp', 'ktp_pasangan', 'kk', 'buku_nikah', 'surat_bersedia', 'file_npwp'];
        foreach($fileKeys as $key) {
            $existingInput = 'existing_' . $key;
            if ($request->filled($existingInput)) {
                // If we have an existing file, the upload becomes optional
                if (isset($rules[$key])) {
                    // Remove 'required'
                    $rules[$key] = str_replace('required|', 'nullable|', $rules[$key]);
                    $rules[$key] = str_replace('required', 'nullable', $rules[$key]);
                }
            }
        }
        // ------------------------------------------------------------------

        if ($user->role === 'CS') {
            $rules['ao_selection'] = 'required|string'; // Can be 'wic' or AO ID
        }

        $request->validate($rules);
        
        $branch = $user->branch_code ?? 'KP';
        
        // Determine AO Name
        $aoName = $user->name;
        if ($user->role === 'CS') {
            if ($request->ao_selection === 'wic') {
                $aoName = 'WIC ' . $branch;
            } else {
                $selectedAo = \App\Models\User::find($request->ao_selection);
                $aoName = $selectedAo ? $selectedAo->name : 'Unknown AO';
            }
        } else {
            // If logged in as AO, name is already set above
            $request->validate(['ao_name' => 'nullable']); // Just to safe keep if form sends it, but we ignore
        }

        // Generate Register Number
        $romans = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X', 11=>'XI', 12=>'XII'];
        $monthRoman = $romans[date('n')];
        $year = date('Y');
        $day = date('d');
        
        if ($request->jenis_permohonan === 'Audit Internal') {
            // Count for current year
            $auditCount = SlikRequest::whereYear('created_at', $year)
                                    ->where('jenis_permohonan', 'Audit Internal')
                                    ->count() + 1;
            $sequence = str_pad($auditCount, 3, '0', STR_PAD_LEFT);
            $registerNumber = "012/DIR/SK/SDM/{$monthRoman}/{$year}/{$sequence}";

        } elseif ($request->jenis_permohonan === 'Calon Karyawan') {
            // Count for current year
            $calonCount = SlikRequest::whereYear('created_at', $year)
                                    ->where('jenis_permohonan', 'Calon Karyawan')
                                    ->count() + 1;
            $sequence = str_pad($calonCount, 3, '0', STR_PAD_LEFT);
            $registerNumber = "015/DIR/SK/SDM/{$monthRoman}/{$year}/{$sequence}";

        } elseif ($request->jenis_permohonan === 'Karisma') {
            // New Logic for Karisma: Independent Sequence, Unique Format
            // Count for current year
            $karismaCount = SlikRequest::whereYear('created_at', $year)
                                       ->where('jenis_permohonan', 'Karisma')
                                       ->count();
            
            do {
                $karismaCount++;
                $sequence = str_pad($karismaCount, 4, '0', STR_PAD_LEFT);
                $registerNumber = "{$day}{$sequence}/KARISMA/{$branch}/{$monthRoman}/{$year}";
                $exists = SlikRequest::where('register_number', $registerNumber)->exists();
            } while ($exists);

        } else {
            // Standard Format (Konvensional, Perusahaan, etc)
            // Count for current year, excluding special types
            $baseQuery = SlikRequest::whereYear('created_at', $year)
                                    ->where(function($q) {
                                        $q->whereNotIn('jenis_permohonan', ['Audit Internal', 'Calon Karyawan', 'Karisma'])
                                          ->orWhereNull('jenis_permohonan');
                                    });
            
            $count = $baseQuery->count();
            
            do {
                $count++;
                $sequence = str_pad($count, 4, '0', STR_PAD_LEFT);
                $registerNumber = "{$day}{$sequence}/{$branch}/{$monthRoman}/{$year}";
                $exists = SlikRequest::where('register_number', $registerNumber)->exists();
            } while ($exists);
        }

        // Handle File Uploads
        // $fileKeys defined above
        $uploadedPaths = []; // Absolute paths for PDF
        $relativePaths = []; // Relative paths for DB

        foreach ($fileKeys as $key) {
             // For file_npwp, input name is 'file_npwp'
             $inputName = $key;
             $existingKey = 'existing_' . $key;
             
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $path = $file->store('uploads/temp', 'public');
                $relativePaths[$key] = $path;
                $uploadedPaths[$key] = storage_path('app/public/' . $path);
            } elseif ($request->filled($existingKey)) {
                // Reuse Existing
                $path = $request->input($existingKey);
                // Check if file still exists
                if (Storage::disk('public')->exists($path)) {
                     $relativePaths[$key] = $path;
                     $uploadedPaths[$key] = storage_path('app/public/' . $path);
                }
            }
        }
        
        if ($request->hasFile('supporting_docs')) {
            foreach ($request->file('supporting_docs') as $file) {
                $path = $file->store('uploads/temp', 'public');
                $relativePaths['supporting_docs'][] = $path;
                $uploadedPaths['supporting_docs'][] = storage_path('app/public/' . $path);
            }
        }
        // reuse supporting docs? Let's skip complex logic for array now unless requested. User only mentioned simple reuse.
        // But if we want to be nice:
        if ($request->filled('existing_supporting_docs')) {
             $existingDocs = json_decode($request->input('existing_supporting_docs'), true);
             if (is_array($existingDocs)) {
                 foreach ($existingDocs as $docRequest) {
                     if (Storage::disk('public')->exists($docRequest)) {
                         $relativePaths['supporting_docs'][] = $docRequest;
                         $uploadedPaths['supporting_docs'][] = storage_path('app/public/' . $docRequest);
                     }
                 }
             }
        }

        // Generate Merged PDF via View
        // ...

        // Generate Merged PDF via View
        // For Company, we might pass 'npwp' image/pdf. If PDF, we can't easily merge with dompdf simply. 
        // For now, let's assume if it's image it merges. If PDF, we might just store the file and maybe not merge or handle differently?
        // Simplicity: Attempt merge. If PDF file, dompdf can't embed PDF directly easily without conversion. 
        // User said "upload saja foto npwp atau file pdf nya".
        // Let's Just generate PDF cover/details for now.
        
        $pdfData = [
             'register_number' => $registerNumber,
                'applicant_name' => $request->applicant_name,
                'date' => now()->format('d F Y')
        ];
        
        $pdf = Pdf::loadView('pdf.merged_documents', [
            'images' => $uploadedPaths,
            'data' => $pdfData
        ]);
        
        $fileName = 'slik_' . str_replace('/', '_', $registerNumber) . '.pdf';
        $pdfPath = 'slik_pdfs/' . $fileName;
        Storage::disk('public')->put($pdfPath, $pdf->output());

        // Create Record
        // Logic for Initial Status
        $initialStatus = 'New';
        $dukcapilStatus = null;
        
        // 1. Check if Re-SLIK (Reapply) and Data Unchanged
        if ($request->filled('replicate_source_id')) {
            $sourceRequest = SlikRequest::find($request->replicate_source_id);
            if ($sourceRequest) {
                // Check for critical data changes
                $dataChanged = false;
                
                // Text Fields
                if ($sourceRequest->applicant_name !== $request->applicant_name) $dataChanged = true;
                if ($sourceRequest->nik_pemohon !== $request->nik_pemohon) $dataChanged = true;
                
                // File Fields (If new file uploaded, it counts as change)
                if ($request->hasFile('ktp')) $dataChanged = true;
                if ($request->hasFile('kk')) $dataChanged = true;
                
                // If NO critical changes, Skip Dukcapil (inherit validity or auto-valid)
                if (!$dataChanged) {
                    $initialStatus = 'Dukcapil Valid';
                    $dukcapilStatus = 'Valid'; 
                }
            }
        }
        
        // 2. Override for types that NEVER need Dukcapil
        // Calon Karyawan & Audit Internal & Perusahaan don't need Dukcapil Check
        if (in_array($request->jenis_permohonan, ['Calon Karyawan', 'Audit Internal', 'Perusahaan'])) {
            $initialStatus = 'Dukcapil Valid';
            $dukcapilStatus = 'Valid'; 
        }

        SlikRequest::create([
            'register_number' => $registerNumber,
            'applicant_name' => $request->applicant_name,
            'request_date' => now(),
            'ao_name' => $aoName,
            'branch_code' => $branch,
            'merged_file_path' => $pdfPath,
            'user_id' => $user->id,
            'status' => $initialStatus,
            'dukcapil_status' => $dukcapilStatus,
            
            // New Fields
            'jenis_permohonan' => $request->jenis_permohonan,
            'nik_pemohon' => $request->nik_pemohon, // Stores NPWP for Company
            'status_pernikahan' => $request->status_pernikahan,
            'nama_pasangan' => $request->nama_pasangan,
            'nik_pasangan' => $request->nik_pasangan,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'plafond' => $request->plafond,
            'jangka_waktu' => $request->jangka_waktu,
            'tujuan_pinjaman' => $request->tujuan_pinjaman,
            'agunan' => $request->agunan, // Automatically casted to array/json by model
            'kategori_kredit' => $request->kategori_kredit, // Stores Baru/Bukan for Company

            'file_ktp' => $relativePaths['ktp'] ?? null,
            'file_ktp_pasangan' => $relativePaths['ktp_pasangan'] ?? null,
            'file_kk' => $relativePaths['kk'] ?? null,
            'file_buku_nikah' => $relativePaths['buku_nikah'] ?? null,
            'file_surat_bersedia' => $relativePaths['surat_bersedia'] ?? null,
            'file_npwp' => $relativePaths['file_npwp'] ?? null, // New Field
            'file_supporting_docs' => isset($relativePaths['supporting_docs']) ? json_encode($relativePaths['supporting_docs']) : null,
        ]);

        return redirect()->route('slik.index')->with('success', 'Permohonan berhasil dibuat. Register No: ' . $registerNumber);
    }
    
    public function show(SlikRequest $slik)
    {
        return view('slik.show', ['slikRequest' => $slik]);
    }

    public function updateDukcapil(Request $request, SlikRequest $slikRequest)
    {
        $request->validate([
            'dukcapil_status' => 'required|in:Valid,Invalid',
            'dukcapil_diff_file' => 'required_if:dukcapil_status,Invalid|image|max:2048',
        ]);

        $slikRequest->dukcapil_status = $request->dukcapil_status;
        $slikRequest->dukcapil_checked_by = auth()->id();
        $slikRequest->dukcapil_checked_at = now();

        if ($request->dukcapil_status === 'Invalid' && $request->hasFile('dukcapil_diff_file')) {
            $path = $request->file('dukcapil_diff_file')->store('uploads/dukcapil_diff', 'public');
            $slikRequest->dukcapil_diff_file_path = $path;
            $slikRequest->status = 'Dukcapil Invalid';
        } else {
            $slikRequest->status = 'Dukcapil Valid';
        }
        
        $slikRequest->save();

        return back()->with('success', 'Status Dukcapil diperbarui.');
    }

    public function uploadSlikResult(Request $request, SlikRequest $slikRequest)
    {
        $request->validate([
            'slik_result_file' => 'required|file|mimes:pdf,zip,rar,jpg,png|max:10240',
        ]);

        $path = $request->file('slik_result_file')->store('slik_results', 'public');
        
        $slikRequest->slik_result_file_path = $path;
        $slikRequest->slik_checked_by = auth()->id();
        $slikRequest->slik_checked_at = now();
        $slikRequest->status = 'SLIK Done';
        $slikRequest->save();

        return back()->with('success', 'Hasil SLIK berhasil diupload.');
    }

    public function viewPdf(SlikRequest $slik)
    {
        if (!$slik->merged_file_path || !Storage::disk('public')->exists($slik->merged_file_path)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($slik->merged_file_path);

        // Clear output buffer to prevent corruption
        if (ob_get_length()) ob_end_clean();

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
    public function checkNik(Request $request)
    {
        $nik = $request->input('nik');
        if (!$nik) {
            return response()->json(['exists' => false]);
        }

        $asApplicant = SlikRequest::where('nik_pemohon', $nik)
            ->latest()
            ->get(['register_number', 'applicant_name', 'created_at', 'status', 'ao_name']);

        $asSpouse = SlikRequest::where('nik_pasangan', $nik)
            ->latest()
            ->get(['register_number', 'applicant_name', 'nama_pasangan', 'created_at', 'status', 'ao_name']);

        $results = [];

        foreach ($asApplicant as $item) {
            $results[] = [
                'role' => 'Pemohon',
                'name' => $item->applicant_name,
                'register' => $item->register_number,
                'date' => $item->created_at->format('d-m-Y'),
                'status' => $item->status,
                'ao' => $item->ao_name
            ];
        }

        foreach ($asSpouse as $item) {
            $results[] = [
                'role' => 'Pasangan',
                'name' => $item->nama_pasangan . ' (Pemohon: ' . $item->applicant_name . ')',
                'register' => $item->register_number,
                'date' => $item->created_at->format('d-m-Y'),
                'status' => $item->status,
                'ao' => $item->ao_name
            ];
        }

        if (count($results) > 0) {
            return response()->json(['exists' => true, 'data' => $results]);
        }

        return response()->json(['exists' => false]);
    }

    public function downloadChecklist(SlikRequest $slik)
    {
        $logo = \App\Models\GeneralSetting::where('key', 'logo_path')->value('value');
        $logoPath = $logo ? storage_path('app/public/' . $logo) : null;
        
        $pdf = Pdf::loadView('pdf.checklist_dokumen', [
            'slikRequest' => $slik,
            'logoPath' => $logoPath
        ]);
        
        $fileName = 'Checklist_' . str_replace('/', '-', $slik->register_number) . '.pdf';
        
        return $pdf->download($fileName);
    }
}
