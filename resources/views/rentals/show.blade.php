
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h4>Detail Penyewaan #{{ $rental->id }}</h4>
        </div>

        <div class="card-body">

            <h5>Informasi Barang</h5>

            <p>
                <strong>Nama Barang:</strong>
                {{ $rental->item->name }}
            </p>

            <p>
                <strong>Pemilik:</strong>
                {{ $rental->item->owner->name }}
            </p>

            <hr>

            <h5>Informasi Penyewaan</h5>

            <p>
                <strong>Nama Penyewa:</strong>
                {{ $rental->renter->name }}
            </p>

            <p>
                <strong>Tanggal Mulai:</strong>
                {{ $rental->start_date->format('d/m/Y') }}
            </p>

            <p>
                <strong>Tanggal Selesai:</strong>
                {{ $rental->end_date->format('d/m/Y') }}
            </p>

            <p>
                <strong>Total Harga:</strong>
                Rp{{ number_format($rental->total_price, 0, ',', '.') }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-secondary">
                    {{ ucfirst($rental->status) }}
                </span>
            </p>

            <hr>

            @php
                $isOwner = $rental->item->user_id === auth()->id();
                $isRenter = $rental->renter_id === auth()->id();

                $actions = [];

                if ($isOwner && $rental->status === 'pending') {
                    $actions = [
                        'approve' => 'Setujui Penyewaan',
                        'reject' => 'Tolak Penyewaan'
                    ];
                }

                if ($isOwner && $rental->status === 'paid') {
                    $actions = [
                        'handover' => 'Konfirmasi Barang Diserahkan'
                    ];
                }

                if ($isOwner && $rental->status === 'ongoing') {
                    $actions = [
                        'return' => 'Konfirmasi Barang Dikembalikan'
                    ];
                }

                if (
                    $isRenter &&
                    in_array($rental->status, ['pending', 'approved'])
                ) {
                    $actions = [
                        'cancel' => 'Batalkan Penyewaan'
                    ];
                }
            @endphp

            @foreach($actions as $action => $label)

                <form method="POST"
                      action="{{ route('rentals.transition', [$rental, $action]) }}"
                      class="d-inline"
                      onsubmit="return confirm('{{ $label }}?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success mb-2">
                        {{ $label }}
                    </button>

                </form>

            @endforeach

            <a href="{{ route('rentals.index') }}"
               class="btn btn-secondary mb-2">
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection
