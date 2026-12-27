@extends('layouts.app')

@section('content')

<style>
    .hero {
        background: linear-gradient(120deg, #198754, #0d6b42);
        color: white;
        padding: 75px 30px;
        border-radius: 18px;
    }

    .hero h1 {
        font-size: 42px;
        font-weight: 700;
    }

    .search-box {
        background: white;
        padding: 10px;
        border-radius: 12px;
        display: flex;
        gap: 10px;
        max-width: 650px;
        margin-top: 25px;
    }

    .search-box input {
        border: none;
        outline: none;
        flex: 1;
        padding: 10px;
        min-width: 0;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 20px;
    }

    .category-card {
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: 0.2s;
        height: 100%;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .category-icon {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .item-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        height: 100%;
        transition: 0.2s;
    }

    .item-card:hover {
        transform: translateY(-4px);
    }

    .item-image {
        height: 190px;
        object-fit: cover;
    }

    .price {
        color: #198754;
        font-weight: 700;
    }

    @media (max-width: 576px) {
        .hero {
            padding: 45px 20px;
        }

        .hero h1 {
            font-size: 30px;
        }
    }
</style>

<div class="container py-4">

    {{-- HERO SECTION --}}
    <div class="hero mb-5">
        <h1>Temukan Barang yang Kamu Butuhkan!</h1>

        <p class="mt-3">
            Sewa berbagai barang dengan mudah, praktis, dan terjangkau
            di sekitar Surabaya.
        </p>

        <form action="{{ route('items.index') }}" method="GET"
              class="search-box">
            <input
                type="text"
                name="q"
                placeholder="Cari barang yang ingin disewa..."
            >

            <button type="submit" class="btn btn-success">
                Cari
            </button>
        </form>
    </div>

    {{-- KATEGORI --}}
    <section class="mb-5">
        <h4 class="section-title">Kategori Barang</h4>

        <div class="row g-3">
            @forelse($categories ?? \App\Models\Category::orderBy('name')->get() as $category)
                <div class="col-6 col-md-3">
                    <a href="{{ route('items.index', ['category' => $category->id]) }}"
                       class="text-decoration-none text-dark">

                        <div class="category-card">
                            <div class="category-icon">📦</div>
                            <h6 class="mb-0">{{ $category->name }}</h6>
                        </div>

                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Belum ada kategori barang.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- BARANG TERSEDIA --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title mb-0">Barang Tersedia</h4>

            <a href="{{ route('items.index') }}"
               class="text-success text-decoration-none">
                Lihat Semua →
            </a>
        </div>

        <div class="row g-4">

            @forelse($items ?? \App\Models\Item::with(['category', 'owner'])->where('status', 'available')->latest()->take(8)->get() as $item)

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card item-card">

                        @if($item->photo)
                            <img
                                src="{{ asset('storage/'.$item->photo) }}"
                                class="card-img-top item-image"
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

                            <p class="price mb-3">
                                Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                                <small class="text-muted fw-normal">/ hari</small>
                            </p>

                            <a href="{{ route('items.show', $item->id) }}"
                               class="btn btn-outline-success w-100">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12 text-center py-5">
                    <h5>Belum Ada Barang</h5>
                    <p class="text-muted">
                        Saat ini belum ada barang yang tersedia untuk disewa.
                    </p>
                </div>
            @endforelse

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="bg-light rounded-4 p-4 text-center mb-4">
        <h4 class="fw-bold">Sewa Barang Jadi Lebih Mudah!</h4>

        <p class="text-muted mb-0">
            Temukan barang yang kamu butuhkan dan ajukan penyewaan
            langsung melalui SewaSekitar.
        </p>
    </section>

</div>

@endsection
