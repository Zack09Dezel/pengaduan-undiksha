<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Complaint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Mimin Undiksha',
            'email' => 'admin@undiksha.ac.id',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'nim_nip' => '19800101',
            'department' => 'UPT TIK',
            'whatsapp_number' => '08123456789',
        ]);

        $mhs = User::create([
            'name' => 'Gusti Michael Ferdinand',
            'email' => 'gusti@student.undiksha.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim_nip' => '2115051001',
            'department' => 'Teknik Informatika',
            'whatsapp_number' => '08776543210',
        ]);

        Complaint::create([
            'user_id' => $mhs->id,
            'title' => 'Fasilitas Lab Komputer',
            'description' => 'AC di Lab 2 mati mohon segera diperbaiki agar praktikum nyaman.',
            'status' => 'pending',
            'created_at' => now()->subDays(2),
        ]);

        Complaint::create([
            'user_id' => $mhs->id,
            'title' => 'Bullying di Kantin',
            'description' => 'Saya melihat adanya tindakan kurang menyenangkan di kantin tadi siang.',
            'status' => 'processed',
            'created_at' => now()->subDay(),
        ]);

        Complaint::create([
            'user_id' => $mhs->id,
            'title' => 'Parkir Penuh',
            'description' => 'Area parkir gedung C selalu penuh oleh kendaraan umum.',
            'status' => 'resolved',
            'created_at' => now(),
        ]);
    }
}