<x-app-layout>
    <style>
        /* Menyelaraskan background utama dengan tema Landing Page */
        .min-h-screen {
            background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                        linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #0A1931 100%) !important;
            background-attachment: fixed;
        }

        /* Card bergaya Glassmorphism */
        .glass-card-report {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 20px !important;
            color: #F8FAFC !important;
        }

        /* Form Input Glass */
        .form-control-glass {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
            border-radius: 10px !important;
        }

        .form-control-glass:focus {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: #FBBF24 !important;
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.2) !important;
            color: #FFFFFF !important;
        }

        /* Tombol Aksen Kuning-Orange */
        .btn-accent {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%) !important;
            color: #1E3A8A !important;
            font-weight: 800 !important;
            border: none !important;
            transition: all 0.3s ease;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
            filter: brightness(1.1);
        }

        /* Tabel Custom Dark */
        .table-custom {
            color: #F8FAFC !important;
        }
        
        .table-custom thead {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #FBBF24 !important;
        }

        .table-custom tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        }

        .table-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.03) !important;
        }

        .text-soft-blue { color: rgba(248, 250, 252, 0.7); }
        
        /* Statistik Box */
        .stat-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-11"> 
                <div class="glass-card-report shadow-xl border-0">
                    <div class="card-header bg-transparent border-bottom border-white/10 py-4">
                        <h5 class="mb-0 fw-bold text-white">
                            <i class="fas fa-file-invoice me-2 text-warning"></i>Laporan Rekapitulasi Pengaduan
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        {{-- Filter Form --}}
                        <form action="{{ route('admin.report') }}" method="GET" class="row g-3 mb-5">
                            @php 
                                $start = $startDate ?? '';
                                $end = $endDate ?? '';
                            @endphp
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-soft-blue">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control form-control-glass" value="{{ $start }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-soft-blue">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control form-control-glass" value="{{ $end }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-accent w-100 py-2 rounded-3 uppercase tracking-wider">
                                    <i class="fas fa-filter me-2"></i>Filter Laporan
                                </button>
                            </div>
                        </form>

                        {{-- Statistik Singkat --}}
                        <div class="row mb-5 text-center">
                            <div class="col-md-4">
                                <div class="p-3 stat-box h-100 shadow-sm">
                                    <h6 class="text-soft-blue small">Total Aduan</h6>
                                    <h3 class="fw-bold text-white">{{ $totalComplaints }}</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 stat-box h-100 shadow-sm border-success border-opacity-25" style="background: rgba(41, 223, 163, 0.83);">
                                    <h6 class="text-success small fw-bold">Selesai (Resolved)</h6>
                                    <h3 class="fw-bold text-success">{{ $totalResolved }}</h3>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 stat-box h-100 shadow-sm border-warning border-opacity-25" style="background: rgba(251, 190, 36, 0.42);">
                                    <h6 class="text-warning small fw-bold">Pending</h6>
                                    <h3 class="fw-bold text-warning">{{ $totalPending }}</h3>
                                </div>
                            </div>
                        </div>

                        {{-- Tabel Data --}}
                        <div class="table-responsive rounded-3 overflow-hidden border border-white/10">
                            <table class="table table-custom table-hover border-0 align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="p-3 border-0">Tanggal</th>
                                        <th class="p-3 border-0">Pelapor</th>
                                        <th class="p-3 border-0">Judul</th>
                                        <th class="p-3 border-0" style="width: 150px;">Status</th>
                                        <th class="p-3 border-0 text-center" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($complaints as $item)
                                    <tr>
                                        <td class="p-3 text-soft-black">{{ $item->created_at->format('d/m/Y') }}</td>
                                        <td class="p-3">
                                            <div class="fw-bold text-black">{{ $item->user->name }}</div>
                                            <div class="text-soft-black" style="font-size: 11px;">{{ $item->user->email }}</div>
                                        </td>
                                        <td class="p-3">
                                            <a href="{{ route('complaints.show', $item->id) }}" class="text-decoration-none text-black fw-bold hover-warning transition">
                                                {{ $item->title }}
                                            </a>
                                        </td>
                                        <td class="p-3">
                                            <form action="{{ route('complaints.updateStatus', $item->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" 
                                                    class="form-select form-select-sm bg-dark text- {{ $item->status == 'resolved' ? 'border-success text-success' : ($item->status == 'processed' ? 'border-primary text-primary' : 'border-warning text-warning') }}" 
                                                    style="background-color: rgba(0, 0, 0, 0.51) !important; border-width: 1px;">
                                                    <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                                    <option value="processed" {{ $item->status == 'processed' ? 'selected' : '' }}>PROSES</option>
                                                    <option value="resolved" {{ $item->status == 'resolved' ? 'selected' : '' }}>SELESAI</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="p-3 text-center">
                                            <form action="{{ route('complaints.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Peringatan: Menghapus pengaduan ini akan menghapus semua komentar dan log terkait. Lanjutkan?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2" title="Hapus Pengaduan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-soft-blue py-5 italic">Tidak ada data ditemukan dalam periode ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>