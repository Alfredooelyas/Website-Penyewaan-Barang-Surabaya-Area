@extends('layouts.app')

@section('content')
<style>
    .admin-items {
        padding: 25px 10px 45px;
    }

    .items-header {
        background: linear-gradient(135deg, #198754, #105c3b);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .items-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
    }

    .items-table th {
        background: #f4f8f5;
        padding: 15px;
        white-space: nowrap;
    }

    .items-table td {
        padding: 15px;
        vertical-align: middle;
    }

    .item-photo {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 10px;
    }
</style>

<div class="container-fluid admin-items">

    <div class="items-header">
        <h2>Pengelolaan Barang</h2>
        <p class="mb-0">
            Pantau seluruh barang yang tersedia di SewaSekitar.
        </p>
    </div>

    <div class="card items-card">
        <div class="card-body">

            {{-- Pesan berhasil --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan kesalahan --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Daftar Barang</h5>

                <span class="badge bg-success">
                    {{ $items->total() }} Barang
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover items-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Barang</th>
                            <th>Pemilik</th>
                            <th>Kategori</th>
                            <th>Harga / Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $item)
                            <tr>

                                <td>
                                    {{ $items->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($item->photo)
                                        <img
                                            src="{{ asset('storage/'.$item->photo) }}"
                                            class="item-photo"
                                            alt="{{ $item->name }}"
                                        >
                                    @else
                                        <span class="text-muted">
                                            Tidak ada foto
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $item->name }}</strong>
                                </td>

                                <td>
                                    {{ $item->owner->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->category->name ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                                </td>

                                {{-- Mengubah Status Barang --}}
                                <td>
                                    <form
                                        action="{{ route('admin.items.status', $item->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()"
                                        >

                                            <option value="available"
                                                {{ $item->status == 'available' ? 'selected' : '' }}>
                                                Tersedia
                                            </option>

                                            <option value="inactive"
                                                {{ $item->status == 'inactive' ? 'selected' : '' }}>
                                                Tidak Tersedia
                                            </option>

                                        </select>
                                    </form>
                                </td>

                                {{-- Tombol Detail --}}
                                <td>
                                    <a
                                        href="{{ route('admin.items.show', $item->id) }}"
                                        class="btn btn-sm btn-success"
                                    >
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <h6>Belum Ada Barang</h6>

                                    <small class="text-muted">
                                        Belum ada barang yang terdaftar.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
