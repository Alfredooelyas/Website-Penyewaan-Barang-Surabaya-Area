@extends('layouts.app')

@section('content')

<style>
    .page-header {
        background: linear-gradient(120deg, #198754, #0d6b42);
        color: white;
        padding: 35px;
        border-radius: 16px;
    }

    .rental-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        transition: 0.2s;
    }

    .rental-card:hover {
        transform: translateY(-4px);
    }

    .rental-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .rental-price {
        color: #198754;
        font-weight: 700;
        font-size: 18px;
    }

    .info-label {
        color: #777;
        font-size: 13px;
    }
</style>

@php
    $isIncoming = ($title ?? '') === 'Permintaan Masuk';

    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'paid' => 'Sudah Dibayar',
        'ongoing' => 'Sedang Berlangsung',
        'returned' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
        'pending' => 'warning',
        'approved' => 'primary',
        'rejected' => 'danger',
        'paid' => 'success',
        'ongoing' => 'info',
        'returned' => 'secondary',
        'cancelled' => 'dark',
    ];
@endphp

<div class="container py-4">

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <h2 class="fw-bold">{{ $title ?? 'Sewa Saya' }}</h2>

        @if($isIncoming)
            <p class="mb-0">
                Kelola permintaan penyewaan dari pengguna lain.
            </p>
        @else
            <p class="mb-0">
                Pantau semua penyewaan barang yang kamu ajukan.
            </p>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- JUMLAH --}}
    <div class="mb-4">
        <h5 class="fw-bold">
            {{ $isIncoming ? 'Daftar Permintaan Masuk' : 'Riwayat Penyewaan' }}
        </h5>

        <p class="text-muted">
            Total {{ $rentals->count() }} penyewaan.
        </p>
    </div>

    {{-- DAFTAR PENYEWAAN --}}
    <div class="row g-4">

        @forelse($rentals as $rental)

            <div class="col-md-6 col-lg-4">

                <div class="card rental-card">

                    {{-- FOTO BARANG --}}
                    @if($rental->item && $rental->item->photo)
                        <img
                            src="{{ asset('storage/'.$rental->item->photo) }}"
                            class="rental-image"
                            alt="{{ $rental->item->name }}"
                        >
                    @else
                        <div class="rental-image bg-light d-flex justify-content-center align-items-center">
                            <span class="text-muted">Foto tidak tersedia</span>
                        </div>
                    @endif

                    <div class="card-body">

                        {{-- NAMA BARANG --}}
                        <h5 class="fw-bold">
                            {{ $rental->item->name ?? 'Barang tidak tersedia' }}
                        </h5>

                        {{-- NAMA PENYEWA / PEMILIK --}}
                        <p class="text-muted small mb-3">
                            @if($isIncoming)
                                Penyewa:
                                {{ $rental->renter->name ?? 'Tidak diketahui' }}
                            @else
                                Pemilik:
                                {{ $rental->item->owner->name ?? 'Tidak diketahui' }}
                            @endif
                        </p>

                        <hr>

                        {{-- TANGGAL --}}
                        <div class="mb-2">
                            <div class="info-label">Tanggal Mulai</div>
                            <div class="fw-semibold">
                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="info-label">Tanggal Selesai</div>
                            <div class="fw-semibold">
                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                            </div>
                        </div>

                        {{-- TOTAL BIAYA --}}
                        <div class="mb-3">
                            <div class="info-label">Total Biaya</div>
                            <div class="rental-price">
                                Rp{{ number_format($rental->total_price, 0, ',', '.') }}
                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-3">
                            <div class="info-label mb-1">Status Penyewaan</div>

                            <span class="badge bg-{{ $statusColors[$rental->status] ?? 'secondary' }}">
                                {{ $statusLabels[$rental->status] ?? ucfirst($rental->status) }}
                            </span>
                        </div>

                        <hr>

                        {{-- DETAIL --}}
                        <a href="{{ route('rentals.show', $rental->id) }}"
                           class="btn btn-outline-success w-100 mb-2">
                            Lihat Detail
                        </a>

                        {{-- AKSI PEMILIK --}}
                        @if($isIncoming && $rental->status === 'pending')

                            <div class="d-flex gap-2">

                                <form
                                    action="{{ route('rentals.transition', [$rental->id, 'approve']) }}"
                                    method="POST"
                                    class="w-50"
                                    onsubmit="return confirm('Setujui permintaan penyewaan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-success w-100">
                                        Setujui
                                    </button>
                                </form>

                                <form
                                    action="{{ route('rentals.transition', [$rental->id, 'reject']) }}"
                                    method="POST"
                                    class="w-50"
                                    onsubmit="return confirm('Tolak permintaan penyewaan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-outline-danger w-100">
                                        Tolak
                                    </button>
                                </form>

                            </div>

                        @endif

                        {{-- AKSI PENYEWA --}}
                        @if(!$isIncoming && in_array($rental->status, ['pending', 'approved']))

                            <form
                                action="{{ route('rentals.transition', [$rental->id, 'cancel']) }}"
                                method="POST"
                                onsubmit="return confirm('Batalkan penyewaan ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-outline-danger w-100">
                                    Batalkan Penyewaan
                                </button>
                            </form>

                        @endif

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="bg-light rounded-4 text-center p-5">

                    <h5 class="fw-bold">
                        {{ $isIncoming ? 'Belum Ada Permintaan Masuk' : 'Belum Ada Penyewaan' }}
                    </h5>

                    <p class="text-muted">
                        {{ $isIncoming
                            ? 'Saat ini belum ada pengguna yang mengajukan penyewaan barangmu.'
                            : 'Kamu belum pernah mengajukan penyewaan barang.'
                        }}
                    </p>

                    @if(!$isIncoming)
                        <a href="{{ route('items.index') }}"
                           class="btn btn-success">
                            Cari Barang
                        </a>
                    @endif

                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
