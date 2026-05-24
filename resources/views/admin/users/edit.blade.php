@extends('layouts.admin')
@section('title', 'Edit User')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Edit User</h6>
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf @method('PUT')
                @include('admin.users._form')
                <div class="mb-3">
                    <label class="form-label text-secondary small">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control bg-dark text-white border-secondary">
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
