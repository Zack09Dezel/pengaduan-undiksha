<?php

namespace App\Observers;

use App\Models\Complaint;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ComplaintObserver
{
    public function created(Complaint $complaint): void
    {
        ActivityLog::create([
            'user_id' => Auth::id() ?? $complaint->user_id,
            'action' => 'CREATE',
            'description' => 'Membuat pengaduan baru: ' . $complaint->title,
            'related_complaint_id' => $complaint->id,
        ]);
    }


    public function updated(Complaint $complaint): void
    {
        if ($complaint->isDirty('status')) {
            $oldStatus = strtoupper($complaint->getOriginal('status'));
            $newStatus = strtoupper($complaint->status);

            ActivityLog::create([
                'user_id' => Auth::id() ?? $complaint->user_id,
                'action' => 'UPDATE_STATUS',
                'description' => "Status berubah dari [$oldStatus] ke [$newStatus]",
                'related_complaint_id' => $complaint->id,
            ]);
        }
    }
}