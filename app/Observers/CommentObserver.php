<?php

namespace App\Observers;

use App\Models\Comment;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class CommentObserver
{
    public function created(Comment $comment): void
    {
        $tipe = $comment->parent_id ? 'membalas komentar' : 'memberikan komentar';
        
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'COMMENT',
            'description' => Auth::user()->name . " $tipe",
            'related_complaint_id' => $comment->complaint_id,
        ]);
    }
}