<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['complaint_id', 'user_id', 'parent_id', 'content'];

    // Relasi ke User yang membuat komentar
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke anak-anak komentar (Replies)
    public function replies() {
        return $this->hasMany(Comment::class, 'parent_id')->with('replies'); // Ini akan memanggil secara rekursif
    }
}