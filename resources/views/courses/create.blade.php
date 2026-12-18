@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    <div class="card card-body">
        <h3>Tambah Kursus</h3>
        <form action="{{ route('courses.store') }}" method="POST">
            @include('courses._form')
        </form>
    </div>
</div>
@endsection