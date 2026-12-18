@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror" autofocus>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="role" class="form-label">Daftar sebagai</label>
        <select id="role" name="role" class="form-select">
            <option value="student" @selected(old('role') === 'student')>Siswa</option>
            <option value="instructor" @selected(old('role') === 'instructor')>Pengajar</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
    </div>
    <button class="btn btn-brand w-100 py-2">Buat akun</button>
</form>
<p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
