@extends('layouts.admin')
@section('title', 'Tambah Film')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Tambah Film Manual</h6>
            <form action="{{ route('admin.movies.store') }}" method="POST">
                @csrf
                @include('admin.movies._form')
                <button class="btn btn-primary mt-3">Simpan</button>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary mt-3 ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
