<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        $userId = auth()->id();

        $labels = [];
        $values = [];

        if ($role === 'admin') {
            $labels = ['Pending', 'Processed', 'Resolved'];
            $values = [
                Complaint::where('status', 'pending')->count(),
                Complaint::where('status', 'processed')->count(),
                Complaint::where('status', 'resolved')->count(),
            ];
        }

        if ($role === 'admin') {

            $logs = ActivityLog::with('user')->latest()->take(5)->get();
            $complaints = collect();
        } else {

            $logs = ActivityLog::where('user_id', $userId)
                ->orWhereHas('complaint', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->latest()
                ->take(5)
                ->get();

            $complaints = Complaint::where('user_id', $userId)->latest()->get();
        }

        return view('dashboard', compact('labels', 'values', 'logs', 'complaints'));
    }
}