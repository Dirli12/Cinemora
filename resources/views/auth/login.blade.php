@extends('layouts.main')

@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card bg-dark border-secondary">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-1">🎬 Cinevora</h4>
                    <p class="text-secondary text-center small mb-4">Masuk ke akun kamu</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Email</label>
                            <input type="email" name="email"
                                   class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Password</label>
                            <input type="password" name="password"
                                   class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror"
                                   required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label text-secondary small" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <hr class="border-secondary my-3">
                    <p class="text-center text-secondary small mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-danger">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
