<!doctype html>
<html lang="es" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#D2141B">
  {{-- Hueco 1: título de la pestaña --}}
  <title>@yield('title') | Panel · {{ config('app.name') }}</title>
  <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  {{-- asset(): rutas desde public/, funcionan en cualquier URL --}}
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
  @stack('styles')
</head>
<body>

{{-- Parcial: menú lateral --}}
@include('partials.sidebar')
<div class="gm-overlay" id="sbOverlay"></div>

<div class="gm-main">
  {{-- Parcial: encabezado (muestra el hueco name_section) --}}
  @include('partials.header')

  <div class="gm-subbar">
    {{-- Hueco: descripción de la página --}}
    <span>@yield('description')</span>
    {{-- Breadcrumb: tres huecos --}}
    <nav aria-label="Ruta de navegación">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">@yield('item_section')</li>
        <li class="breadcrumb-item">@yield('section')</li>
        <li class="breadcrumb-item active" aria-current="page">@yield('module')</li>
      </ol>
    </nav>
  </div>

  <main class="gm-content">
    @include('partials.alertas')
    {{-- Hueco principal: el contenido propio de cada vista --}}
    @yield('content')
  </main>
</div>

{{-- Parcial: modal de cierre de sesión --}}
@include('partials.modal-logout')

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/panel.js') }}"></script>
{{-- Scripts propios de cada vista (por ejemplo el detalle dinámico de la venta) --}}
@stack('scripts')
</body>
</html>
