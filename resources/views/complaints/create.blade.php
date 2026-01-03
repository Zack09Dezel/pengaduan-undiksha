<x-app-layout>
    <style>
        /* Samakan background dengan Dashboard agar transisi mulus */
        .min-h-screen {
            background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                        linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #0A1931 100%) !important;
            background-attachment: fixed;
        }

        /* Card bergaya Glassmorphism */
        .glass-card-complaint {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 20px !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3) !important;
            color: #F8FAFC !important;
        }

        /* Styling Input agar kohesif (Transparan & Glow) */
        .form-input-glass {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #FFFFFF !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;
            transition: all 0.3s ease !important;
        }

        .form-input-glass:focus {
            border-color: #FBBF24 !important; /* Aksen Kuning sesuai landing page */
            background: rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 0 15px rgba(251, 191, 36, 0.2) !important;
            outline: none !important;
        }

        .label-glass {
            color: #F8FAFC !important; /* Kontras tinggi agar terbaca */
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        /* Tombol Kirim (Gradasi Kuning-Orange) */
        .btn-send-complaint {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%) !important;
            color: #1E3A8A !important;
            font-weight: 800 !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 12px 24px !important;
            transition: all 0.3s ease !important;
            cursor: pointer;
        }

        .btn-send-complaint:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3) !important;
            filter: brightness(1.1);
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card-complaint p-6 shadow-sm sm:rounded-lg">
                <h2 class="text-2xl font-bold mb-6 text-white">Buat Pengaduan Baru</h2>
                <form action="{{ route('complaints.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="label-glass">Judul Pengaduan</label>
                        <input type="text" name="title" class="w-full form-input-glass" placeholder="Masukkan judul..." required>
                    </div>
                    <div class="mb-6">
                        <label class="label-glass">Isi Detail Laporan</label>
                        <textarea name="description" class="w-full form-input-glass" rows="5" placeholder="Masukkan detail laporan..." required></textarea>
                    </div>
                    <button type="submit" class="btn-send-complaint shadow-lg">Kirim Aduan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>