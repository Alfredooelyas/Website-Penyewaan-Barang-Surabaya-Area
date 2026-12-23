@extends('layouts.app')

@section('content')
<div class="container">

    <h3>{{ $item->exists ? 'Edit Barang' : 'Tambah Barang' }}</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form
        method="POST"
        enctype="multipart/form-data"
        action="{{ $item->exists
            ? route('items.update', $item)
            : route('items.store') }}"
    >

        @csrf

        @if($item->exists)
            @method('PUT')
        @endif

        <label class="form-label">Nama Barang</label>

        <input
            type="text"
            name="name"
            class="form-control mb-3"
            value="{{ old('name', $item->name) }}"
            required
        >

        <label class="form-label">Kategori</label>

        <select name="category_id" class="form-select mb-3" required>

            <option value="">Pilih kategori</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id', $item->category_id) == $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        <label class="form-label">Deskripsi Barang</label>

        <textarea
            name="description"
            class="form-control mb-3"
            rows="4"
            required
        >{{ old('description', $item->description) }}</textarea>

        <label class="form-label">Harga Sewa per Hari</label>

        <input
            type="number"
            name="price_per_day"
            class="form-control mb-3"
            value="{{ old('price_per_day', $item->price_per_day) }}"
            min="1000"
            required
        >

        <label class="form-label">Status Barang</label>

        <select name="status" class="form-select mb-3" required>

            <option
                value="available"
                @selected(old('status', $item->status ?? 'available') === 'available')
            >
                Tersedia
            </option>

            <option
                value="inactive"
                @selected(old('status', $item->status) === 'inactive')
            >
                Nonaktif
            </option>

        </select>

        <label class="form-label">Foto Barang</label>

        <input
            type="file"
            name="photo"
            class="form-control mb-3"
            accept="image/*"
        >

        @if($item->photo)
            <p>Foto saat ini:</p>

            <img
                src="{{ asset('storage/'.$item->photo) }}"
                width="150"
                class="rounded mb-3"
                alt="Foto {{ $item->name }}"
            >
        @endif

        <button class="btn btn-success">Simpan</button>

        <a href="{{ route('items.mine') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection
