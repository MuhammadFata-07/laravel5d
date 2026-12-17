@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    <div class="card card-body">
        <h3>Tambah Kategori</h3>
        <form action="{{ route('categories.store') }}" method="POST">
            @include('categories._form')
        </form>
    </div>
</div>
@endsection