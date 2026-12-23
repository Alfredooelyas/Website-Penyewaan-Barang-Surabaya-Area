@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">{{ $title }}</h3>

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

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Penyewa</th>
                        <th>Tanggal Sewa</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rentals as $r)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $r->item->name }}
                        </td>

                        <td>
                            {{ $r->renter->name }}
                        </td>

                        <td>
                            {{ $r->start_date->format('d/m/Y') }}
                            -
                            {{ $r->end_date->format('d/m/Y') }}
                        </td>

                        <td>
                            Rp{{ number_format($r->total_price, 0, ',', '.') }}
                        </td>

                        <td>
                            @php
                                $colors = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'paid' => 'info',
                                    'ongoing' => 'primary',
                                    'returned' => 'success',
                                    'cancelled' => 'secondary',
                                ];
                            @endphp

                            <span class="badge bg-{{ $colors[$r->status] ?? 'secondary' }}">
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('rentals.show', $r) }}"
                               class="btn btn-sm btn-success">
                                Detail
                            </a>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada transaksi penyewaan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection

