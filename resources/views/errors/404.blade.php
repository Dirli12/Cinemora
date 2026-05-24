@extends('layouts.main')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <div style="font-size: 5rem;">🎬</div>
        <h1 class="fw-bold display-4 text-danger">404</h1>
        <h5 class="text-secondary mb-4">Halaman Tidak Ditemukan</h5>
        <p class="text-secondary">Halaman yang kamu cari tidak ada atau sudah dipindahkan.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
    </div>
</div>
@endsection
