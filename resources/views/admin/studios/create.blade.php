@extends('layouts.admin')
@section('title', 'Tambah Studio')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Tambah Studio</h6>
            <form action="{{ route('admin.studios.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary small">Nama Studio</label>
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary"
                           value="{{ old('name') }}" placeholder="Studio 1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Tipe</label>
                    <select name="type" class="form-select bg-dark text-white border-secondary" required>
                        <option value="regular">Regular</option>
                        <option value="vip">VIP</option>
                        <option value="imax">IMAX</option>
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label text-secondary small">Jumlah Baris</label>
                        <input type="number" name="rows" class="form-control bg-dark text-white border-secondary"
                               value="{{ old('rows', 6) }}" min="1" max="26" required>
                        <small class="text-secondary">Maks 26 (A-Z)</small>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary small">Kursi per Baris</label>
                        <input type="number" name="cols" class="form-control bg-dark text-white border-secondary"
                               value="{{ old('cols', 10) }}" min="1" max="20" required>
                    </div>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
