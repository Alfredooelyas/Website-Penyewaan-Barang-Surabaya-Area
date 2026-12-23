@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">

        <h3 class="mb-4">Profil Pengguna</h3>

        <form method="POST"
              action="{{ route('profile.update') }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Nama
                </label>

                <input type="text"
                       class="form-control"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Email
                </label>

                <input type="email"
                       class="form-control"
                       value="{{ $user->email }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nomor HP
                </label>

                <input type="text"
                       class="form-control"
                       name="phone"
                       value="{{ old('phone', $user->phone) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Alamat
                </label>

                <textarea class="form-control"
                          name="address"
                          rows="3">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Simpan Profil
            </button>

        </form>
    </div>
</div>

@endsection
