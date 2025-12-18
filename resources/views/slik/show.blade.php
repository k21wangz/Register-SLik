<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Permohonan SLIK') }} <span class="text-indigo-600">#{{ $slikRequest->register_number }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Detail Informasi -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Informasi Permohonan</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-gray-600 block text-sm">Nomor Register</span>
                                <span class="font-medium text-lg">{{ $slikRequest->register_number }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600 block text-sm">{{ $slikRequest->jenis_permohonan === 'Perusahaan' ? 'Nama Perusahaan' : 'Nama Pemohon' }}</span>
                                <span class="font-medium">{{ $slikRequest->applicant_name }}</span>
                            </div>
                             <div>
                                <span class="text-gray-600 block text-sm">Tanggal Request</span>
                                <span class="font-medium">{{ \Carbon\Carbon::parse($slikRequest->request_date)->translatedFormat('d F Y') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600 block text-sm">Request Oleh (AO)</span>
                                <span class="font-medium">{{ $slikRequest->ao_name }}</span>
                            </div>
                             <div>
                                <span class="text-gray-600 block text-sm">Cabang</span>
                                <span class="font-medium">{{ $slikRequest->branch_code }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600 block text-sm">Status Saat Ini</span>
                                <span class="px-2 py-1 rounded text-xs font-bold text-white
                                    {{ $slikRequest->status === 'New' ? 'bg-blue-500' : '' }}
                                    {{ $slikRequest->status === 'Dukcapil Valid' ? 'bg-yellow-500' : '' }}
                                    {{ $slikRequest->status === 'Dukcapil Invalid' ? 'bg-red-500' : '' }}
                                    {{ $slikRequest->status === 'SLIK Done' ? 'bg-green-500' : '' }}
                                ">
                                    {{ $slikRequest->status }}
                                </span>
                            </div>
                            
                            <!-- Additional Applicant Info -->
                            @if($slikRequest->nik_pemohon)
                            <div>
                                <span class="text-gray-600 block text-sm">{{ $slikRequest->jenis_permohonan === 'Perusahaan' ? 'NPWP' : 'NIK Pemohon' }}</span>
                                <span class="font-medium">{{ $slikRequest->nik_pemohon }}</span>
                            </div>
                            @endif
                            
                            @if($slikRequest->tempat_lahir || $slikRequest->tanggal_lahir)
                            <div>
                                <span class="text-gray-600 block text-sm">{{ $slikRequest->jenis_permohonan === 'Perusahaan' ? 'Tempat, Tanggal Pendirian' : 'Tempat, Tanggal Lahir' }}</span>
                                <span class="font-medium">
                                    {{ $slikRequest->tempat_lahir }}
                                    @if($slikRequest->tempat_lahir && $slikRequest->tanggal_lahir), @endif
                                    {{ $slikRequest->tanggal_lahir ? $slikRequest->tanggal_lahir->translatedFormat('d F Y') : '' }}
                                </span>
                            </div>
                            @endif

                            @if($slikRequest->alamat)
                            <div>
                                <span class="text-gray-600 block text-sm">Alamat</span>
                                <span class="font-medium">{{ $slikRequest->alamat }}</span>
                            </div>
                            @endif

                            @if($slikRequest->status_pernikahan)
                            <div>
                                <span class="text-gray-600 block text-sm">Status Pernikahan</span>
                                <span class="font-medium">{{ $slikRequest->status_pernikahan }}</span>
                            </div>
                            @endif

                             @if($slikRequest->nama_pasangan)
                            <div>
                                <span class="text-gray-600 block text-sm">Nama Pasangan</span>
                                <span class="font-medium">{{ $slikRequest->nama_pasangan }}</span>
                            </div>
                            @endif

                            @if($slikRequest->nik_pasangan)
                            <div>
                                <span class="text-gray-600 block text-sm">NIK Pasangan</span>
                                <span class="font-medium">{{ $slikRequest->nik_pasangan }}</span>
                            </div>
                            @endif

                            <div class="border-t my-2"></div>

                            <div>
                                <span class="text-gray-600 block text-sm">Jenis Permohonan</span>
                                <span class="font-medium">{{ $slikRequest->jenis_permohonan }}</span>
                            </div>

                            @if($slikRequest->kategori_kredit)
                            <div>
                                <span class="text-gray-600 block text-sm">{{ $slikRequest->jenis_permohonan === 'Perusahaan' ? 'Status Kredit' : 'Kategori Kredit' }}</span>
                                <span class="font-medium">{{ $slikRequest->kategori_kredit }}</span>
                            </div>
                            @endif

                            @if($slikRequest->plafond)
                            <div>
                                <span class="text-gray-600 block text-sm">{{ $slikRequest->jenis_permohonan === 'Perusahaan' ? 'Nominal Peminjaman' : 'Plafond' }}</span>
                                <span class="font-medium">Rp {{ number_format($slikRequest->plafond, 0, ',', '.') }}</span>
                            </div>
                            @endif

                            @if($slikRequest->jangka_waktu)
                            <div>
                                <span class="text-gray-600 block text-sm">Jangka Waktu</span>
                                <span class="font-medium">{{ $slikRequest->jangka_waktu }} Bulan</span>
                            </div>
                            @endif

                            @if($slikRequest->tujuan_pinjaman)
                            <div>
                                <span class="text-gray-600 block text-sm">Tujuan Pinjaman</span>
                                <span class="font-medium">{{ $slikRequest->tujuan_pinjaman }}</span>
                            </div>
                            @endif

                            @if($slikRequest->agunan && is_array($slikRequest->agunan) && count($slikRequest->agunan) > 0)
                            <div>
                                <span class="text-gray-600 block text-sm">Agunan</span>
                                <ul class="list-disc ml-5 font-medium">
                                    @foreach($slikRequest->agunan as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            
                            <!-- PDF Viewer -->
                            <!-- PDF Viewer -->
                            @if($slikRequest->merged_file_path)
                                <div class="mt-6 mb-6">
                                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded border">
                                        <div>
                                            <h4 class="font-bold text-gray-700">Dokumen PDF Tergabung</h4>
                                            <p class="text-xs text-gray-500">Klik tombol di kanan untuk melihat PDF lengkap.</p>
                                        </div>
                                        <a href="{{ route('slik.viewPdf', $slikRequest->id) }}" target="_blank" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition flex items-center shadow-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            Buka PDF (Tab Baru)
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Individual Images Gallery -->
                            <div class="mt-6 border-t pt-6">
                                <h4 class="font-bold mb-4 text-lg">Dokumen Asli (Gambar)</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @php
                                        $files = [
                                            'KTP Pemohon' => $slikRequest->file_ktp,
                                            'KTP Pasangan' => $slikRequest->file_ktp_pasangan,
                                            'Kartu Keluarga' => $slikRequest->file_kk,
                                            'Buku Nikah' => $slikRequest->file_buku_nikah,
                                            'Surat Bersedia' => $slikRequest->file_surat_bersedia,
                                        ];
                                        // Specific for Company
                                        if($slikRequest->jenis_permohonan === 'Perusahaan') {
                                           $files = [
                                                'NPWP Perusahaan' => $slikRequest->file_npwp
                                           ];
                                        }
                                    @endphp
                                    @foreach($files as $label => $path)
                                        @if($path)
                                        <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                                            <div class="bg-gray-100 px-3 py-2 border-b text-sm font-semibold text-gray-700">{{ $label }}</div>
                                            <div class="p-2 bg-white flex justify-center">
                                                <a href="{{ Storage::url($path) }}" target="_blank">
                                                    <!-- Check if image or pdf -->
                                                    @if(Str::endsWith(strtolower($path), '.pdf'))
                                                        <div class="h-32 flex flex-col items-center justify-center text-red-500">
                                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                            <span class="text-sm font-bold mt-2">Buka PDF</span>
                                                        </div>
                                                    @else
                                                        <img src="{{ Storage::url($path) }}" class="max-h-48 w-auto object-contain hover:scale-105 transition duration-300">
                                                    @endif
                                                </a>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>

                                @if($slikRequest->file_supporting_docs)
                                    <div class="mt-6">
                                        <h5 class="font-bold mb-3 text-gray-700">Dokumen Pendukung Lainnya</h5>
                                        <div class="flex gap-4 flex-wrap">
                                            @foreach(json_decode($slikRequest->file_supporting_docs) ?? [] as $path)
                                                <a href="{{ Storage::url($path) }}" target="_blank" class="block border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition bg-white p-1">
                                                    <img src="{{ Storage::url($path) }}" class="h-32 w-auto object-cover">
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>


                        </div>
                    </div>

                    <!-- Action Area -->
                    <div class="border-l pl-6">
                        
                        <div class="mb-6">
                            <a href="{{ route('slik.reapply', $slikRequest->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Ajukan Lagi (Re-SLIK)
                            </a>
                            
                            <a href="{{ route('slik.checklist', $slikRequest->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 ml-2 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Cetak Ceklis
                            </a>
                             <p class="text-xs text-gray-500 mt-2">Gunakan tombol ini untuk membuat permohonan baru dengan data yang sama.</p>
                        </div>

                        <!-- Shared Dukcapil Check History (Visible to CS, Admin, IT) -->
                        @if($slikRequest->dukcapilChecks->count() > 0)
                            <div class="mb-6 space-y-4">
                                <h3 class="text-lg font-bold text-indigo-600">Riwayat Verifikasi Dukcapil</h3>
                                @foreach($slikRequest->dukcapilChecks as $check)
                                    <div class="border rounded p-3 {{ $check->status === 'Valid' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }}">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <span class="font-bold {{ $check->status === 'Valid' ? 'text-green-700' : 'text-red-700' }}">
                                                    {{ $check->status == 'Valid' ? 'Sesuai / Valid' : 'Tidak Sesuai / Invalid' }}
                                                </span>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Oleh: {{ $check->checker->name }} <br>
                                                    Pada: {{ $check->created_at->format('d M Y H:i') }}
                                                </p>
                                                @if($check->notes)
                                                    <p class="text-sm mt-2">"{{ $check->notes }}"</p>
                                                @endif
                                            </div>
                                            @if(auth()->id() === $check->user_id || auth()->user()->role === 'Admin')
                                                <form action="{{ route('dukcapil-checks.destroy', $check) }}" method="POST" onsubmit="return confirm('Hapus hasil cek ini? Status akan kembali ke cek sebelumnya.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs underline">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                        @if($check->proof_file_path)
                                            <div class="mt-2">
                                                <p class="text-xs font-semibold mb-1">Bukti Ketidaksesuaian:</p>
                                                <div class="flex flex-wrap gap-2">
                                                    @php
                                                        $proofs = json_decode($check->proof_file_path);
                                                        // Fallback if not JSON (legacy data)
                                                        if (json_last_error() !== JSON_ERROR_NONE && !is_array($proofs)) {
                                                            $proofs = [$check->proof_file_path];
                                                        }
                                                    @endphp
                                                    @foreach($proofs as $proof)
                                                        <a href="{{ Storage::url($proof) }}" target="_blank" class="block border rounded overflow-hidden hover:opacity-75">
                                                            <img src="{{ Storage::url($proof) }}" class="h-16 w-auto object-cover">
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- 1. CS Dukcapil Check Form (Restricted) -->
                        @if(Auth::user()->role === 'CS' && Auth::user()->branch_code === $slikRequest->branch_code)
                            <div class="mb-6">
                                <h4 class="font-semibold text-sm mb-3 text-gray-700">Update Verifikasi Dukcapil</h4>

                            <!-- Form for New Check -->
                            <div class="bg-gray-50 p-4 rounded border">
                                <h4 class="font-semibold text-sm mb-3">Tambah Hasil Pengecekan Baru</h4>
                                <form action="{{ route('slik.updateDukcapil', $slikRequest) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Status Data Dukcapil</label>
                                        <select name="status" id="dukcapil_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                            <option value="">-- Pilih Hasil Cek --</option>
                                            <option value="Valid">Sesuai / Valid</option>
                                            <option value="Invalid">Tidak Sesuai / Invalid</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Catatan (Optional)</label>
                                        <textarea name="notes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="2" placeholder="Tambahkan catatan jika perlu..."></textarea>
                                    </div>

                                    <div id="invalid_reason_area" class="hidden">
                                        <label class="block text-sm font-medium text-gray-700">Upload Bukti Ketidaksesuaian (Bisa Lebih Dari Satu)</label>
                                        <input type="file" name="proof_files[]" multiple class="mt-1 block w-full border border-gray-300 rounded p-1">
                                        <p class="text-xs text-gray-500 mt-1">Gunakan Ctrl+Klik untuk memilih banyak gambar.</p>
                                    </div>

                                    <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Simpan Verifikasi
                                    </button>
                                </form>
                            </div>

                            <script>
                                document.getElementById('dukcapil_status').addEventListener('change', function() {
                                    if(this.value === 'Invalid') {
                                        document.getElementById('invalid_reason_area').classList.remove('hidden');
                                        document.querySelector('input[name="proof_files[]"]').required = true;
                                    } else {
                                        document.getElementById('invalid_reason_area').classList.add('hidden');
                                        document.querySelector('input[name="proof_files[]"]').required = false;
                                    }
                                });
                            </script>
                        </div>
                        @endif

                        <!-- 2. Admin/IT SLIK Process Area -->
                        @php
                            $canProcessSlik = false;
                            // Allow processing if Valid OR Invalid (User said Invalid is just "Difference", not Reject)
                            if (in_array($slikRequest->status, ['Dukcapil Valid', 'Dukcapil Invalid'])) {
                                if (Auth::user()->branch_code === 'KP') {
                                    // KP: IT or Admin
                                    if (in_array(Auth::user()->role, ['Admin', 'IT'])) $canProcessSlik = true;
                                } else {
                                    // Branch: Admin Only
                                    if (Auth::user()->role === 'Admin' && Auth::user()->branch_code === $slikRequest->branch_code) $canProcessSlik = true;
                                }
                            }
                        @endphp

                        @if($canProcessSlik)
                            <h3 class="text-lg font-bold mb-4 text-green-600">Proses SLIK</h3>
                            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                                <p class="text-sm text-blue-700">
                                    Status Dukcapil: <strong>{{ $slikRequest->status }}</strong>. 
                                    Anda tetap dapat memproses SLIK ini meskipun ada perbedaan data (Invalid).
                                </p>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Silakan lakukan pengecekan SLIK. Jika sudah selesai, upload hasil (PDF/Gambar) di bawah ini.</p>
                            
                            <form action="{{ route('slik.uploadSlikResult', $slikRequest) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Upload File Hasil (PDF/ZIP/RAR/Gambar):</label>
                                    <input type="file" name="slik_result_file" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-green-50 file:text-green-700
                                        hover:file:bg-green-100" required accept=".pdf,.zip,.rar,image/*">
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" style="background-color: #4f46e5; color: white; padding: 10px; display: block; width: 100%;" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Upload & Selesaikan Permohonan
                                    </button>
                                </div>
                            </form>
                        @endif

                        <!-- Status Display for Others/Done -->
                        @if($slikRequest->status === 'SLIK Done')
                            <div class="bg-green-50 border border-green-200 rounded p-4">
                                <h4 class="text-green-800 font-bold flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Selesai
                                </h4>
                                <p class="text-sm text-green-700 mt-2">Permohonan SLIK telah selesai diproses.</p>
                                <a href="{{ Storage::url($slikRequest->slik_result_file_path) }}" target="_blank" class="mt-3 block text-center bg-white border border-green-300 text-green-700 py-2 rounded hover:bg-green-50">
                                    Download Hasil SLIK
                                </a>
                            </div>
                        @endif

                         @if($slikRequest->status === 'Dukcapil Invalid' && !$canProcessSlik && $slikRequest->status !== 'SLIK Done')
                            <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                                <h4 class="text-yellow-800 font-bold">Terdapat Perbedaan Data Dukcapil</h4>
                                <p class="text-sm text-yellow-700 mt-2">Data Dukcapil dinyatakan tidak sesuai, namun proses tetap dapat dilanjutkan.</p>
                                <!-- Bukti Perbedaan Link (Updated to handle JSON/Legacy) -->
                                @if($slikRequest->dukcapil_diff_file_path)
                                     <a href="{{ Storage::url($slikRequest->dukcapil_diff_file_path) }}" target="_blank" class="mt-3 block text-center text-yellow-600 underline">
                                        Lihat Bukti Perbedaan
                                    </a>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
