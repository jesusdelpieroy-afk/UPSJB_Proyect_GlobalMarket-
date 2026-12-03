@php
  // [texto, icono, ruta, patrón de ruta activa]
  $menu = [
    'Principal' => [
      ['Dashboard', 'house-door', 'dashboard.index', 'dashboard.*'],
      ['Ver tienda', 'shop', 'tienda.index', null],
    ],
    'Gestión' => [
      ['Productos y stock', 'box-seam', 'productos.index', 'productos.*'],
      ['Promociones', 'lightning-charge', 'promociones.index', 'promociones.*'],
      ['Categorías', 'tags', 'categorias.index', 'categorias.*'],
      ['Clientes', 'people', 'clientes.index', 'clientes.*'],
      ['Pedidos y ventas', 'bag-check', 'ventas.index', 'ventas.*'],
      ['Productos por separar', 'box2', 'separar.index', 'separar.*'],
      ['Verificar código', 'qr-code-scan', 'verificar.index', 'verificar.*'],
    ],
    'Configuraciones' => [
      ['Portada', 'image', 'portada.edit', 'portada.*'],
      ['Métodos de pago', 'wallet2', 'pagos.index', 'pagos.*'],
      ['Preguntas frecuentes', 'question-circle', 'preguntas.index', 'preguntas.*'],
      ['Roles', 'shield-check', 'roles.index', 'roles.*'],
      ['Usuarios', 'person-badge', 'usuarios.index', 'usuarios.*'],
      ['Ajustes', 'gear', 'ajustes.edit', 'ajustes.*'],
    ],
  ];
@endphp
<aside class="gm-sidebar" id="sidebar" aria-label="Menú del panel">
  <a class="gm-brand" href="{{ route('dashboard.index') }}" aria-label="Inicio del panel">
    <img src="{{ asset('img/logo.png') }}" alt="Logo de Global Market">
    <span><strong>{{ config('app.name') }}</strong><small>Panel del encargado</small></span>
  </a>

  <nav class="gm-nav" id="sideNav">
    @foreach ($menu as $grupo => $items)
      <div class="gm-nav-title">{{ $grupo }}</div>
      @foreach ($items as [$texto, $icono, $ruta, $patron])
        {{-- request()->routeIs(): marca la opción activa en el listado, el registro y la edición --}}
        <a class="gm-link {{ $patron && request()->routeIs($patron) ? 'active' : '' }}"
           href="{{ route($ruta) }}" @if ($ruta === 'tienda.index') target="_blank" rel="noopener" @endif
           @if ($patron && request()->routeIs($patron)) aria-current="page" @endif>
          <i class="bi bi-{{ $icono }}"></i> {{ $texto }}
          @if ($ruta === 'ventas.index' && $pedidosPendientes > 0)
            <span class="count">{{ $pedidosPendientes }}</span>
          @endif
          @if ($ruta === 'separar.index' && $pedidosPorSeparar > 0)
            <span class="count">{{ $pedidosPorSeparar }}</span>
          @endif
        </a>
      @endforeach
    @endforeach
  </nav>

  <div class="gm-user-wrap">
    <div class="gm-user-menu" id="userMenu" role="menu">
      <div class="head">
        <div class="gm-avatar lg">{{ auth()->user()->iniciales() }}</div>
        <div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small><span class="role">{{ auth()->user()->rol->nombre }}</span></div>
      </div>
      <a class="mi" href="{{ route('ajustes.edit') }}#cuenta"><i class="bi bi-person-circle"></i> Mi cuenta</a>
      <a class="mi" href="{{ route('portada.edit') }}"><i class="bi bi-sliders"></i> Preferencias</a>
      <button class="mi danger" type="button" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
    </div>
    <button class="gm-user" id="userBtn" type="button" aria-expanded="false" aria-haspopup="true">
      <span class="gm-avatar">{{ auth()->user()->iniciales() }}</span>
      <span class="meta"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small></span>
      <i class="bi bi-chevron-up chev"></i>
    </button>
  </div>
</aside>
