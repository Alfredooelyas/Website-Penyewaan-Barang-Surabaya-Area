@extends('layouts.app')

@section('content')

<style>
    .detail-container {
        max-width: 1100px;
    }

    .detail-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
    }

    .detail-image {
        width: 100%;
        height: 420px;
        object-fit: cover;
        border-radius: 12px;
    }

    .item-price {
        color: #198754;
        font-size: 26px;
        font-weight: 700;
    }

    .info-label {
        color: #777;
        font-size: 14px;
    }

    .info-value {
        font-weight: 600;
    }
</style>

<div class="container detail-container py-4">

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('items.index') }}"
       class="btn btn-outline-secondary mb-4">
        ← Kembali ke Daftar Barang
    </a>

    <div class="card detail-card">
        <div class="card-body p-4">

            <div class="row g-4">

                {{-- FOTO BARANG --}}
                <div class="col-md-6">

                    @if($item->photo)
                        <img
                            src="{{ asset('storage/'.$item->photo) }}"
                            class="detail-image"
                            alt="{{ $item->name }}"
                        >
                    @else
                        <div class="detail-image bg-light d-flex align-items-center justify-content-center">
                            <span class="text-muted">
                                Foto barang belum tersedia
                            </span>
                        </div>
                    @endif

                </div>

                {{-- INFORMASI BARANG --}}
                <div class="col-md-6">

                    <span class="badge bg-success mb-3">
                        {{ $item->status == 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>

                    <h2 class="fw-bold mb-3">
                        {{ $item->name }}
                    </h2>

                    <p class="item-price mb-4">
                        Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                        <small class="text-muted fs-6 fw-normal">/ hari</small>
                    </p>

                    <hr>

                    <div class="mb-3">
                        <div class="info-label">Kategori</div>
                        <div class="info-value">
                            {{ $item->category->name ?? 'Tanpa kategori' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="info-label">Pemilik Barang</div>
                        <div class="info-value">
                            {{ $item->owner->name ?? 'Tidak diketahui' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="info-label">Deskripsi</div>
                        <p class="mt-1">
                            {{ $item->description ?: 'Belum ada deskripsi barang.' }}
                        </p>
                    </div>

                    <hr>

                    {{-- TOMBOL SEWA --}}
                    @if($item->status == 'available')

                        @auth
                            @if(auth()->id() != $item->user_id)

                                <a href="{{ route('rentals.create', $item->id) }}"
                                   class="btn btn-success btn-lg w-100">
                                    Ajukan Penyewaan
                                </a>

                            @else
                                <div class="alert alert-info mb-0">
                                    Ini adalah barang milik kamu sendiri.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="btn btn-success btn-lg w-100">
                                Login untuk Menyewa
                            </a>
                        @endauth

                    @else

                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            Barang Tidak Tersedia
                        </button>

                    @endif

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
