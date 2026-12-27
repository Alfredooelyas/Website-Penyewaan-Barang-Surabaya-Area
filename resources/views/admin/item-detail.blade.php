@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">Detail Barang</h3>

            <div class="row g-4">

                {{-- Foto Barang --}}
                <div class="col-md-5">
                    @if($item->photo)
                        <img
                            src="{{ asset('storage/'.$item->photo) }}"
                            class="img-fluid rounded"
                            alt="{{ $item->name }}"
                        >
                    @else
                        <div class="alert alert-secondary">
                            Foto barang belum tersedia.
                        </div>
                    @endif
                </div>

                {{-- Informasi Barang --}}
                <div class="col-md-7">

                    <h4 class="fw-bold">{{ $item->name }}</h4>

                    <p class="text-success fw-bold fs-5">
                        Rp{{ number_format($item->price_per_day, 0, ',', '.') }}/hari
                    </p>

                    <hr>

                    <p>
                        <strong>Kategori:</strong>
                        {{ $item->category->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Pemilik:</strong>
                        {{ $item->owner->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Status:</strong>

                        @if($item->status == 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-secondary">Tidak Tersedia</span>
                        @endif
                    </p>

                    <p><strong>Deskripsi:</strong></p>

                    <p>
                        {{ $item->description ?: 'Tidak ada deskripsi.' }}
                    </p>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex gap-2 mt-4">

                        <a
                            href="{{ route('admin.items') }}"
                            class="btn btn-secondary"
                        >
                            Kembali
                        </a>

                        <form
                            action="{{ route('admin.items.destroy', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus Barang
                            </button>
                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
