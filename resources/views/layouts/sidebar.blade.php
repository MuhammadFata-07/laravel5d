<a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i> Beranda
</a>

@if (auth()->user()->role === 'admin')
    <div class="side-label">Administrasi</div>
    @include('menus.admin')
@elseif (auth()->user()->isInstructor())
    <div class="side-label">Mengajar</div>
    @include('menus.instructor')
@else
    <div class="side-label">Belajar</div>
    @include('menus.student')
@endif
