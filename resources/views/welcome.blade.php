<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Undiksha</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            /* Latar belakang campuran Biru Tua, Biru Muda, dan Putih halus */
            background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                        linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #F8FAFC 100%);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            margin: 0;
        }

        .glass-card {
            /* Efek Glassmorphism Putih Transparan */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            max-width: 500px;
            text-align: center;
            color: #F8FAFC;
        }

        /* Tombol Masuk - Sentuhan Putih Transparan */
        .btn-glass-white {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .btn-glass-white:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
        }

        /* Tombol Daftar - Gradasi Kuning ke Orange */
        .btn-accent {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
            color: #1E3A8A; /* Biru tua agar kontras */
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
            filter: brightness(1.1);
        }

        .description-text {
            color: rgba(248, 250, 252, 0.8);
            font-weight: 300;
            line-height: 1.6;
        }

        /* Partikel Latar Belakang */
        .particle-container {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
            opacity: 0;
        }

        .particle:nth-child(1) { width: 80px; height: 80px; left: 10%; top: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 120px; height: 120px; left: 80%; top: 40%; animation-delay: 2s; }
        .particle:nth-child(3) { width: 60px; height: 60px; left: 30%; top: 70%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.3; }
            50% { transform: translateY(-40px) scale(1.1); opacity: 0.1; }
        }
    </style>
</head>
<body>
    <div class="particle-container">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="glass-card">
        {{-- Logo Undiksha dengan sedikit filter agar lebih cerah --}}
        <img src="{{ asset('images/Logo_undiksha.png') }}" alt="Undiksha Logo" class="mx-auto h-24 mb-6 brightness-110">

        <h1 class="text-3xl font-bold mb-4 text-white leading-tight">Sistem Pengaduan Undiksha</h1>
        <p class="description-text mb-8 text-sm md:text-base">
            Sampaikan aspirasi dan keluhan Anda dengan aman dan transparan. Setiap suara berharga untuk lingkungan kampus yang lebih baik.
        </p>

        <div class="flex flex-col space-y-4">
            {{-- Tombol Login dengan gaya Glass Putih --}}
            <a href="{{ route('login') }}" class="btn-glass-white font-semibold py-3 px-8 rounded-xl flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2 text-sm"></i> Masuk ke Akun
            </a>
            
            {{-- Tombol Register dengan Aksen Kuning-Orange --}}
            <a href="{{ route('register') }}" class="btn-accent py-3 px-8 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-plus mr-2 text-sm"></i> Daftar Akun Baru
            </a>
        </div>
        
        <p class="mt-8 text-xs text-white opacity-40">
            &copy; 2026 Universitas Pendidikan Ganesha
        </p>
    </div>
</body>
</html>