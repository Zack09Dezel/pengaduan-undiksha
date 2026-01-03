<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Autentikasi - Sistem Pengaduan Undiksha</title>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

            body {
                font-family: 'Poppins', sans-serif;
                /* Campuran Biru Tua, Biru Muda, dan bias putih di bagian bawah sesuai Landing Page */
                background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                            linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #F8FAFC 100%);
                background-attachment: fixed;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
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
                width: 100%;
            }

            /* Styling Input Field agar Kohesif dengan tema Glass */
            input {
                background: rgba(255, 255, 255, 0.08) !important;
                border: 1px solid rgba(255, 255, 255, 0.2) !important;
                color: #F8FAFC !important;
                border-radius: 12px !important;
                padding: 0.75rem 1rem !important;
                transition: all 0.3s ease !important;
            }

            input:focus {
                border-color: #FBBF24 !important; /* Aksen Kuning saat fokus */
                box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2) !important;
                outline: none !important;
            }

            input::placeholder {
                color: rgba(248, 250, 252, 0.4);
            }

            label {
                color: rgba(248, 250, 252, 0.9) !important;
                font-size: 0.875rem;
                font-weight: 500;
                margin-bottom: 0.5rem;
            }

            /* Tombol Utama (Gradasi Kuning ke Orange) sesuai Landing Page */
            .btn-accent {
                background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
                color: #1E3A8A !important; /* Biru Tua agar teks terbaca tajam */
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
                border-radius: 12px;
                padding: 12px;
                transition: all 0.3s ease;
                border: none;
                width: 100%;
                cursor: pointer;
            }

            .btn-accent:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
                filter: brightness(1.1);
            }

            /* Link Navigasi Bawah */
            .auth-link {
                color: rgba(248, 250, 252, 0.6);
                font-size: 0.85rem;
                text-decoration: none;
                transition: color 0.3s;
            }

            .auth-link:hover {
                color: #FBBF24;
            }

            /* Container Logo agar terlihat lebih cerah */
            .logo-glow {
                filter: brightness(1.1) drop-shadow(0 0 10px rgba(255, 255, 255, 0.1));
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="w-full sm:max-w-md px-6 py-10 glass-card mx-4">
            {{-- Header Logo & Title --}}
            <div class="flex flex-col items-center mb-8">
                <a href="/">
                    <img src="{{ asset('images/Logo_undiksha.png') }}" class="h-20 w-auto logo-glow" alt="Logo Undiksha">
                </a>
                <h2 class="text-white font-semibold mt-4 text-xl">Akses Akun</h2>
                <div class="h-1 w-12 bg-yellow-400 rounded-full mt-2"></div>
            </div>

            {{-- Slot untuk Form Login/Register --}}
            <div class="text-white">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>