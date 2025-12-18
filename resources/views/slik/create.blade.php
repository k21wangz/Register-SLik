<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Permohonan SLIK Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" x-data="{ 
                    jenis: '{{ old('jenis_permohonan', $replicateFrom->jenis_permohonan ?? 'Konvensional') }}', 
                    statusPernikahan: '{{ old('status_pernikahan', $replicateFrom->status_pernikahan ?? '') }}',
                    nikAlerts: { pemohon: null, pasangan: null },
                    async checkNik(val, type) {
                        if (!val || val.length < 5) { this.nikAlerts[type] = null; return; }
                        try {
                            let res = await fetch('{{ route('slik.checkNik') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ nik: val })
                            });
                            let data = await res.json();
                            this.nikAlerts[type] = data.exists ? data.data : null;
                        } catch (e) { console.error(e); }
                    }
                }">
                    <!-- Error Summary -->
                    @if ($errors->any())
                        <div class="bg-red-50 text-red-700 p-4 rounded mb-6 border border-red-200">
                            <strong>Terjadi Kesalahan:</strong>
                            <ul class="list-disc ml-5 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('slik.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @if(isset($replicateFrom))
                            <input type="hidden" name="replicate_source_id" value="{{ $replicateFrom->id }}">
                        @endif
                        
                        <!-- 1. Jenis & Sumber -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Permohonan</label>
                                <select name="jenis_permohonan" x-model="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="Konvensional" {{ old('jenis_permohonan') == 'Konvensional' ? 'selected' : '' }}>Konvensional (Kredit Umum)</option>
                                    <option value="Karisma" {{ old('jenis_permohonan') == 'Karisma' ? 'selected' : '' }}>Karisma (Kredit Channeling)</option>
                                    <option value="Calon Karyawan" {{ old('jenis_permohonan') == 'Calon Karyawan' ? 'selected' : '' }}>Calon Karyawan (SDM)</option>
                                    <option value="Audit Internal" {{ old('jenis_permohonan') == 'Audit Internal' ? 'selected' : '' }}>Audit Internal</option>
                                    <option value="Perusahaan" {{ old('jenis_permohonan') == 'Perusahaan' ? 'selected' : '' }}>Perusahaan (Badan Usaha)</option>
                                </select>
                            </div>
                            
                            @if(Auth::user()->role === 'CS')
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Sumber Request</label>
                                <select name="ao_selection" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="wic" {{ old('ao_selection') == 'wic' ? 'selected' : '' }}>WIC (Walk-In Customer)</option>
                                    <optgroup label="Pilih AO">
                                        @foreach(\App\Models\User::where('role', 'AO')->where('branch_code', Auth::user()->branch_code)->get() as $ao)
                                            <option value="{{ $ao->id }}" {{ old('ao_selection') == $ao->id ? 'selected' : '' }}>{{ $ao->name }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                            @else
                            <div>
                                <label class="block text-sm font-medium text-gray-700">AO / Pemohon</label>
                                <input type="text" value="{{ Auth::user()->name }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                            </div>
                            @endif
                        </div>

                        <!-- 2. Data Pemohon (Wajib) -->
                        <div class="pb-6 border-b">
                            <h3 class="text-lg font-medium text-gray-900 mb-4" x-text="jenis === 'Perusahaan' ? 'Data Perusahaan' : 'Data Pemohon'">Data Pemohon</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700" x-text="jenis === 'Perusahaan' ? 'Nama Perusahaan' : 'Nama Lengkap'">Nama Lengkap</label>
                                    <input type="text" name="applicant_name" value="{{ old('applicant_name', $replicateFrom->applicant_name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div x-show="jenis !== 'Calon Karyawan' && jenis !== 'Audit Internal' || jenis === 'Perusahaan'">
                                    <label class="block text-sm font-medium text-gray-700" x-text="jenis === 'Perusahaan' ? 'NPWP' : 'NIK'">NIK</label>
                                    <input type="text" name="nik_pemohon" value="{{ old('nik_pemohon', $replicateFrom->nik_pemohon ?? '') }}" @blur="checkNik($event.target.value, 'pemohon')" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :maxlength="jenis === 'Perusahaan' ? 20 : 16">
                                    
                                    {{-- Alert Area for NIK Pemohon --}}
                                    <template x-if="nikAlerts.pemohon">
                                        <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded text-sm text-yellow-800">
                                            <strong>Warning: NIK ini pernah terdaftar!</strong>
                                            <ul class="list-disc ml-5 mt-1 text-xs">
                                                <template x-for="item in nikAlerts.pemohon">
                                                    <li>
                                                        <span class="font-semibold" x-text="item.date"></span> 
                                                        - <span x-text="item.name"></span> 
                                                        (<span x-text="item.role"></span>) 
                                                        - Status: <span x-text="item.status"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </template>
                                </div>
           
                                <!-- Tempat/Tanggal Lahir OR Pendirian -->
                                <div x-show="jenis !== 'Audit Internal'">
                                    <label class="block text-sm font-medium text-gray-700" x-text="jenis === 'Perusahaan' ? 'Tempat Pendirian (Opsional)' : 'Tempat Lahir'">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $replicateFrom->tempat_lahir ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div x-show="jenis !== 'Audit Internal'">
                                    <label class="block text-sm font-medium text-gray-700" x-text="jenis === 'Perusahaan' ? 'Tanggal Pendirian (Opsional)' : 'Tanggal Lahir'">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($replicateFrom->tanggal_lahir) ? $replicateFrom->tanggal_lahir->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div class="col-span-2" x-show="jenis !== 'Calon Karyawan' && jenis !== 'Perusahaan'">
                                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                    <textarea name="alamat" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('alamat', $replicateFrom->alamat ?? '') }}</textarea>
                                </div>
                                
                                <div x-show="jenis !== 'Calon Karyawan' && jenis !== 'Perusahaan'">
                                    <label class="block text-sm font-medium text-gray-700">Status Pernikahan</label>
                                    <select name="status_pernikahan" x-model="statusPernikahan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Pilih --</option>
                                        <option value="Belum Menikah" {{ old('status_pernikahan') == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                        <option value="Menikah" {{ old('status_pernikahan') == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                                        <option value="Janda/Duda" {{ old('status_pernikahan') == 'Janda/Duda' ? 'selected' : '' }}>Janda/Duda</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Data Pasangan (Kondisional) -->
                        <div x-show="statusPernikahan === 'Menikah' && jenis !== 'Calon Karyawan' && jenis !== 'Perusahaan'" class="pb-6 border-b transition">
                             <h3 class="text-lg font-medium text-gray-900 mb-4">Data Pasangan</h3>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Pasangan</label>
                                    <input type="text" name="nama_pasangan" value="{{ old('nama_pasangan', $replicateFrom->nama_pasangan ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">NIK Pasangan</label>
                                    <input type="text" name="nik_pasangan" value="{{ old('nik_pasangan', $replicateFrom->nik_pasangan ?? '') }}" @blur="checkNik($event.target.value, 'pasangan')" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" maxlength="16">
                                    
                                    {{-- Alert Area for NIK Pasangan --}}
                                    <template x-if="nikAlerts.pasangan">
                                        <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded text-sm text-yellow-800">
                                            <strong>Warning: NIK Pasangan ini pernah terdaftar!</strong>
                                            <ul class="list-disc ml-5 mt-1 text-xs">
                                                <template x-for="item in nikAlerts.pasangan">
                                                    <li>
                                                        <span class="font-semibold" x-text="item.date"></span> 
                                                        - <span x-text="item.name"></span> 
                                                        (<span x-text="item.role"></span>) 
                                                        - Status: <span x-text="item.status"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Data Fasilitas Kredit (Khusus Konvensional/Karisma) -->
                        <div x-show="jenis === 'Konvensional' || jenis === 'Karisma' || jenis === 'Perusahaan'" class="pb-6 border-b transition">
                            <h3 class="text-lg font-medium text-gray-900 mb-4" x-text="jenis === 'Perusahaan' ? 'Detail Pengajuan' : 'Fasilitas Kredit'">Fasilitas Kredit</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700" x-text="jenis === 'Perusahaan' ? 'Status' : 'Kategori Kredit'">Kategori Kredit</label>
                                    <select name="kategori_kredit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="Baru" {{ old('kategori_kredit') == 'Baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="Lama" {{ old('kategori_kredit') == 'Lama' ? 'selected' : '' }} x-show="jenis === 'Perusahaan'">Lama</option>
                                        <option value="Mengulang Lunas" {{ old('kategori_kredit') == 'Mengulang Lunas' ? 'selected' : '' }} x-show="jenis !== 'Perusahaan'">Mengulang Lunas</option>
                                        <option value="Top Up" {{ old('kategori_kredit') == 'Top Up' ? 'selected' : '' }} x-show="jenis !== 'Perusahaan'">Top Up (Belum Lunas)</option>
                                        <option value="3R" {{ old('kategori_kredit') == '3R' ? 'selected' : '' }} x-show="jenis !== 'Perusahaan'">Restrukturisasi (3R)</option>
                                    </select>
                                </div>
                                <div x-show="jenis === 'Perusahaan' || jenis === 'Konvensional' || jenis === 'Karisma'">
                                    <label class="block text-sm font-medium text-gray-700">Nominal Peminjaman / Plafond (Opsional)</label>
                                    <input type="number" name="plafond" value="{{ old('plafond', $replicateFrom->plafond ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div x-show="jenis !== 'Perusahaan'">
                                    <label class="block text-sm font-medium text-gray-700">Jangka Waktu (Bulan)</label>
                                    <input type="number" name="jangka_waktu" value="{{ old('jangka_waktu', $replicateFrom->jangka_waktu ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div x-show="jenis !== 'Perusahaan'">
                                    <label class="block text-sm font-medium text-gray-700">Tujuan Pinjaman</label>
                                    <input type="text" name="tujuan_pinjaman" value="{{ old('tujuan_pinjaman', $replicateFrom->tujuan_pinjaman ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="mt-4" x-show="jenis !== 'Perusahaan'">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Agunan (Bisa pilih lebih dari satu)</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="SHM" {{ in_array('SHM', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>SHM / Tanah</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="BPKB Mobil" {{ in_array('BPKB Mobil', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>BPKB Mobil</span>
                                    </label>
                                     <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="BPKB Motor" {{ in_array('BPKB Motor', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>BPKB Motor</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="Deposito" {{ in_array('Deposito', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>Deposito / Tabungan</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="SK" {{ in_array('SK', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>SK Pegawai</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" name="agunan[]" value="Lainnya" {{ in_array('Lainnya', old('agunan', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span>Lainnya</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Upload Dokumen -->
                        <div class="pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Dokumen Persyaratan</h3>
                            
                            <!-- Perusahaan Special Upload -->
                            <!-- Perusahaan Special Upload -->
                            <div x-show="jenis === 'Perusahaan'" class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Upload NPWP (Gambar / PDF) <span x-show="!{{ isset($replicateFrom) && $replicateFrom->file_npwp ? 'true' : 'false' }}">(Wajib)</span></label>
                                @if(isset($replicateFrom) && $replicateFrom->file_npwp)
                                    <div class="flex items-center text-sm text-green-600 mb-2">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span class="font-medium mr-2">File saat ini tersedia.</span>
                                        <a href="{{ Storage::url($replicateFrom->file_npwp) }}" target="_blank" class="underline hover:text-green-800">Lihat File</a>
                                        <input type="hidden" name="existing_file_npwp" value="{{ $replicateFrom->file_npwp }}">
                                    </div>
                                @endif
                                <input type="file" name="file_npwp" class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*,.pdf" :required="jenis === 'Perusahaan' && !{{ isset($replicateFrom) && $replicateFrom->file_npwp ? 'true' : 'false' }}">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-show="jenis !== 'Perusahaan'">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">File KTP Pemohon <span x-show="!{{ isset($replicateFrom) && $replicateFrom->file_ktp ? 'true' : 'false' }}">(Wajib)</span></label>
                                    @if(isset($replicateFrom) && $replicateFrom->file_ktp)
                                        <div class="text-xs text-green-600 mb-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            File tersedia. <a href="{{ Storage::url($replicateFrom->file_ktp) }}" target="_blank" class="ml-1 underline">Lihat</a>
                                            <input type="hidden" name="existing_ktp" value="{{ $replicateFrom->file_ktp }}">
                                        </div>
                                    @endif
                                    <input type="file" name="ktp" class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*" :required="jenis !== 'Perusahaan' && !{{ isset($replicateFrom) && $replicateFrom->file_ktp ? 'true' : 'false' }}">
                                </div>
                                <div x-show="jenis !== 'Calon Karyawan'">
                                    <label class="block text-sm font-medium text-gray-700">File KK <span x-show="['Konvensional', 'Karisma'].includes(jenis) && !{{ isset($replicateFrom) && $replicateFrom->file_kk ? 'true' : 'false' }}">(Wajib)</span></label>
                                    @if(isset($replicateFrom) && $replicateFrom->file_kk)
                                        <div class="text-xs text-green-600 mb-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            File tersedia. <a href="{{ Storage::url($replicateFrom->file_kk) }}" target="_blank" class="ml-1 underline">Lihat</a>
                                             <input type="hidden" name="existing_kk" value="{{ $replicateFrom->file_kk }}">
                                        </div>
                                    @endif
                                    <input type="file" name="kk" class="mt-1 block w-full border border-gray-300 rounded p-1" :required="['Konvensional', 'Karisma'].includes(jenis) && !{{ isset($replicateFrom) && $replicateFrom->file_kk ? 'true' : 'false' }}" accept="image/*">
                                </div>
                                <div x-show="statusPernikahan === 'Menikah' && jenis !== 'Calon Karyawan'">
                                    <label class="block text-sm font-medium text-gray-700">File KTP Pasangan</label>
                                    @if(isset($replicateFrom) && $replicateFrom->file_ktp_pasangan)
                                        <div class="text-xs text-green-600 mb-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            File tersedia. <a href="{{ Storage::url($replicateFrom->file_ktp_pasangan) }}" target="_blank" class="ml-1 underline">Lihat</a>
                                             <input type="hidden" name="existing_ktp_pasangan" value="{{ $replicateFrom->file_ktp_pasangan }}">
                                        </div>
                                    @endif
                                    <input type="file" name="ktp_pasangan" class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*">
                                </div>
                                <div x-show="statusPernikahan === 'Menikah' && jenis !== 'Calon Karyawan'">
                                    <label class="block text-sm font-medium text-gray-700">Buku Nikah</label>
                                    @if(isset($replicateFrom) && $replicateFrom->file_buku_nikah)
                                        <div class="text-xs text-green-600 mb-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            File tersedia. <a href="{{ Storage::url($replicateFrom->file_buku_nikah) }}" target="_blank" class="ml-1 underline">Lihat</a>
                                             <input type="hidden" name="existing_buku_nikah" value="{{ $replicateFrom->file_buku_nikah }}">
                                        </div>
                                    @endif
                                    <input type="file" name="buku_nikah" class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Surat Pernyataan Bersedia Diperiksa</label>
                                    @if(isset($replicateFrom) && $replicateFrom->file_surat_bersedia)
                                        <div class="text-xs text-green-600 mb-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            File tersedia. <a href="{{ Storage::url($replicateFrom->file_surat_bersedia) }}" target="_blank" class="ml-1 underline">Lihat</a>
                                             <input type="hidden" name="existing_surat_bersedia" value="{{ $replicateFrom->file_surat_bersedia }}">
                                        </div>
                                    @endif
                                    <input type="file" name="surat_bersedia" class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*" :required="jenis !== 'Calon Karyawan' && jenis !== 'Perusahaan' && jenis !== 'Audit Internal' && !{{ isset($replicateFrom) && $replicateFrom->file_surat_bersedia ? 'true' : 'false' }}">
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700">Dokumen Pendukung Lainnya</label>
                                <input type="file" name="supporting_docs[]" multiple class="mt-1 block w-full border border-gray-300 rounded p-1" accept="image/*,.pdf">
                                <p class="text-xs text-gray-500 mt-1">Bisa pilih banyak file sekaligus.</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-indigo-600 border border-transparent rounded-md shadow-sm py-2 px-4 text-white text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Buat Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
