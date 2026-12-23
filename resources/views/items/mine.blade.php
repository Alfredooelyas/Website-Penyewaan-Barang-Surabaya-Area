@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Barang Milik Saya</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('items.create') }}" class="btn btn-success mb-3">
        + Tambah Barang
    </a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga/Hari</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($items as $item)
                <tr>

                    <td>{{ $item->name }}</td>

                    <td>{{ $item->category->name }}</td>

                    <td>
                        Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                    </td>

                    <td>{{ $item->status }}</td>

                    <td>
                        <a
                            href="{{ route('items.edit', $item) }}"
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="{{ route('items.destroy', $item) }}"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus barang?')"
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
                    <td colspan="5" class="text-center">
                        Kamu belum memiliki barang.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>

</div>
@endsection
