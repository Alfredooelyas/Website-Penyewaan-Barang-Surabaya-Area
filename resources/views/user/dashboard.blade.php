@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Sambutan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h3 class="fw-bold">
                Selamat datang, {{ auth()->user()->name }}!
            </h3>

            <p class="text-muted mb-0">
                Selamat datang di SewaSekitar.
                Temukan barang yang kamu butuhkan atau kelola barang
                yang ingin kamu sewakan.
            </p>
        </div>
    </div>

    {{-- Menu Utama --}}
    <h5 class="fw-bold mb-3">Menu Utama</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Cari Barang</h5>
                    <p class="text-muted">
                        Temukan berbagai barang yang tersedia untuk disewa.
                    </p>

                    <a href="{{ route('items.index') }}"
                       class="btn btn-success">
                        Lihat Barang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Barang Saya</h5>
                    <p class="text-muted">
                        Kelola barang yang kamu sewakan kepada pengguna lain.
                    </p>

                    <a href="{{ route('items.mine') }}"
                       class="btn btn-success">
                        Kelola Barang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Sewa Saya</h5>
                    <p class="text-muted">
                        Lihat status dan riwayat penyewaan barangmu.
                    </p>

                    <a href="{{ route('rentals.index') }}"
                       class="btn btn-success">
                        Lihat Penyewaan
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Informasi --}}
    <div class="alert alert-success mt-4">
        <strong>Gunakan barang dengan bijak!</strong>
        <br>
        SewaSekitar mendukung SDG 12 melalui penggunaan barang
        secara bersama dan bertanggung jawab.
    </div>

</div>

@endsection
