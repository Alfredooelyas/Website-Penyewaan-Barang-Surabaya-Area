@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Daftar Barang</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('items.index') }}" class="row g-2 mb-4">

        <div class="col-md-6">
            <input
                type="text"
                name="q"
                class="form-control"
                value="{{ request('q') }}"
                placeholder="Cari nama barang..."
            >
        </div>

        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(request('category') == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-success w-100">Cari</button>
        </div>

    </form>

    <div class="row g-3">

        @forelse($items as $item)
            <div class="col-md-4">

                <div class="card h-100">

                    @if($item->photo)
                        <img
                            src="{{ asset('storage/'.$item->photo) }}"
                            class="card-img-top"
                            alt="{{ $item->name }}"
                            style="height: 200px; object-fit: cover;"
                        >
                    @endif

                    <div class="card-body">

                        <h5>{{ $item->name }}</h5>

                        <p class="text-muted">
                            {{ $item->category->name }}
                        </p>

                        <p>
                            Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                            / hari
                        </p>

                        <a
                            href="{{ route('items.show', $item) }}"
                            class="btn btn-outline-success"
                        >
                            Detail
                        </a>

                    </div>
                </div>

            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Belum ada barang tersedia.</p>
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>

</div>
@endsection
