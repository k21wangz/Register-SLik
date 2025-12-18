<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    

    Route::resource('slik', \App\Http\Controllers\SlikRequestController::class);
    // Route::post('/slik/{slikRequest}/dukcapil', [\App\Http\Controllers\SlikRequestController::class, 'updateDukcapil'])->name('slik.updateDukcapil'); // Deprecated
    Route::post('/slik/{slikRequest}/dukcapil', [\App\Http\Controllers\DukcapilCheckController::class, 'store'])->name('slik.updateDukcapil');
    Route::delete('/dukcapil-checks/{dukcapilCheck}', [\App\Http\Controllers\DukcapilCheckController::class, 'destroy'])->name('dukcapil-checks.destroy');
    
    Route::post('/slik/{slikRequest}/result', [\App\Http\Controllers\SlikRequestController::class, 'uploadSlikResult'])->name('slik.uploadSlikResult');
    
    // AJAX Check NIK
    Route::post('/slik/check-nik', [\App\Http\Controllers\SlikRequestController::class, 'checkNik'])->name('slik.checkNik');
    
    Route::middleware(['superadmin'])->group(function () {
        Route::resource('users', \App\Http\Controllers\UserManagementController::class);
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    });

    Route::get('/slik/{slik}/view-pdf', [\App\Http\Controllers\SlikRequestController::class, 'viewPdf'])->name('slik.viewPdf');
    Route::get('/slik/{slik}/reapply', [\App\Http\Controllers\SlikRequestController::class, 'reapply'])->name('slik.reapply');
    Route::get('/slik/{slik}/checklist', [\App\Http\Controllers\SlikRequestController::class, 'downloadChecklist'])->name('slik.checklist');
});

require __DIR__.'/auth.php';
