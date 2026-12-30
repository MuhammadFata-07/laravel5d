{{-- Menu fitur ditambahkan lewat file di resources/views/menus/instructor/<nama>.blade.php --}}
@foreach (['classrooms', 'courses', 'categories', 'quizzes', 'analytics'] as $item)
    @includeIf('menus.instructor.' . $item)
@endforeach
