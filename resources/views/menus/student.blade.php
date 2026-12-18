{{-- Menu fitur ditambahkan lewat file di resources/views/menus/student/<nama>.blade.php --}}
@foreach (['classrooms', 'badges', 'certificates'] as $item)
    @includeIf('menus.student.' . $item)
@endforeach
