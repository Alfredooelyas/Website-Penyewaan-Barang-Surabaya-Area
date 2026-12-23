@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Kelola Kategori Barang</h3>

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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5>Tambah Kategori</h5>

            <form method="POST" action="{{ route('categories.store') }}">
                @csrf

                <input
                    type="text"
                    name="name"
                    class="form-control mb-2"
                    placeholder="Nama kategori"
                    required
                >

                <textarea
                    name="description"
                    class="form-control mb-2"
                    placeholder="Deskripsi kategori"
                ></textarea>

                <button class="btn btn-success">Tambah</button>
            </form>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Jumlah Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description }}</td>
                    <td>{{ $category->items_count }}</td>
                    <td>
                        <form
                            method="POST"
                            action="{{ route('categories.update', $category) }}"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                name="name"
                                value="{{ $category->name }}"
                                class="form-control mb-1"
                                required
                            >

                            <textarea
                                name="description"
                                class="form-control mb-1"
                            >{{ $category->description }}</textarea>

                            <button class="btn btn-warning btn-sm">
                                Simpan
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('categories.destroy', $category) }}"
                            class="mt-2"
                            onsubmit="return confirm('Hapus kategori ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
