@extends('layouts.lms')

@section('title', 'Beranda')

@section('content')
<h1 class="page-title fs-3 mb-1">Halo, {{ auth()->user()->name }}</h1>
<p class="text-secondary mb-4">Kamu masuk sebagai {{ auth()->user()->roleLabel() }}.</p>

<div class="card card-body">Selamat datang di Ruang Kelas.</div>
@endsection