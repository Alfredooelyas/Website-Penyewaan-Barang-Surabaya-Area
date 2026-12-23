@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row g-4">

        <div class="col-md-6">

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

        <div class="col-md-6">

            <h3>{{ $item->name }}</h3>

            <p>{{ $item->description }}</p>

            <h5>
                Rp{{ number_format($item->price_per_day, 0, ',', '.') }}
                / hari
            </h5>

            <p>Kategori: {{ $item->category->name }}</p>

            <p>Pemilik: {{ $item->owner->name }}</p>

            @if($booked->isNotEmpty())
                <div class="alert alert-warning">
                    <strong>Tanggal yang sudah dipesan:</strong>

                    @foreach($booked as $booking)
                        <div>
                            {{ $booking->start_date->format('d/m/Y') }}
                            -
                            {{ $booking->end_date->format('d/m/Y') }}
                        </div>
                    @endforeach
                </div>
            @endif


            @auth
                @if($item->user_id !== auth()->id())

                    <form
                        method="POST"
                        action="{{ route('rentals.store', $item) }}"
                    >
                        @csrf

                        <label class="form-label">Tanggal mulai</label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control mb-2"
                            value="{{ old('start_date') }}"
                            required
                        >

                        <label class="form-label">Tanggal selesai</label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control mb-3"
                            value="{{ old('end_date') }}"
                            required
                        >

                        <button class="btn btn-success">
                            Ajukan Sewa
                        </button>
                    </form>

                @else
                    <div class="alert alert-info">
                        Ini adalah barang milikmu.
                    </div>
                @endif

            @else
                <a href="{{ route('login') }}" class="btn btn-success">
                    Login untuk menyewa
                </a>
            @endauth

        </div>
    </div>

    <a href="{{ route('items.index') }}" class="btn btn-secondary mt-4">
        Kembali
    </a>

    @auth

    @if($item->user_id !== auth()->id())

        <hr>

        <h5>Ajukan Penyewaan</h5>

        <form method="POST"
              action="{{ route('rentals.store', $item) }}">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Tanggal Mulai
                </label>

                <input type="date"
                       name="start_date"
                       class="form-control"
                       min="{{ today()->format('Y-m-d') }}"
                       value="{{ old('start_date') }}"
                       required>

                @error('start_date')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Tanggal Selesai
                </label>

                <input type="date"
                       name="end_date"
                       class="form-control"
                       min="{{ today()->format('Y-m-d') }}"
                       value="{{ old('end_date') }}"
                       required>

                @error('end_date')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit"
                    class="btn btn-success">
                Ajukan Sewa
            </button>

        </form>

    @endif

@else

    <a href="{{ route('login') }}"
       class="btn btn-success">
        Login untuk Menyewa
    </a>

@endauth

</div>
@endsection
