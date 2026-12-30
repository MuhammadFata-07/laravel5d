@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Ringkasan seluruh platform.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-mortarboard"></i></div>
        <div><div class="num">{{ $studentCount }}</div><div class="lbl">Siswa</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-person-workspace"></i></div>
        <div><div class="num">{{ $instructorCount }}</div><div class="lbl">Pengajar</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-journal-bookmark"></i></div>
        <div><div class="num">{{ $courseCount }}</div><div class="lbl">Kursus</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="icon"><i class="bi bi-easel"></i></div>
        <div><div class="num">{{ $classroomCount }}</div><div class="lbl">Kelas</div></div></div></div>
</div>

<div class="d-flex align-items-center mb-3">
    <h2 class="fs-5 fw-bold mb-0 me-auto">Pengguna terbaru</h2>
    <a href="{{ route('admin.users.index') }}" class="small">Kelola pengguna</a>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <tbody>
            @foreach ($latestUsers as $user)
                <tr><td class="fw-semibold">{{ $user->name }}</td><td class="text-secondary">{{ $user->email }}</td>
                    <td class="text-end"><span class="badge border bg-body-secondary text-body">{{ ['admin' => 'Admin', 'instructor' => 'Pengajar', 'student' => 'Siswa'][$user->role] ?? $user->role }}</span></td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
