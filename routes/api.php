<?php

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

/*
|--------------------------------------------------------------------------
| API Routes - Pilar REST API (Poin D UAS)
|--------------------------------------------------------------------------
*/

// 1. Endpoint Rekapitulasi (GET /api/reports)
Route::get('/reports', function (Request $request) {
    $total = Complaint::count();
    $resolved = Complaint::where('status', 'resolved')->count();
    $processed = Complaint::where('status', 'processed')->count();
    $pending = Complaint::where('status', 'pending')->count();
    
    return response()->json([
        'status' => 'success',
        'message' => 'Data Rekapitulasi Pengaduan Berhasil Diambil',
        'data' => [
            'total_pengaduan' => $total,
            'status_selesai' => $resolved,
            'status_proses' => $processed,
            'status_pending' => $pending,
            'persentase_selesai' => $total > 0 ? round(($resolved / $total) * 100, 2) . '%' : '0%'
        ]
    ], 200);
});

// 2. Endpoint Transaksi (POST /api/transaction)
Route::post('/transaction', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'title' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validasi Transaksi Gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    $complaint = Complaint::create([
        'user_id' => $request->user_id,
        'title' => $request->title,
        'description' => $request->description,
        'status' => 'pending',
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Transaksi Pengaduan via API Berhasil Tercatat',
        'data' => $complaint
    ], 201);
});

// 3. Endpoint Hapus (DELETE /api/complaints/{id})
// Membantu testing di Postman tanpa CSRF
Route::delete('/complaints/{id}', [App\Http\Controllers\ComplaintController::class, 'apiDestroy']);