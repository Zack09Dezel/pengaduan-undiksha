<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Comment; 
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ComplaintController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (auth()->user()->role !== 'admin') {
                    return redirect('dashboard')->with('error', 'Hanya Admin yang dapat mengakses fitur ini.');
                }
                return $next($request);
            }, only: ['report', 'updateStatus', 'destroy', 'destroyComment']),
        ];
    }

    //1. Fitur Laporan & Filter Tanggal
    public function report(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Complaint::query();

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $complaints = $query->with('user')->latest()->get();

        // Kalkulasi otomatis untuk ringkasan laporan
        $totalComplaints = $complaints->count();
        $totalResolved = $complaints->where('status', 'resolved')->count();
        $totalPending = $complaints->where('status', 'pending')->count();

        return view('admin.reports', compact(
            'complaints', 'totalComplaints', 'totalResolved', 
            'totalPending', 'startDate', 'endDate'
        ));
    }
    
    //2. Fitur Detail & Logika Hierarki Komentar 
    public function show($id)
    {
        $complaint = Complaint::with(['comments' => function($query) {
            $query->whereNull('parent_id')->with('replies.user', 'user'); 
        }, 'user'])->findOrFail($id);

        return view('complaints.show', compact('complaint'));
    }

    //3. Fitur Simpan Komentar / Balas Komentar
    public function storeComment(Request $request, $complaintId)
    {
        $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        Comment::create([
            'complaint_id' => $complaintId,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    //4. Fitur Mahasiswa: Buat Pengaduan
    public function create()
    {
        return view('complaints.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        Complaint::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending', 
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengaduan berhasil dikirim!');
    }


    //5. Fitur Admin: Delete Pengaduan

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);

        // Audit Log: Catat sebelum data dihapus
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE',
            'description' => "Admin menghapus pengaduan: " . $complaint->title,
            'related_complaint_id' => null, 
        ]);

        $complaint->delete();

        return back()->with('success', 'Pengaduan telah berhasil dihapus.');
    }

    //6. Fitur Admin: Delete Komentar/Balasan 
    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);
        $complaintId = $comment->complaint_id;
        $ownerName = $comment->user->name;

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_COMMENT',
            'description' => "Admin menghapus komentar milik: " . $ownerName,
            'related_complaint_id' => $complaintId,
        ]);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus oleh Admin.');
    }


    //7. Fitur Admin: Update Status
    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,processed,resolved'
        ]);

        $complaint->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pengaduan diperbarui menjadi ' . $request->status);
    }

    public function apiDestroy($id)
    {
        $complaint = Complaint::find($id);

        if (!$complaint) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Catat log sebelum hapus karena data akan hilang
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id() ?? 1, // Default ke Admin jika via API
            'action' => 'DELETE_API',
            'description' => "Menghapus pengaduan via API: " . $complaint->title,
            'related_complaint_id' => null,
        ]);

        $complaint->delete();

        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus via API'], 200);
    }
}