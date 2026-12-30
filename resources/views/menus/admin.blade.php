{{-- Menu fitur ditambahkan lewat file di resources/views/menus/admin/<nama>.blade.php --}}
@foreach (['users', 'reports'] as $item)
    @includeIf('menus.admin.' . $item)
@endforeach
