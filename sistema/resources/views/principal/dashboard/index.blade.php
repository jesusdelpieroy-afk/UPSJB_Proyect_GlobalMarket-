{{-- Vista hija: hereda la plantilla padre --}}
@extends('template.administrador')

@section('title', 'Dashboard')
@section('name_section', 'Dashboard')
@section('description', 'Resumen de tu tienda')
@section('item_section', 'Inicio')
@section('section', 'Dashboard')
@section('module', 'Principal')

@section('content')
<div class="stat-grid">
  <div class="stat"><div class="ico"><i class="bi bi-box-seam"></i></div><div><b>{{ $stats['total'] }}</b><span>Productos</span></div></div>
  <div class="stat"><div class="ico g"><i class="bi bi-check2-circle"></i></div><div><b>{{ $stats['conStock'] }}</b><span>Con stock</span></div></div>
  <div class="stat"><div class="ico d"><i class="bi bi-slash-circle"></i></div><div><b>{{ $stats['agotados'] }}</b><span>Agotados</span></div></div>
  <div class="stat"><div class="ico y"><i class="bi bi-lightning-charge"></i></div><div><b>{{ $stats['promos'] }}</b><span>Promociones activas</span></div></div>
  <div class="stat"><div class="ico"><i class="bi bi-tags"></i></div><div><b>{{ $stats['categorias'] }}</b><span>Categorías</span></div></div>
  <div class="stat"><div class="ico y"><i class="bi bi-bag-check"></i></div><div><b>{{ $stats['pendientes'] }}</b><span>Pedidos pendientes</span></div></div>
  <div class="stat"><div class="ico g"><i class="bi bi-cash-stack"></i></div><div><b style="font-size:1.15rem">{{ $ajuste->moneda }} {{ number_format($stats['valor'], 2) }}</b><span>Valor del inventario</span></div></div>
</div>

<div class="row g-3">
  <div class="col-xl-7">
    <div class="panel-card h-100">
      <div class="ph"><div><h2>Atajos</h2><p class="sub">Lo que más usarás para actualizar tu tienda.</p></div></div>
      <div class="quick">
        <button type="button" onclick="location.href='{{ route('productos.create') }}'"><i class="bi bi-plus-circle"></i> Nuevo producto</button>
        <button type="button" onclick="location.href='{{ route('promociones.create') }}'"><i class="bi bi-lightning-charge"></i> Nueva promoción</button>
        <button type="button" onclick="location.href='{{ route('categorias.index') }}'"><i class="bi bi-tags"></i> Categorías</button>
        <button type="button" onclick="location.href='{{ route('portada.edit') }}'"><i class="bi bi-image"></i> Editar portada</button>
      </div>
      <h2 class="mt-4 mb-3" style="font-size:1rem;font-weight:800">Últimos productos</h2>
      <div class="table-responsive"><table class="table mb-0"><tbody>
        @forelse ($recientes as $p)
          <tr>
            <td style="width:60px"><img class="thumb {{ $p->imagen ? '' : 'is-logo' }}" src="{{ $p->imagenUrl() ?? asset('img/logo.png') }}" alt=""></td>
            <td><b>{{ $p->nombre }}</b><br><small class="text-secondary">{{ $p->categoria->nombre }}</small></td>
            <td class="text-end fw-bold">{{ $ajuste->moneda }} {{ number_format($p->precio, 2) }}</td>
          </tr>
        @empty
          <tr><td class="text-secondary">Aún no hay productos.</td></tr>
        @endforelse
      </tbody></table></div>
    </div>
  </div>
  <div class="col-xl-5">
    <div class="panel-card h-100">
      <div class="ph"><div><h2>Stock por revisar</h2><p class="sub">Productos agotados o con pocas unidades.</p></div></div>
      @forelse ($porRevisar as $p)
        <div class="cat-row">
          <img class="thumb rounded-3" style="width:40px;height:40px;object-fit:cover" src="{{ $p->imagenUrl() ?? asset('img/logo.png') }}" alt="">
          <span class="name">{{ $p->nombre }}</span>
          @if ($p->stock <= 0)<span class="tag off">Agotado</span>@else<span class="tag low">Quedan {{ $p->stock }}</span>@endif
        </div>
      @empty
        <p class="text-secondary mb-0"><i class="bi bi-check-circle text-success me-1"></i>Todo el stock está en orden.</p>
      @endforelse
      <h2 class="mt-4 mb-3" style="font-size:1rem;font-weight:800">Últimos pedidos</h2>
      @forelse ($pedidos as $v)
        <div class="cat-row">
          <i class="bi bi-bag-check text-primary"></i>
          <span class="name"><a class="text-decoration-none" href="{{ route('ventas.show', $v->id) }}">Pedido #{{ $v->id }}</a> <small>({{ $v->cliente->nombre ?? 'Sin nombre' }})</small></span>
          <span class="tag {{ $v->estado === 'confirmado' ? 'ok' : ($v->estado === 'cancelado' ? 'off' : 'low') }}">{{ ucfirst($v->estado) }}</span>
        </div>
      @empty
        <p class="text-secondary mb-0">Aún no hay pedidos.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
