@extends('layouts.main')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <div style="font-size: 5rem;">🚫</div>
        <h1 class="fw-bold display-4 text-danger">403</h1>
        <h5 class="text-secondary mb-4">Akses Ditolak</h5>
        <p class="text-secondary">Kamu tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
    </div>
</div>
@endsection
