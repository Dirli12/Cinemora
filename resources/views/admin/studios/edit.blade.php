@extends('layouts.admin')
@section('title', 'Edit Studio')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Edit Studio</h6>
            <form action="{{ route('admin.studios.update', $studio) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-secondary small">Nama Studio</label>
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary"
                           value="{{ $studio->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Tipe</label>
                    <select name="type" class="form-select bg-dark text-white border-secondary" required>
                        <option value="regular" {{ $studio->type === 'regular' ? 'selected' : '' }}>Regular</option>
                        <option value="vip"     {{ $studio->type === 'vip'     ? 'selected' : '' }}>VIP</option>
                        <option value="imax"    {{ $studio->type === 'imax'    ? 'selected' : '' }}>IMAX</option>
                    </select>
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
