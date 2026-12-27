@extends('layouts.app')

@section('content')

<style>
    .page-header {
        background: linear-gradient(120deg, #198754, #0d6b42);
        color: white;
        padding: 35px;
        border-radius: 16px;
    }

    .filter-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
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
        height: 190px;
        width: 100%;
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
        <h2 class="fw-bold">Temukan Barang yang Kamu Butuhkan</h2>
        <p class="mb-0">
            Jelajahi berbagai barang yang tersedia untuk disewa di sekitar Surabaya.
        </p>
    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card filter-card mb-4">
        <div class="card-body p-4">

            <form action="{{ route('items.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cari Barang</label>
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Masukkan nama barang..."
                            value="{{ request('q') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kategori</label>

                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            Cari
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- DAFTAR BARANG --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Daftar Barang</h4>

        <span class="text-muted small">
            {{ $items->total() }} barang ditemukan
        </span>
    </div>

    <div class="row g-4">

        @forelse($items as $item)

            <div class="col-6 col-md-4 col-lg-3">
                <div class="card item-card">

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

                        <h6 class="fw-bold">
                            {{ $item->name }}
                        </h6>

                        <p class="text-muted small mb-2">
                            {{ $item->category->name ?? 'Tanpa kategori' }}
                        </p>

                        <p class="item-price mb-3">
                            Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                            <small class="text-muted fw-normal">/ hari</small>
                        </p>

                        <a
                            href="{{ route('items.show', $item->id) }}"
                            class="btn btn-outline-success w-100"
                        >
                            Lihat Detail
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="text-center bg-light rounded-4 p-5">
                    <h5 class="fw-bold">Barang Tidak Ditemukan</h5>
                    <p class="text-muted mb-3">
                        Coba gunakan kata kunci atau kategori lainnya.
                    </p>

                    <a href="{{ route('items.index') }}"
                       class="btn btn-success">
                        Lihat Semua Barang
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $items->withQueryString()->links() }}
    </div>

</div>

@endsection
