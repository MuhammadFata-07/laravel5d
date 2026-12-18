{{-- Menu fitur ditambahkan lewat file di resources/views/menus/instructor/<nama>.blade.php --}}
@foreach (['categories', 'courses', 'classrooms', 'quizzes'] as $item)
    @includeIf('menus.instructor.' . $item)
@endforeach
