<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">Laporan Pengaduan</h2>

                <form action="{{ route('admin.report') }}" method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Filter Laporan</button>
                    </div>
                </form>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-light p-3">
                            <h5>Total Aduan: {{ $totalComplaints }}</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white p-3">
                            <h5>Selesai: {{ $totalResolved }}</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning p-3">
                            <h5>Pending: {{ $totalPending }}</h5>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($complaints as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td><span class="badge bg-info">{{ $item->status }}</span></td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>