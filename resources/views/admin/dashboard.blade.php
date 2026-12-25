
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h3 class="mb-4">Dashboard Admin</h3>

    <p class="text-muted">
        Selamat datang di halaman Dashboard Admin.
    </p>

    {{-- Ringkasan Data --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Penyewaan</h6>
                    <h2>{{ $totalRentals }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Barang</h6>
                    <h2>{{ $totalItems }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengguna</h6>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Penyewaan --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="mb-3">Grafik Penyewaan Tahun Ini</h5>

            <canvas
                id="rentalChart"
                data-labels='@json($chart["labels"])'
                data-values='@json($chart["data"])'
                height="100">
            </canvas>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Transaksi Penyewaan Terbaru</h5>

    <a href="{{ route('admin.export') }}" class="btn btn-success">
        Export Excel
    </a>
</div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped datatable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Nama Penyewa</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rentals as $rental)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $rental->item?->name ?? '-' }}</td>
                            <td>{{ $rental->renter?->name ?? '-' }}</td>
                            <td>{{ $rental->start_date }}</td>
                            <td>{{ $rental->end_date }}</td>
                            <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($rental->status) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penyewaan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
