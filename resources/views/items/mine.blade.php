@extends('layouts.app')

@section('content')

<style>
    .page-header {
        background: linear-gradient(120deg, #198754, #0d6b42);
        color: white;
        padding: 35px;
        border-radius: 16px;
    }

    .item-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        transition: 0.2s;
    }

    .item-card:hover {
        transform: translateY(-4px);
    }

    .item-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .item-price {
        color: #198754;
        font-weight: 700;
    }
</style>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold">Barang Saya</h2>
                <p class="mb-0">
                    Kelola barang yang kamu sewakan melalui SewaSekitar.
                </p>
            </div>

            <a href="{{ route('items.create') }}"
               class="btn btn-light text-success fw-semibold">
                + Tambah Barang
            </a>

        </div>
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

    {{-- JUMLAH BARANG --}}
    <div class="mb-4">
        <h5 class="fw-bold">Daftar Barang Saya</h5>
        <p class="text-muted">
            Total {{ $items->count() }} barang terdaftar.
        </p>
    </div>

    {{-- DAFTAR BARANG --}}
    <div class="row g-4">

        @forelse($items as $item)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card item-card">

                    {{-- FOTO --}}
                    @if($item->photo)
                        <img
                            src="{{ asset('storage/'.$item->photo) }}"
                            class="item-image"
                            alt="{{ $item->name }}"
                        >
                    @else
                        <div class="item-image bg-light d-flex justify-content-center align-items-center">
                            <span class="text-muted">Tidak ada foto</span>
                        </div>
                    @endif

                    <div class="card-body">

                        {{-- NAMA BARANG --}}
                        <h6 class="fw-bold">
                            {{ $item->name }}
                        </h6>

                        {{-- KATEGORI --}}
                        <p class="text-muted small mb-2">
                            {{ $item->category->name ?? 'Tanpa kategori' }}
                        </p>

                        {{-- HARGA --}}
                        <p class="item-price mb-3">
                            Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                            <small class="text-muted fw-normal">/ hari</small>
                        </p>

                        {{-- STATUS --}}
                        @if($item->status == 'available')
                            <span class="badge bg-success mb-3">
                                Tersedia
                            </span>
                        @else
                            <span class="badge bg-secondary mb-3">
                                Tidak Tersedia
                            </span>
                        @endif

                        <hr>

                        {{-- TOMBOL DETAIL --}}
                        <a href="{{ route('items.show', $item->id) }}"
                           class="btn btn-outline-success btn-sm w-100 mb-2">
                            Lihat Detail
                        </a>

                        {{-- TOMBOL EDIT --}}
                        <a href="{{ route('items.edit', $item->id) }}"
                           class="btn btn-warning btn-sm w-100 mb-2">
                            Edit Barang
                        </a>

                        {{-- TOMBOL HAPUS --}}
                        <form action="{{ route('items.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm w-100">
                                Hapus Barang
                            </button>

                        </form>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="bg-light rounded-4 text-center p-5">

                    <h5 class="fw-bold">Belum Ada Barang</h5>

                    <p class="text-muted">
                        Kamu belum memiliki barang yang disewakan.
                    </p>

                    <a href="{{ route('items.create') }}"
                       class="btn btn-success">
                        Tambahkan Barang Pertama
                    </a>

                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
