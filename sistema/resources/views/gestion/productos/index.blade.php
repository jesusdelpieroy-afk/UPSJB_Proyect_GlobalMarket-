@extends('template.administrador')

@section('title', 'Productos y stock')
@section('name_section', 'Productos y stock')
@section('description', 'Todo lo que cambies aquí se ve al instante en la tienda.')
@section('item_section', 'Inicio')
@section('section', 'Productos y stock')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Productos y stock</h2><p class="sub">Todo lo que cambies aquí se ve al instante en la tienda.</p></div>
    <a href="{{ route('productos.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  {{-- Filtros: el formulario usa GET, así los filtros viajan en la URL (?search=...&categoria_id=...&stock_bajo=1) --}}
  <form action="{{ route('productos.index') }}" method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-12 col-md-4">
      <input type="text" name="search" class="form-control" placeholder="Buscar por nombre" value="{{ request('search') }}">
    </div>
    <div class="col-12 col-md-3">
      <select name="categoria_id" class="form-select" aria-label="Filtrar por categoría">
        <option value="">Todas las categorías</option>
        @foreach ($categorias as $categoria)
          <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-6 col-md-2">
      <div class="form-check">
        <input type="checkbox" name="stock_bajo" value="1" id="stock_bajo" class="form-check-input" @checked(request('stock_bajo'))>
        <label for="stock_bajo" class="form-check-label small">Stock bajo (≤ {{ \App\Models\Producto::STOCK_BAJO }})</label>
      </div>
    </div>
    <div class="col-6 col-md-3 d-flex gap-1">
      <button type="submit" class="btn btn-outline-primary btn-sm w-100" title="Filtrar"><i class="bi bi-search"></i></button>
      <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Limpiar filtros"><i class="bi bi-x-lg"></i></a>
    </div>
  </form>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $productos->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th></th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th></th></tr></thead>
      <tbody>
        @forelse ($productos as $producto)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><img class="thumb {{ $producto->imagen ? '' : 'is-logo' }}" src="{{ $producto->imagenUrl() ?? asset('img/logo.png') }}" alt=""></td>
          <td><b>{{ $producto->nombre }}</b>@if ($producto->descripcion)<br><small class="text-secondary">{{ $producto->descripcion }}</small>@endif</td>
          <td>{{ $producto->categoria->nombre }}</td>
          <td><b>{{ $ajuste->moneda }} {{ number_format($producto->precio, 2) }}</b></td>
          <td>{{ $producto->stock }} @if ($producto->stock <= 0)<span class="tag off ms-1">Agotado</span>@elseif ($producto->stock <= \App\Models\Producto::STOCK_BAJO)<span class="tag low ms-1">Poco stock</span>@endif</td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('productos.edit', $producto->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('productos.destroy', $producto->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-secondary py-4">No se encontraron productos.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
