@extends('template.administrador')

@section('title', 'Productos por separar')
@section('name_section', 'Productos por separar')
@section('description', 'Pedidos ya pagados: aparta los productos en la tienda antes de que el cliente llegue')
@section('item_section', 'Inicio')
@section('section', 'Productos por separar')
@section('module', 'Gestión')

@section('content')
<div class="row g-3">
  <div class="col-xl-4">
    <div class="panel-card">
      <div class="ph"><div><h2>Resumen para apartar</h2><p class="sub">Total de unidades de los pedidos pagados que aún no separaste.</p></div></div>
      @forelse ($resumen as $r)
        <div class="d-flex align-items-center gap-2 py-2 border-bottom">
          <img class="thumb {{ $r->imagen ? '' : 'is-logo' }}" src="{{ $r->url ?? asset('img/logo.png') }}" alt="">
          <div class="flex-grow-1"><b>{{ $r->nombre }}</b><br><small class="text-secondary">en {{ $r->pedidos }} pedido(s)</small></div>
          <span class="qty-big">{{ $r->unidades }}</span>
        </div>
      @empty
        <p class="text-secondary small mb-0">No hay productos pendientes de separar.</p>
      @endforelse
    </div>

    <div class="panel-card">
      <form method="GET" action="{{ route('separar.index') }}">
        <label class="form-label" for="q">Buscar pedido</label>
        <div class="input-group">
          <input id="q" name="q" class="form-control" placeholder="Código o nombre del cliente" value="{{ $q }}" autocomplete="off">
          <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-xl-8">
    <div class="panel-card">
      <div class="ph"><div><h2>Por separar <span class="tag low ms-1">{{ $porSeparar->count() }}</span></h2><p class="sub">Del más antiguo al más reciente. Aparta los productos y marca el pedido.</p></div></div>
      @forelse ($porSeparar as $v)
        <div class="border rounded-3 p-3 mb-3">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <div class="code-pill">{{ $v->codigo }}</div>
              <small class="text-secondary">{{ $v->fecha->format('d/m/Y H:i') }} · {{ $v->cliente->nombre ?? 'Sin nombre' }}@if ($v->cliente?->telefono) · {{ $v->cliente->telefono }}@endif</small>
            </div>
            <div class="d-flex gap-2">
              <a class="btn btn-light btn-sm" href="{{ route('verificar.show', $v->codigo) }}">Ver / comprobante</a>
              <form method="POST" action="{{ route('separar.marcar', $v->id) }}">
                @csrf
                <button class="btn btn-success btn-sm" type="submit"><i class="bi bi-box2-heart me-1"></i>Marcar como separado</button>
              </form>
            </div>
          </div>
          <ul class="list-unstyled mt-2 mb-0">
            @foreach ($v->detalles as $d)
              <li class="d-flex justify-content-between py-1 border-top"><span>{{ $d->producto->nombre }}</span><b>× {{ $d->cantidad }}</b></li>
            @endforeach
          </ul>
        </div>
      @empty
        <p class="text-secondary mb-0">{{ $q !== '' ? 'Ningún pedido coincide con la búsqueda.' : 'No hay pedidos pagados esperando ser separados.' }}</p>
      @endforelse
    </div>

    <div class="panel-card">
      <div class="ph"><div><h2>Separados · esperando al cliente <span class="tag ms-1">{{ $separados->count() }}</span></h2><p class="sub">Cuando llegue, verifica su código y marca la entrega.</p></div></div>
      @forelse ($separados as $v)
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 border-bottom">
          <div>
            <b>{{ $v->codigo }}</b> · {{ $v->cliente->nombre ?? 'Sin nombre' }}<br>
            <small class="text-secondary">{{ $v->detalles->map(fn ($d) => $d->cantidad.' × '.$d->producto->nombre)->implode(', ') }}</small><br>
            <small class="text-secondary">Separado {{ $v->separado_at->format('d/m H:i') }}@if ($v->separadoPor) por {{ $v->separadoPor->name }}@endif</small>
          </div>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-primary btn-sm" href="{{ route('verificar.show', $v->codigo) }}">Verificar</a>
            <form method="POST" action="{{ route('separar.deshacer', $v->id) }}">
              @csrf @method('DELETE')
              <button class="btn btn-light btn-sm" type="submit">Deshacer</button>
            </form>
          </div>
        </div>
      @empty
        <p class="text-secondary small mb-0">Todavía no hay pedidos separados.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
