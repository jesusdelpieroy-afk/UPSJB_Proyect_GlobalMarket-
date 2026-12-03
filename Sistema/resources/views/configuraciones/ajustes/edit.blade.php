@extends('template.administrador')

@section('title', 'Ajustes')
@section('name_section', 'Ajustes')
@section('description', 'Datos de la tienda y cuenta de acceso')
@section('item_section', 'Inicio')
@section('section', 'Ajustes')
@section('module', 'Configuraciones')

@section('content')
<div class="row g-3">
  <div class="col-xl-6">
    <div class="panel-card h-100">
      <div class="ph"><div><h2>Datos de la tienda</h2></div></div>
      <form method="POST" action="{{ route('ajustes.update') }}">
        @csrf
        @method('PUT')
        <div class="mb-3"><label class="form-label" for="nombre">Nombre de la tienda</label>
          <input id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $ajuste->nombre) }}">
          @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label" for="descripcion_corta">Descripción corta</label>
          <input id="descripcion_corta" name="descripcion_corta" class="form-control" maxlength="60" value="{{ old('descripcion_corta', $ajuste->descripcion_corta) }}"></div>
        <div class="row g-3 mb-3">
          <div class="col-sm-8"><label class="form-label" for="whatsapp">WhatsApp para pedidos</label>
            <input id="whatsapp" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" inputmode="numeric" value="{{ old('whatsapp', $ajuste->whatsapp) }}">
            @error('whatsapp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            <div class="form-text">Con código de país y sin +. Ej.: 51987654321</div></div>
          <div class="col-sm-4"><label class="form-label" for="moneda">Moneda</label>
            <input id="moneda" name="moneda" class="form-control" maxlength="4" value="{{ old('moneda', $ajuste->moneda) }}"></div>
        </div>
        <div class="mb-3"><label class="form-label" for="direccion">Dirección (opcional)</label>
          <input id="direccion" name="direccion" class="form-control" maxlength="120" value="{{ old('direccion', $ajuste->direccion) }}"></div>
        <div class="mb-3"><label class="form-label" for="horario">Horario de atención (opcional)</label>
          <input id="horario" name="horario" class="form-control" maxlength="100" placeholder="Ej. Lunes a sábado, 9:00 a 20:00" value="{{ old('horario', $ajuste->horario) }}"></div>
        <p class="form-text">Las preguntas frecuentes se administran en <a href="{{ route('preguntas.index') }}">Configuraciones › Preguntas frecuentes</a>.</p>
        <button class="btn btn-primary" type="submit">Guardar datos</button>
      </form>
    </div>
  </div>
  <div class="col-xl-6" id="cuenta">
    <div class="panel-card h-100">
      <div class="ph"><div><h2>Cuenta de acceso</h2></div></div>
      <form method="POST" action="{{ route('ajustes.cuenta') }}" autocomplete="off">
        @csrf
        @method('PUT')
        <div class="mb-3"><label class="form-label" for="email">Correo electrónico</label>
          <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}">
          @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
        <div class="row g-3 mb-2">
          <div class="col-sm-6"><label class="form-label" for="password">Nueva contraseña</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            <div class="form-text">Mínimo 6 caracteres. Vacía = no cambia.</div></div>
          <div class="col-sm-6"><label class="form-label" for="password_confirmation">Repite la contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
        </div>
        <button class="btn btn-primary" type="submit">Guardar cuenta</button>
      </form>
    </div>
  </div>
</div>
@endsection
