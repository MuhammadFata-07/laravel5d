@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    <div class="card card-body">
        <h3>Ubah Kategori</h3>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('categories._form')
        </form>
    </div>
</div>
@endsection