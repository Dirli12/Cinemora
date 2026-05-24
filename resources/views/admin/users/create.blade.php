@extends('layouts.admin')
@section('title', 'Tambah User')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Tambah User</h6>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                @include('admin.users._form')
                <div class="mb-3">
                    <label class="form-label text-secondary small">Password</label>
                    <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
