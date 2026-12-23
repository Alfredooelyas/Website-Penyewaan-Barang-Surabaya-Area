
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

{{-- Form upload bukti pembayaran --}}
@if(
    auth()->id() == $rental->renter_id
    && $rental->status === 'approved'
)

    <div class="card mt-3">
        <div class="card-body">

            <h5>Upload Bukti Pembayaran</h5>

            <form
                method="POST"
                action="{{ route('payments.store', $rental) }}"
                enctype="multipart/form-data"
            >
                @csrf

                <label class="form-label">
                    Pilih Bukti Transfer
                </label>

                <input
                    type="file"
                    name="proof"
                    class="form-control mb-3"
                    accept=".jpg,.jpeg,.png,.pdf"
                    required
                >

                <button class="btn btn-primary">
                    Kirim Bukti Pembayaran
                </button>

            </form>

        </div>
    </div>

@endif


{{-- Informasi pembayaran --}}
@if($rental->payment)

    <div class="card mt-3">
        <div class="card-body">

            <h5>Informasi Pembayaran</h5>

            <p>
                Status:
                {{ $rental->payment->status }}
            </p>

            <a
                href="{{ route('payments.download', $rental) }}"
                class="btn btn-secondary"
            >
                Unduh Bukti Pembayaran
            </a>

            {{-- Verifikasi oleh pemilik --}}
            @if(
                auth()->id() == $rental->item->user_id
                && $rental->status === 'approved'
                && $rental->payment->status === 'pending'
            )

                <hr>

                <form
                    method="POST"
                    action="{{ route(
                        'payments.verify',
                        [$rental, 'verified']
                    ) }}"
                    class="mb-2"
                >
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-success">
                        Terima Pembayaran
                    </button>
                </form>

                <form
                    method="POST"
                    action="{{ route(
                        'payments.verify',
                        [$rental, 'rejected']
                    ) }}"
                >
                    @csrf
                    @method('PATCH')

                    <button class="btn btn-danger">
                        Tolak Pembayaran
                    </button>
                </form>

            @endif

        </div>
    </div>

@endif


{{-- Download invoice --}}
@if(
    in_array($rental->status, [
        'paid',
        'ongoing',
        'returned'
    ])
)

    <a
        href="{{ route('rentals.invoice', $rental) }}"
        class="btn btn-dark mt-3"
    >
        Download Invoice PDF
    </a>

@endif


            <a href="{{ route('rentals.index') }}"
               class="btn btn-secondary mb-2">
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection
