
@extends('layouts.app')

@section('content')

<style>
    .admin-dashboard {
        padding: 25px 10px 45px;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #198754, #105c3b);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .dashboard-header h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-badge {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        padding: 9px 16px;
        border-radius: 30px;
    }

    .stat-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        height: 100%;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-card .card-body {
        padding: 23px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 18px;
    }

    .icon-green {
        background: #e5f5ec;
        color: #198754;
    }

    .icon-blue {
        background: #e7f0ff;
        color: #0d6efd;
    }

    .icon-orange {
        background: #fff1df;
        color: #fd7e14;
    }

    .icon-red {
        background: #ffe8e8;
        color: #dc3545;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
        color: #26352c;
    }

    .dashboard-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        margin-bottom: 25px;
    }

    .dashboard-card .card-body {
        padding: 25px;
    }

    .dashboard-card-title {
        font-weight: 700;
        color: #26352c;
    }

    .dashboard-table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        background: #f4f8f5;
        color: #49564d;
        padding: 15px;
        white-space: nowrap;
        font-size: 14px;
    }

    .dashboard-table tbody td {
        padding: 15px;
        font-size: 14px;
    }

    .dashboard-table tbody tr:hover {
        background: #f8fbf9;
    }

    .status-badge {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .export-btn {
        border-radius: 8px;
        padding: 9px 16px;
    }

    @media (max-width: 576px) {
        .dashboard-header {
            padding: 22px;
        }

        .stat-number {
            font-size: 25px;
        }
    }
</style>

<div class="container-fluid admin-dashboard">

    {{-- HEADER --}}
    <div class="dashboard-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h2>Dashboard Admin</h2>

                <p class="mb-0">
                    Selamat datang, {{ auth()->user()->name }}!
                    Kelola aktivitas SewaSekitar melalui halaman ini.
                </p>
            </div>

            <span class="admin-badge">
                Administrator
            </span>

        </div>
    </div>


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL PENGGUNA --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body">

                    <div class="stat-icon icon-blue">
                        👥
                    </div>

                    <p class="text-muted mb-1">Total Pengguna</p>

                    <div class="stat-number">
                        {{ $totalUsers }}
                    </div>

                    <small class="text-muted">
                        Pengguna terdaftar
                    </small>

                </div>
            </div>
        </div>


        {{-- TOTAL BARANG --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body">

                    <div class="stat-icon icon-green">
                        📦
                    </div>

                    <p class="text-muted mb-1">Total Barang</p>

                    <div class="stat-number">
                        {{ $totalItems }}
                    </div>

                    <small class="text-muted">
                        Barang terdaftar
                    </small>

                </div>
            </div>
        </div>


        {{-- TOTAL PENYEWAAN --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body">

                    <div class="stat-icon icon-orange">
                        📝
                    </div>

                    <p class="text-muted mb-1">Total Penyewaan</p>

                    <div class="stat-number">
                        {{ $totalRentals }}
                    </div>

                    <small class="text-muted">
                        Seluruh transaksi
                    </small>

                </div>
            </div>
        </div>


        {{-- PENYEWAAN PENDING --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card">
                <div class="card-body">

                    <div class="stat-icon icon-red">
                        ⏳
                    </div>

                    <p class="text-muted mb-1">Menunggu Persetujuan</p>

                    <div class="stat-number">
                        {{ $pendingRentals }}
                    </div>

                    <small class="text-muted">
                        Penyewaan pending
                    </small>

                </div>
            </div>
        </div>

    </div>


    {{-- GRAFIK PENYEWAAN --}}
    <div class="card dashboard-card">

        <div class="card-body">

            <div class="mb-4">
                <h5 class="dashboard-card-title mb-1">
                    Statistik Penyewaan
                </h5>

                <small class="text-muted">
                    Jumlah transaksi penyewaan berdasarkan bulan
                    pada tahun {{ now()->year }}.
                </small>
            </div>

            <div style="height: 300px; position: relative;">
                <canvas
                    id="rentalChart"
                    data-labels='@json($chart["labels"])'
                    data-values='@json($chart["data"])'>
                </canvas>
            </div>

        </div>
    </div>


    {{-- TRANSAKSI TERBARU --}}
    <div class="card dashboard-card">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">

                <div>
                    <h5 class="dashboard-card-title mb-1">
                        Transaksi Terbaru
                    </h5>

                    <small class="text-muted">
                        Daftar aktivitas penyewaan terbaru.
                    </small>
                </div>

                <a href="{{ route('admin.export') }}"
                   class="btn btn-success export-btn">

                    ↓ Export Excel

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover dashboard-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Penyewa</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($rentals as $rental)

                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'approved' => 'info',
                                    'rejected' => 'danger',
                                    'paid' => 'success',
                                    'ongoing' => 'primary',
                                    'returned' => 'secondary',
                                    'cancelled' => 'dark',
                                ];
                            @endphp

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $rental->item?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $rental->renter?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $rental->start_date }}
                                </td>

                                <td>
                                    {{ $rental->end_date }}
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusColors[$rental->status] ?? 'secondary' }} status-badge">
                                        {{ ucfirst($rental->status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">

                                    <div class="mb-2" style="font-size: 30px;">
                                        📋
                                    </div>

                                    Belum ada transaksi penyewaan.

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
