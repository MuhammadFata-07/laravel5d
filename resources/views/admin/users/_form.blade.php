@csrf
<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="role" class="form-label">Peran</label>
    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
        @foreach (['student' => 'Siswa', 'instructor' => 'Pengajar', 'admin' => 'Admin'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role ?? 'student') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-4">
    <label for="password" class="form-label">Kata sandi {{ isset($user) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-brand">Simpan</button>
<a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
