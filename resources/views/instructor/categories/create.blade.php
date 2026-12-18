@extends('layouts.lms')

@section('title', 'Tambah kategori')

@section('content')
<h1 class="page-title fs-3 mb-4">Tambah kategori</h1>
<div class="card card-body" style="max-width: 560px">
    <form action="{{ route('instructor.categories.store') }}" method="POST">
        @include('instructor.categories._form')
    </form>
</div>
@endsection
