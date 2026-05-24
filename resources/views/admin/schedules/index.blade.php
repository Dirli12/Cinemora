@extends('layouts.admin')
@section('title', 'Kelola Jadwal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Jadwal Tayang</h5>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus"></i> Tambah Jadwal
    </a>
</div>
<div class="stat-card p-3">
    <table class="table table-dark table-hover">
        <thead>
            <tr class="text-secondary">
                <th>Film</th><th>Studio</th><th>Tanggal</th><th>Jam</th><th>Harga</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $s)
            <tr>
                <td>{{ Str::limit($s->movie->title, 30) }}</td>
                <td>{{ $s->studio->name }}</td>
                <td>{{ $s->show_date->format('d M Y') }}</td>
                <td>{{ substr($s->show_time, 0, 5) }}</td>
                <td>Rp {{ number_format($s->price, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('admin.schedules.edit', $s) }}" class="btn btn-sm btn-outline-primary me-1">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.schedules.destroy', $s) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus jadwal?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $schedules->links() }}
</div>
@endsection
