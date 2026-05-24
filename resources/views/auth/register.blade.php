@extends('layouts.main')

@section('title', 'Daftar')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card bg-dark border-secondary">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-1">🎬 Cinevora</h4>
                    <p class="text-secondary text-center small mb-4">Buat akun baru</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Nama Lengkap</label>
                            <input type="text" name="name"
                                   class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Email</label>
                            <input type="email" name="email"
                                   class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Password</label>
                            <input type="password" name="password"
                                   class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror"
                                   required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>

                    <hr class="border-secondary my-3">
                    <p class="text-center text-secondary small mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-danger">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
