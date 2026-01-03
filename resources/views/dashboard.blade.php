<x-app-layout>
<style>
    /* 1. Paksa Background Dashboard Menjadi Deep Navy */
    .min-h-screen, main, .py-12, .container {
        background-color: transparent !important;
    }

    body {
        background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                    linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #0A1931 100%) !important;
        background-attachment: fixed;
    }

    /* 2. Glassmorphism Card Utama */
    .glass-card-dashboard {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(12px) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
    }

    /* 3. PERBAIKAN TOTAL TABEL: Menghilangkan Putih */
    .table-responsive, table, thead, tbody, tr, th, td {
        background-color: transparent !important; /* Paksa semua elemen tabel transparan */
        color: #F8FAFC !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    .table-custom thead tr {
        background: rgba(255, 255, 255, 0.07) !important; /* Header sedikit lebih terang dari baris */
    }

    .table-custom tbody tr:hover {
        background: rgba(255, 255, 255, 0.03) !important; /* Efek hover halus */
    }

    .text-soft-blue {
        color: rgba(248, 250, 252, 0.6) !important;
    }

    /* 4. Tombol Aksen Kuning-Orange */
    .btn-accent-dashboard {
        background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%) !important;
        color: #1E3A8A !important;
        border: none !important;
        font-weight: 700 !important;
    }
</style>

    <div class="container py-5">
        {{-- Header Dashboard --}}
        <div class="row">
            <div class="col-md-12 mb-5">
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-4 me-3 shadow-lg" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
                        <i class="fas fa-th-large fa-lg text-yellow-400"></i>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold text-white mb-0">Dashboard Pengaduan</h2>
                        <p class="text-soft-blue small mb-0">Halo, <span class="fw-semibold text-white">{{ auth()->user()->name }}</span> — Sesi <span class="text-yellow-400 fw-bold">{{ strtoupper(auth()->user()->role) }}</span> aktif</p>
                    </div>
                </div>
            </div>
            
            @if(auth()->user()->role === 'admin')
                <div class="col-md-8 mb-4">
                    <div class="glass-card-dashboard p-4 h-100 shadow-xl">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-chart-bar text-yellow-400 me-2"></i>
                            <strong class="text-white">Statistik Pengaduan Global</strong>
                        </div>
                        <div style="height: 300px;">
                            <canvas id="complaintChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="glass-card-dashboard h-100 shadow-xl overflow-hidden">
                        <div class="p-4 border-bottom border-white/10 d-flex align-items-center">
                            <i class="fas fa-stream text-yellow-400 me-2"></i>
                            <strong class="text-white">Log Aktivitas</strong>
                        </div>
                        <div class="p-0 overflow-auto custom-scrollbar" style="max-height: 350px;">
                            <ul class="list-group list-group-flush">
                                @forelse($logs as $log)
                                    <li class="list-group-item py-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-yellow-400" style="font-size: 11px;">{{ $log->action }}</span>
                                            <span class="text-soft-yellow" style="font-size: 10px;"><i class="far fa-clock me-1"></i>{{ $log->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mb-0 text-black small" style="font-size: 11px; opacity: 0.8;">{{ $log->description }}</p>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-soft-blue py-5">Belum ada aktivitas tercatat.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-md-12 mb-4">
                    <div class="glass-card-dashboard shadow-xl overflow-hidden">
                        <div class="p-4 border-bottom border-white/10 d-flex align-items-center">
                            <i class="fas fa-user-shield text-yellow-400 me-2"></i>
                            <strong class="text-white">Aktivitas Terakhir Anda</strong>
                        </div>
                        <div class="p-0">
                            <div class="row g-0">
                                @forelse($logs as $log)
                                    <div class="col-md-4 border-end border-bottom border-white/10">
                                        <div class="p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge rounded-pill" style="background: rgba(251, 191, 36, 0.1); color: #FBBF24; border: 1px solid rgba(251, 191, 36, 0.2);">{{ $log->action }}</span>
                                                <span class="text-soft-blue" style="font-size: 10px;">{{ $log->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="mb-0 text-white small">{{ $log->description }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-soft-blue py-5">Belum ada aktivitas pribadi tercatat.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @if(auth()->user()->role !== 'admin')
            <div class="mt-4 glass-card-dashboard p-4 shadow-xl">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="h5 fw-bold text-white mb-1">Riwayat Pengaduan</h3>
                        <p class="text-soft-blue small mb-0">Manajemen data laporan pribadi</p>
                    </div>
                    <a href="{{ route('complaints.create') }}" class="btn btn-accent-dashboard px-4 py-2 shadow-lg">
                        <i class="fas fa-plus-circle me-2"></i>Buat Laporan
                    </a>
                </div>
                
                {{-- PERBAIKAN: Tabel yang sudah disinkronkan warnanya --}}
                <div class="table-responsive rounded-3 border border-white/10">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="p-4 text-xs border-0 uppercase tracking-widest">Subjek Laporan</th>
                                <th class="p-4 text-xs text-center border-0 uppercase tracking-widest">Status Transaksi</th>
                                <th class="p-4 text-xs text-end border-0 uppercase tracking-widest">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($complaints as $complaint)
                            <tr>
                                <td class="p-4">
                                    <div class="fw-bold text-white">{{ $complaint->title }}</div>
                                    <div class="text-soft-blue" style="font-size: 10px;">Ticket ID: #{{ $complaint->id }}</div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 rounded-pill text-xs fw-bold {{ $complaint->status == 'pending' ? 'bg-warning text-dark' : ($complaint->status == 'processed' ? 'bg-primary text-white' : 'bg-success text-white') }}">
                                        {{ strtoupper($complaint->status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-end">
                                    <a href="{{ route('complaints.show', $complaint->id) }}" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 11px; border-color: rgba(255,255,255,0.2);">
                                        Buka Diskusi <i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-5 text-center text-soft-blue italic">
                                    Belum ada transaksi pengaduan yang terekam dalam sistem.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="mt-4 p-4 glass-card-dashboard border-0 d-flex align-items-center shadow-xl">
                <div class="me-4 p-3 rounded-circle" style="background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.2);">
                    <i class="fas fa-user-shield text-yellow-400 h4 mb-0"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-white mb-1">Mode Administrator Aktif</h6>
                    <p class="mb-0 text-soft-blue small">Sesuai pilar <strong>Visualization</strong>, gunakan panel <strong><a href="{{ route('admin.report') }}" class="text-yellow-400 text-decoration-none">Laporan Rekapitulasi</a></strong> untuk pengolahan data mendalam.</p>
                </div>
            </div>
        @endif
    </div>

    @if(auth()->user()->role === 'admin')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('complaintChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Total Aduan',
                    data: {!! json_encode($values) !!},
                    backgroundColor: ['#FBBF24', '#3B82F6', '#10B981'],
                    borderRadius: 10,
                    barThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.5)' }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { color: 'rgba(255,255,255,0.5)' }
                    }
                }
            }
        });
    </script>
    @endif
</x-app-layout>