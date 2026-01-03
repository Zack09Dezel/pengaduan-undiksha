<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'related_complaint_id'
    ];

    // Relasi ke User (Siapa yang melakukan aksi)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // TAMBAHKAN INI: Relasi ke Complaint (Pengaduan mana yang terkait)
    // Nama fungsi harus 'complaint' agar sesuai dengan 'whereHas' di Controller
    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'related_complaint_id');
    }
}