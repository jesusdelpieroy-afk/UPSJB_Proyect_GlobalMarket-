<header class="gm-topbar">
  <button class="gm-icon-btn" id="burger" type="button" aria-label="Abrir o cerrar menú"><i class="bi bi-list"></i></button>
  {{-- El título del encabezado lo define cada vista con @section('name_section') --}}
  <h1 class="gm-title">@yield('name_section')</h1>
  <div class="ms-auto position-relative">
    <button class="gm-icon-btn" id="bellBtn" type="button" aria-label="Notificaciones" aria-expanded="false">
      <i class="bi bi-bell"></i><span class="gm-badge" data-n="{{ $stockBajo->count() }}">{{ $stockBajo->count() ?: '' }}</span>
    </button>
    <div class="bell-menu" id="bellMenu">
      <h6>Notificaciones</h6>
      @forelse ($stockBajo as $p)
        <div class="it"><i class="bi bi-exclamation-triangle-fill"></i>
          <div><b>{{ $p->nombre }}</b><small>{{ $p->stock <= 0 ? 'Agotado' : 'Quedan '.$p->stock.' unidades' }}</small></div></div>
      @empty
        <div class="it"><i class="bi bi-check-circle-fill" style="color:#1f8a4c"></i>
          <div><b>Todo en orden</b><small>No hay productos con poco stock.</small></div></div>
      @endforelse
    </div>
  </div>
</header>
