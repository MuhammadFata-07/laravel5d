@extends('layouts.lms')

@section('title', 'Ubah pengguna')

@section('content')
<h1 class="page-title fs-3 mb-4">Ubah pengguna</h1>
<div class="card card-body" style="max-width: 560px">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">@method('PUT') @include('admin.users._form')</form>
</div>
@endsection
