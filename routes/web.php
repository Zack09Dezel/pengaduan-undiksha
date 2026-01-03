<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComplaintController; 
use App\Http\Controllers\DashboardController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama (Visualisasi Data)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- ROUTE PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ROUTE MAHASISWA & UMUM ---
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    
    // Detail & Komentar (Recursive Logic)
    Route::get('/complaints/{id}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{id}/comment', [ComplaintController::class, 'storeComment'])->name('comment.store');

    // --- ROUTE KHUSUS ADMIN ---
    // Diproteksi menggunakan HasMiddleware di ComplaintController
    Route::get('/admin/reports', [ComplaintController::class, 'report'])->name('admin.report');
    Route::patch('/complaints/{id}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::delete('/admin/complaints/{id}', [ComplaintController::class, 'destroy'])->name('complaints.destroy');
    Route::delete('/comments/{id}', [ComplaintController::class, 'destroyComment'])->name('comments.destroy');
});

require __DIR__.'/auth.php';