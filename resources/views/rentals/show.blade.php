@extends('layouts.app')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('rentals.index') }}"
           class="text-decoration-none text-success">
            ← Kembali ke Daftar Penyewaan
        </a>

        <h3 class="fw-bold mt-3">Detail Penyewaan</h3>
        <p class="text-muted">
            Informasi lengkap transaksi penyewaan barang.
        </p>
    </div>

    @php
        $isOwner = $rental->item->user_id == auth()->id();
        $isRenter = $rental->renter_id == auth()->id();

        $statusColors = [
            'pending' => 'warning',
            'approved' => 'info',
            'rejected' => 'danger',
            'paid' => 'success',
            'ongoing' => 'primary',
            'returned' => 'secondary',
            'cancelled' => 'dark',
        ];

        $statusColor = $statusColors[$rental->status] ?? 'secondary';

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

        if ($isRenter && in_array($rental->status, ['pending', 'approved'])) {
            $actions = [
                'cancel' => 'Batalkan Penyewaan'
            ];
        }
    @endphp

    {{-- Status Penyewaan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <small class="text-muted">Kode Penyewaan</small>
                <h5 class="fw-bold mb-0">#{{ $rental->id }}</h5>
            </div>

            <div>
                <small class="text-muted d-block mb-1">Status Penyewaan</small>
                <span class="badge bg-{{ $statusColor }} px-3 py-2">
                    {{ ucfirst($rental->status) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Informasi Barang --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Barang</h5>

            <div class="row align-items-center g-3">

                <div class="col-md-4">
                    @if($rental->item->photo)
                        <img
                            src="{{ asset('storage/'.$rental->item->photo) }}"
                            class="img-fluid rounded"
                            style="width:100%; height:220px; object-fit:cover;"
                            alt="{{ $rental->item->name }}"
                        >
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                             style="height:220px;">
                            <span class="text-muted">Tidak ada foto barang</span>
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h5 class="fw-bold">{{ $rental->item->name }}</h5>

                    <p class="text-muted mb-2">
                        Pemilik: {{ $rental->item->owner->name }}
                    </p>

                    <p class="text-success fw-bold mb-0">
                        Rp{{ number_format($rental->item->price_per_day, 0, ',', '.') }}
                        / hari
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- Informasi Penyewaan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Penyewaan</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Nama Penyewa</small>
                    <p class="fw-semibold">{{ $rental->renter->name }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nama Pemilik</small>
                    <p class="fw-semibold">{{ $rental->item->owner->name }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Mulai</small>
                    <p class="fw-semibold">
                        {{ $rental->start_date->format('d/m/Y') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Selesai</small>
                    <p class="fw-semibold">
                        {{ $rental->end_date->format('d/m/Y') }}
                    </p>
                </div>

            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Total Harga</span>
                <h5 class="text-success fw-bold mb-0">
                    Rp{{ number_format($rental->total_price, 0, ',', '.') }}
                </h5>
            </div>

        </div>
    </div>

    {{-- Aksi Penyewaan --}}
    @if(count($actions) > 0)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Aksi Penyewaan</h5>

                @foreach($actions as $action => $label)

                    <form method="POST"
                          action="{{ route('rentals.transition', [$rental, $action]) }}"
                          class="d-inline"
                          onsubmit="return confirm('{{ $label }}?')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn {{ $action === 'reject' || $action === 'cancel' ? 'btn-outline-danger' : 'btn-success' }} mb-2">
                            {{ $label }}
                        </button>

                    </form>

                @endforeach

            </div>
        </div>
    @endif

    {{-- Upload Bukti Pembayaran --}}
    @if($isRenter && $rental->status === 'approved')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Pembayaran</h5>

                <p class="text-muted">
                    Silakan upload bukti pembayaran agar dapat diverifikasi oleh pemilik barang.
                </p>

                <form method="POST"
                      action="{{ route('payments.store', $rental) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <label class="form-label fw-semibold">
                        Bukti Transfer
                    </label>

                    <input type="file"
                           name="proof"
                           class="form-control mb-3"
                           accept=".jpg,.jpeg,.png,.pdf"
                           required>

                    @error('proof')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <button type="submit" class="btn btn-success">
                        Kirim Bukti Pembayaran
                    </button>

                </form>

            </div>
        </div>

    @endif

    {{-- Informasi Pembayaran --}}
    @if($rental->payment)

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Informasi Pembayaran</h5>

                <p>
                    <strong>Jumlah Pembayaran:</strong>
                    Rp{{ number_format($rental->payment->amount, 0, ',', '.') }}
                </p>

                <p>
                    <strong>Status Pembayaran:</strong>
                    <span class="badge bg-secondary">
                        {{ ucfirst($rental->payment->status) }}
                    </span>
                </p>

                <a href="{{ route('payments.download', $rental) }}"
                   class="btn btn-outline-secondary mb-3">
                    Unduh Bukti Pembayaran
                </a>

                {{-- Verifikasi Pembayaran --}}
                @if(
                    $isOwner &&
                    $rental->status === 'approved' &&
                    $rental->payment->status === 'pending'
                )

                    <hr>

                    <h6 class="fw-bold">Verifikasi Pembayaran</h6>

                    <form method="POST"
                          action="{{ route('payments.verify', [$rental, 'verified']) }}"
                          class="d-inline">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-success mb-2">
                            Terima Pembayaran
                        </button>

                    </form>

                    <form method="POST"
                          action="{{ route('payments.verify', [$rental, 'rejected']) }}"
                          class="d-inline">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-outline-danger mb-2">
                            Tolak Pembayaran
                        </button>

                    </form>

                @endif

            </div>
        </div>

    @endif

    {{-- Download Invoice --}}
    @if(in_array($rental->status, ['paid', 'ongoing', 'returned']))

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold">Invoice Penyewaan</h5>

                <p class="text-muted">
                    Invoice tersedia untuk transaksi yang sudah dibayar.
                </p>

                <a href="{{ route('rentals.invoice', $rental) }}"
                   class="btn btn-success">
                    Download Invoice PDF
                </a>

            </div>
        </div>

    @endif

</div>

@endsection
