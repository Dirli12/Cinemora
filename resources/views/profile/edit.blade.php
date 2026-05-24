@extends('layouts.main')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            @if(session('status') === 'profile-updated')
            <div class="alert alert-success">Profil berhasil diupdate!</div>
            @endif
            @if(session('status') === 'password-updated')
            <div class="alert alert-success">Password berhasil diubah!</div>
            @endif

            {{-- Update Profil --}}
            <div class="card bg-dark border-secondary mb-4">
                <div class="card-header border-secondary">
                    <h6 class="mb-0 fw-bold">Informasi Profil</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Nama</label>
                            <input type="text" name="name"
                                   class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Email</label>
                            <input type="email" name="email"
                                   class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Nomor Telepon</label>
                            <input type="text" name="phone"
                                   class="form-control bg-dark text-white border-secondary"
                                   value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Role</label>
                            <input type="text" class="form-control bg-dark text-secondary border-secondary"
                                   value="{{ ucfirst($user->role) }}" disabled>
                        </div>
                        <button class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            {{-- Ganti Password --}}
            <div class="card bg-dark border-secondary mb-4">
                <div class="card-header border-secondary">
                    <h6 class="mb-0 fw-bold">Ganti Password</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Password Saat Ini</label>
                            <input type="password" name="current_password"
                                   class="form-control bg-dark text-white border-secondary @error('current_password', 'updatePassword') is-invalid @enderror">
                            @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Password Baru</label>
                            <input type="password" name="password"
                                   class="form-control bg-dark text-white border-secondary @error('password', 'updatePassword') is-invalid @enderror">
                            @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control bg-dark text-white border-secondary">
                        </div>
                        <button class="btn btn-primary">Ganti Password</button>
                    </form>
                </div>
            </div>

            {{-- Hapus Akun --}}
            <div class="card bg-dark border-danger mb-4">
                <div class="card-header border-danger">
                    <h6 class="mb-0 fw-bold text-danger">Hapus Akun</h6>
                </div>
                <div class="card-body">
                    <p class="text-secondary small">Setelah akun dihapus, semua data akan hilang permanen.</p>
                    <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        Hapus Akun Saya
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Modal Hapus Akun --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary">
                <h6 class="modal-title text-danger">Konfirmasi Hapus Akun</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary small">Masukkan password untuk konfirmasi.</p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf @method('DELETE')
                    <div class="mb-3">
                        <input type="password" name="password"
                               class="form-control bg-dark text-white border-secondary"
                               placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Ya, Hapus Akun Saya</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
