<div class="mb-3">
    <label class="form-label text-secondary small">Nama</label>
    <input type="text" name="name" class="form-control bg-dark text-white border-secondary"
           value="{{ old('name', $user->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label text-secondary small">Email</label>
    <input type="email" name="email" class="form-control bg-dark text-white border-secondary"
           value="{{ old('email', $user->email ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label text-secondary small">Role</label>
    <select name="role" class="form-select bg-dark text-white border-secondary" required>
        @foreach(['user', 'petugas', 'admin', 'manager'] as $role)
        <option value="{{ $role }}"
            {{ old('role', $user->role ?? 'user') === $role ? 'selected' : '' }}>
            {{ ucfirst($role) }}
        </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label text-secondary small">Telepon</label>
    <input type="text" name="phone" class="form-control bg-dark text-white border-secondary"
           value="{{ old('phone', $user->phone ?? '') }}">
</div>
