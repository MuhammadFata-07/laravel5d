@extends('layouts.app')

@section('content')
<div class="col-12 mt-3">
    <div class="card card-body">
        <h3>Ubah Kursus</h3>
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @method('PUT')
            @include('courses._form')
        </form>
    </div>
</div>
@endsection