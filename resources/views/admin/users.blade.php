@extends('layouts.app')

@section('content')

<style>
    .users-page {
        padding: 25px 10px 45px;
    }

    .users-header {
        background: linear-gradient(135deg, #198754, #105c3b);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .users-header h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .users-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    }

    .users-card .card-body {
        padding: 25px;
    }

    .users-stat {
        background: #e6f4ec;
        color: #198754;
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 600;
        display: inline-block;
    }

    .users-table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .users-table thead th {
        background: #f4f8f5;
        color: #49564d;
        padding: 15px;
        font-size: 14px;
        white-space: nowrap;
    }

    .users-table tbody td {
        padding: 15px;
        font-size: 14px;
    }

    .users-table tbody tr:hover {
        background: #f8fbf9;
    }

    .user-name {
        font-weight: 600;
        color: #198754;
    }

    .role-badge {
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .role-admin {
        background: #d8f3e3;
        color: #146c43;
    }

    .role-user {
        background: #e9ecef;
        color: #495057;
    }

    .users-pagination {
        margin-top: 20px;
    }
</style>

<div class="container-fluid users-page">

    {{-- HEADER --}}
    <div class="users-header">

        <h2>Pengelolaan Pengguna</h2>

        <p class="mb-0">
            Kelola dan pantau seluruh pengguna yang terdaftar
            di platform SewaSekitar.
        </p>

    </div>


    {{-- DAFTAR PENGGUNA --}}
    <div class="card users-card">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Daftar Pengguna
                    </h5>

                    <small class="text-muted">
                        Informasi seluruh akun yang terdaftar.
                    </small>
                </div>

                <div class="users-stat">
                    👥 {{ $users->total() }} Pengguna
                </div>

            </div>


            <div class="table-responsive">

                <table class="table table-hover users-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($users as $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="user-name">
                                        {{ $user->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->phone ?: '-' }}
                                </td>

                                <td>
                                    {{ $user->address ?: '-' }}
                                </td>

                                <td>

                                    @if($user->isAdmin())

                                        <span class="role-badge role-admin">
                                            Admin
                                        </span>

                                    @else

                                        <span class="role-badge role-user">
                                            User
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $user->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">

                                    <div style="font-size: 35px;" class="mb-2">
                                        👥
                                    </div>

                                    <h6 class="fw-bold">
                                        Belum Ada Pengguna
                                    </h6>

                                    <small>
                                        Belum ada pengguna yang terdaftar di SewaSekitar.
                                    </small>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="users-pagination">

                {{ $users->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
