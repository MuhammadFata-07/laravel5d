@extends('layouts.lms')

@section('title', 'Ubah kategori')

@section('content')
<h1 class="page-title fs-3 mb-4">Ubah kategori</h1>
<div class="card card-body" style="max-width: 560px">
    <form action="{{ route('instructor.categories.update', $category) }}" method="POST">
        @method('PUT')
        @include('instructor.categories._form')
    </form>
</div>
@endsection
