@extends('layouts.lms')

@section('title', 'Profil saya')

@section('content')
<h1 class="page-title fs-3 mb-4">Profil saya</h1>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card card-body">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="d-flex align-items-center gap-3 mb-4">
                    @if ($profile->avatar)
                        <img src="{{ route('profile.avatar', $user) }}" alt="" width="72" height="72" class="rounded-circle" style="object-fit: cover">
                    @else
                        <i class="bi bi-person-circle text-secondary" style="font-size: 72px; line-height: 1"></i>
                    @endif
                    <div class="flex-grow-1">
                        <label for="avatar" class="form-label mb-1">Foto profil</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                        @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if ($profile->avatar)
                            <div class="form-check mt-1">
                                <input type="checkbox" name="remove_avatar" value="1" id="remove_avatar" class="form-check-input">
                                <label for="remove_avatar" class="form-check-label small">Hapus foto</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea id="bio" name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $profile->bio) }}</textarea>
                    @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-brand">Simpan profil</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-body">
            <h2 class="fs-6 fw-bold mb-3">Ganti kata sandi</h2>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="current_password" class="form-label">Kata sandi saat ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Kata sandi baru</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Ulangi kata sandi baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
                <button class="btn btn-outline-secondary">Ganti kata sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
