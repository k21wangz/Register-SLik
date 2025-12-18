<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-3xl bg-indigo-600 shadow-xl">
                <div class="absolute inset-0">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-purple-700 mix-blend-multiply"></div>
                    <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-indigo-500 opacity-20 blur-3xl"></div>
                    <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-purple-500 opacity-20 blur-3xl"></div>
                </div>
                <div class="relative p-8 md:p-10 flex flex-col md:flex-row items-start md:items-center justify-between text-white">
                    <div>
                        <h2 class="text-3xl font-bold tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h2>
                        <p class="mt-2 text-indigo-100 max-w-xl text-lg">
                            Anda login sebagai <span class="font-semibold text-white">{{ Auth::user()->role }}</span> di Cabang <span class="font-semibold text-white">{{ Auth::user()->branch_code }}</span>.
                            Pantau semua permohonan SLIK dan status verifikasi secara real-time di sini.
                        </p>
                    </div>
                    <div class="mt-6 md:mt-0 flex gap-3">
                         <a href="{{ route('slik.create') }}" class="group inline-flex items-center px-5 py-3 bg-white text-indigo-700 font-bold rounded-xl shadow-lg hover:shadow-2xl hover:bg-gray-50 transition-all duration-300 transform hover:-translate-y-1">
                            <svg class="w-5 h-5 mr-2 text-indigo-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Permohonan Baru
                        </a>
                    </div>
                </div>
                <!-- Mini Status Bar at Bottom of Hero -->
                <div class="relative bg-white/10 backdrop-blur-sm px-8 py-4 border-t border-white/10 flex flex-col sm:flex-row gap-6 text-sm font-medium text-indigo-100">
                     <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-blue-400 mr-2"></span> {{ now()->translatedFormat('l, d F Y') }}</span>
                     <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-emerald-400 mr-2"></span> System Operational</span>
                </div>
            </div>

            <!-- Stats Overview - Widgets -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Widget 1 -->
                <a href="{{ route('slik.index', ['status' => 'need_dukcapil']) }}" class="relative group bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                         <svg class="w-24 h-24 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Permohonan Baru</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ \App\Models\SlikRequest::where('status', 'New')->count() }}</h3>
                        <div class="mt-4 flex items-center text-xs text-blue-600 font-bold bg-blue-50 w-fit px-2 py-1 rounded-lg">
                            Menunggu Verifikasi
                        </div>
                    </div>
                </a>

                <!-- Widget 2 -->
                <a href="{{ route('slik.index', ['status' => 'need_dukcapil']) }}" class="relative group bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-24 h-24 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Cek Dukcapil</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ \App\Models\SlikRequest::where('status', 'New')->count() }}</h3>
                         <div class="mt-4 flex items-center text-xs text-amber-600 font-bold bg-amber-50 w-fit px-2 py-1 rounded-lg">
                            Wajib Diperiksa
                        </div>
                    </div>
                </a>

                <!-- Widget 3 -->
                <a href="{{ route('slik.index', ['status' => 'need_slik']) }}" class="relative group bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                         <svg class="w-24 h-24 text-purple-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Antrian SLIK</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ \App\Models\SlikRequest::whereIn('status', ['Dukcapil Valid', 'Dukcapil Invalid'])->count() }}</h3>
                        <div class="mt-4 flex items-center text-xs text-purple-600 font-bold bg-purple-50 w-fit px-2 py-1 rounded-lg">
                            Ready to Process
                        </div>
                    </div>
                </a>

                <!-- Widget 4 -->
                <a href="{{ route('slik.index', ['status' => 'completed']) }}" class="relative group bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                         <svg class="w-24 h-24 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Selesai (Hari Ini)</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ \App\Models\SlikRequest::where('status', 'SLIK Done')->whereDate('updated_at', today())->count() }}</h3>
                         <div class="mt-4 flex items-center text-xs text-emerald-600 font-bold bg-emerald-50 w-fit px-2 py-1 rounded-lg">
                            Arsip
                        </div>
                    </div>
                </a>
            </div>

            <!-- Main Content Splits -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Recent Applications List -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Permohonan Terbaru</h3>
                                <p class="text-sm text-gray-500">10 Permohonan terakhir yang masuk sistem.</p>
                            </div>
                            <a href="{{ route('slik.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                                    <tr>
                                        <th class="px-6 py-4">Register</th>
                                        <th class="px-6 py-4">Pemohon</th>
                                        <th class="px-6 py-4">Jenis</th>
                                        <th class="px-6 py-4 text-center">Status</th>
                                        <th class="px-6 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach(\App\Models\SlikRequest::latest()->take(10)->get() as $item)
                                    <tr class="hover:bg-gray-50/80 transition-colors group">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->register_number }}</td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-gray-800">{{ $item->applicant_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->jenis_permohonan === 'Perusahaan' ? 'NPWP: ' : 'NIK: ' }} {{ $item->nik_pemohon }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <span class="px-2 py-1 rounded text-xs bg-gray-100 border border-gray-200">{{ $item->jenis_permohonan }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php
                                                $statusClass = match($item->status) {
                                                    'New' => 'bg-blue-100 text-blue-700',
                                                    'Dukcapil Valid' => 'bg-emerald-100 text-emerald-700',
                                                    'Dukcapil Invalid' => 'bg-red-100 text-red-700',
                                                    'SLIK Done' => 'bg-gray-100 text-gray-700',
                                                    default => 'bg-gray-100 text-gray-700'
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('slik.show', $item->id) }}" class="text-gray-400 group-hover:text-indigo-600 transition-colors">
                                                <svg class="w-5 h-5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if(\App\Models\SlikRequest::count() == 0)
                                        <tr>
                                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada data permohonan.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Recent Activity Timeline -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-full">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Aktivitas Terkini</h3>
                        
                        <div class="relative pl-4 border-l-2 border-gray-100 space-y-8">
                             @foreach(\App\Models\SlikRequest::latest()->take(5)->get() as $activity)
                            <div class="relative group">
                                <div class="absolute -left-[21px] top-1 w-3 h-3 rounded-full bg-white border-2 
                                    {{ $activity->status == 'New' ? 'border-blue-500' : '' }}
                                    {{ $activity->status == 'Dukcapil Valid' ? 'border-amber-500' : '' }}
                                    {{ $activity->status == 'SLIK Done' ? 'border-emerald-500' : '' }}
                                    {{ $activity->status == 'Dukcapil Invalid' ? 'border-red-500' : '' }}
                                    group-hover:scale-125 transition-transform duration-300"></div>
                                <p class="text-xs text-gray-400 mb-1 font-mono">{{ $activity->created_at->diffForHumans() }}</p>
                                <h4 class="text-sm font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">
                                    <a href="{{ route('slik.show', $activity->id) }}">
                                        {{ $activity->applicant_name }}
                                    </a>
                                </h4>
                                <p class="text-xs text-gray-500 mt-1">
                                    Request #{{ $activity->register_number }} <br>
                                    Status: <span class="font-medium text-gray-700">{{ $activity->status }}</span>
                                </p>
                            </div>
                            @endforeach
                            
                            @if(\App\Models\SlikRequest::count() == 0)
                                <p class="text-sm text-gray-400 italic">Belum ada aktivitas.</p>
                            @endif
                        </div>

                         <!-- Mini Visual Distribution (CSS Only) -->
                         <div class="mt-10 pt-6 border-t border-gray-100">
                             <h4 class="text-sm font-bold text-gray-700 mb-3">Distribusi Permohonan</h4>
                             @php
                                $total = \App\Models\SlikRequest::count();
                                $new = \App\Models\SlikRequest::where('status', 'New')->count();
                                $process = \App\Models\SlikRequest::whereIn('status', ['Dukcapil Valid', 'Dukcapil Invalid'])->count();
                                $done = \App\Models\SlikRequest::where('status', 'SLIK Done')->count();
                                
                                $pNew = $total > 0 ? ($new / $total) * 100 : 0;
                                $pProcess = $total > 0 ? ($process / $total) * 100 : 0;
                                $pDone = $total > 0 ? ($done / $total) * 100 : 0;
                             @endphp
                             <div class="flex h-3 rounded-full overflow-hidden bg-gray-100">
                                 <div style="width:{{ $pNew }}%" class="bg-blue-500" title="New: {{ $new }}"></div>
                                 <div style="width:{{ $pProcess }}%" class="bg-purple-500" title="Proses: {{ $process }}"></div>
                                 <div style="width:{{ $pDone }}%" class="bg-emerald-500" title="Selesai: {{ $done }}"></div>
                             </div>
                             <div class="flex justify-between text-xs text-gray-500 mt-2">
                                 <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-blue-500 mr-1"></span> New</span>
                                 <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-purple-500 mr-1"></span> Proses</span>
                                 <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-emerald-500 mr-1"></span> Selesai</span>
                             </div>
                         </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
