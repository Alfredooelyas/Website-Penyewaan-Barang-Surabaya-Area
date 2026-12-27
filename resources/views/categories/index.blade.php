@extends('layouts.app')

@section('content')

<style>
    .category-page {
        padding-top: 30px;
        padding-bottom: 50px;
    }

    .category-header {
        background: linear-gradient(135deg, #198754, #126b42);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .category-header h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .category-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        margin-bottom: 25px;
    }

    .category-card .card-header {
        background: white;
        border-bottom: 1px solid #eee;
        padding: 18px 22px;
        font-weight: 600;
        border-radius: 14px 14px 0 0;
    }

    .category-card .card-body {
        padding: 22px;
    }

    .form-control {
        border-radius: 8px;
        padding: 11px 13px;
    }

    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.15rem rgba(25,135,84,0.15);
    }

    .btn {
        border-radius: 8px;
        padding: 9px 16px;
    }

    .category-table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .category-table thead th {
        background: #f5f8f6;
        color: #444;
        font-weight: 600;
        padding: 15px;
        white-space: nowrap;
    }

    .category-table tbody td {
        padding: 15px;
    }

    .category-name {
        font-weight: 600;
        color: #198754;
    }

    .category-count {
        background: #e6f4ec;
        color: #198754;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
    }

    .category-actions {
        min-width: 230px;
    }

    .empty-category {
        padding: 40px 15px !important;
        color: #777;
    }
</style>

<div class="container category-page">

    {{-- HEADER --}}
    <div class="category-header">
        <h2>Kelola Kategori Barang</h2>
        <p class="mb-0">
            Atur dan kelola kategori barang yang tersedia di SewaSekitar.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- FORM TAMBAH KATEGORI --}}
    <div class="card category-card">

        <div class="card-header">
            Tambah Kategori Baru
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('categories.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Contoh: Elektronik, Kendaraan, Peralatan"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi Kategori
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    + Tambah Kategori
                </button>

            </form>

        </div>
    </div>

    {{-- DAFTAR KATEGORI --}}
    <div class="card category-card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Kategori</span>

            <span class="badge bg-success">
                {{ $categories->count() }} Kategori
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover category-table">

                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Kategori</th>
                        <th width="20%">Deskripsi</th>
                        <th width="12%">Jumlah Barang</th>
                        <th width="43%">Pengaturan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="category-name">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td>
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                <span class="category-count">
                                    {{ $category->items_count }} Barang
                                </span>
                            </td>

                            <td class="category-actions">

                                {{-- FORM EDIT --}}
                                <form
                                    method="POST"
                                    action="{{ route('categories.update', $category) }}"
                                >
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-2">
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $category->name }}"
                                            class="form-control form-control-sm"
                                            placeholder="Nama kategori"
                                            required
                                        >
                                    </div>

                                    <div class="mb-2">
                                        <textarea
                                            name="description"
                                            class="form-control form-control-sm"
                                            rows="2"
                                            placeholder="Deskripsi kategori"
                                        >{{ $category->description }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-warning btn-sm">
                                        Simpan Perubahan
                                    </button>

                                </form>

                                {{-- FORM HAPUS --}}
                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $category) }}"
                                    class="mt-2"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Hapus Kategori
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center empty-category">
                                <h5>Belum Ada Kategori</h5>
                                <p class="mb-0">
                                    Silakan tambahkan kategori barang terlebih dahulu.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
