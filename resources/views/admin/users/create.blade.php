@extends('layouts.lms')

@section('title', 'Tambah pengguna')

@section('content')
<h1 class="page-title fs-3 mb-4">Tambah pengguna</h1>
<div class="card card-body" style="max-width: 560px">
    <form action="{{ route('admin.users.store') }}" method="POST">@include('admin.users._form')</form>
</div>
@endsection
