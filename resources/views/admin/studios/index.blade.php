@extends('layouts.admin')
@section('title', 'Kelola Studio')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Studio Bioskop</h5>
    <a href="{{ route('admin.studios.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus"></i> Tambah Studio
    </a>
</div>
<div class="row g-3">
    @foreach($studios as $studio)
    <div class="col-md-4">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="fw-bold">{{ $studio->name }}</h6>
                    <span class="badge bg-secondary">{{ strtoupper($studio->type) }}</span>
                    <p class="text-secondary small mt-2 mb-0">
                        <i class="bi bi-grid"></i> {{ $studio->seats_count }} kursi
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.studios.edit', $studio) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.studios.destroy', $studio) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus studio?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
