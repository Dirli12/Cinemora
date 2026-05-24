@extends('layouts.admin')
@section('title', 'Kelola User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Daftar User</h5>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus"></i> Tambah User
    </a>
</div>
<div class="stat-card p-3">
    <table class="table table-dark table-hover">
        <thead>
            <tr class="text-secondary">
                <th>Nama</th><th>Email</th><th>Role</th><th>Telepon</th><th>Bergabung</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td class="text-secondary small">{{ $user->email }}</td>
                <td>
                    @php
                        $roleColor = match($user->role) {
                            'admin'   => 'danger',
                            'manager' => 'warning',
                            'petugas' => 'info',
                            default   => 'secondary',
                        };
                    @endphp
                    <span class="badge bg-{{ $roleColor }}">{{ ucfirst($user->role) }}</span>
                </td>
                <td class="text-secondary small">{{ $user->phone ?? '-' }}</td>
                <td class="text-secondary small">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection
