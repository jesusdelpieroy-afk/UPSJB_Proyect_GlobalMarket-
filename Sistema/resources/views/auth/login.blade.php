<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Acceso del encargado | {{ config('app.name') }}</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#D2141B">
  <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
<section class="gm-login" id="login">
  <div class="login-side">
    {{-- POST /admin/login → AuthController@login --}}
    <form class="login-box" method="POST" action="{{ route('login.store') }}">
      @csrf
      <img class="logo" src="{{ asset('img/logo.png') }}" alt="Logo de Global Market">
      <h1>Acceso del encargado</h1>
      <p class="lead">Ingresa para gestionar productos, stock, promociones y la portada de tu tienda.</p>
      <div class="mb-3">
        <label class="form-label" for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
               value="{{ old('email', app()->environment('local') ? 'admin@globalmarket.com' : '') }}" required autocomplete="username">
      </div>
      <div class="mb-3">
        <label class="form-label" for="pass">Contraseña</label>
        <input id="pass" name="password" type="password" class="form-control form-control-lg" required autocomplete="current-password">
      </div>
      @if (app()->environment('local'))
        <p class="hint"><i class="bi bi-magic me-1"></i> Entorno local: usuario <b>admin@globalmarket.com</b> · contraseña <b>123456</b>.</p>
      @endif
      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="showPass"><label class="form-check-label small" for="showPass">Mostrar contraseña</label></div>
      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label small" for="remember">Mantener la sesión iniciada</label></div>
      @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
      <button class="btn btn-primary btn-lg w-100" type="submit">Iniciar sesión</button>
      <p class="text-center mt-3 mb-0"><a class="small text-secondary" href="{{ route('tienda.index') }}"><i class="bi bi-arrow-left"></i> Volver a la tienda</a></p>
    </form>
  </div>
  <div class="login-art" aria-hidden="true">
    <div class="hero-stage" id="loginStage">
      <div class="hero-scene">
        <div class="hero-photo p2"><img src="{{ asset('img/local-2.jpg') }}" alt=""></div>
        <div class="hero-photo p1"><img src="{{ asset('img/local-1.jpg') }}" alt=""></div>
        <div class="coin"><div class="face"><img src="{{ asset('img/logo.png') }}" alt=""></div><div class="face back"><img src="{{ asset('img/logo.png') }}" alt=""></div></div>
      </div>
    </div>
    <div class="caption"><b>Global Market</b>Tu tienda, siempre bajo control</div>
  </div>
</section>
<script src="{{ asset('js/panel.js') }}"></script>
</body>
</html>
