<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-slate-800">
    <div class="min-h-screen flex">
        
        <!-- Left Side: Login Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 md:px-24 lg:px-32 py-12 bg-white">
            <div class="mb-10">
                <a href="/" class="flex items-center gap-2">
                     <span class="text-3xl font-bold text-indigo-600 tracking-tighter">Reegister<span class="text-slate-900">.</span></span>
                </a>
            </div>

            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali! 👋</h1>
                <p class="text-gray-500">Silakan login untuk mengakses dashboard manajemen SLIK.</p>
            </div>
            
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Internal</label>
                    <input id="email" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 transition-all duration-200 outline-none" 
                           type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@reegister.id" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    </div>
                    <input id="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-200 transition-all duration-200 outline-none"
                           type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-sm text-gray-500">{{ __('Ingat Saya') }}</span>
                    </label>
                     @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 hover:text-indigo-800 font-medium" href="{{ route('password.request') }}">
                            {{ __('Lupa Password?') }}
                        </a>
                    @endif
                </div>

                <button class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all duration-200 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} PT Reegister Sistem. All rights reserved. v1.0
            </div>
        </div>

        <!-- Right Side: Visual/Image -->
        <div class="hidden lg:flex w-1/2 bg-indigo-900 relative items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-purple-800 opacity-90 z-10"></div>
            <!-- Decorative Circles -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-white opacity-10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-purple-400 opacity-20 blur-3xl"></div>
            
            <div class="relative z-20 text-center max-w-lg px-8">
                <h2 class="text-4xl font-bold text-white mb-6">Sistem Manajemen & Verifikasi</h2>
                <p class="text-indigo-100 text-lg leading-relaxed mb-8">
                    Platform terintegrasi untuk pengelolaan permohonan SLIK dan verifikasi data Dukcapil yang efisien dan akurat.
                </p>
                <div class="grid grid-cols-2 gap-4 text-left">
                    <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                         <div class="w-10 h-10 rounded-full bg-emerald-400/20 flex items-center justify-center mb-3">
                             <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                         </div>
                         <h4 class="text-white font-semibold">Validasi Cepat</h4>
                         <p class="text-xs text-indigo-200 mt-1">Otomatisasi pengecekan data dasar.</p>
                    </div>
                     <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                         <div class="w-10 h-10 rounded-full bg-blue-400/20 flex items-center justify-center mb-3">
                             <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                         </div>
                         <h4 class="text-white font-semibold">Track & Trace</h4>
                         <p class="text-xs text-indigo-200 mt-1">Pantau status pengajuan realtime.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
