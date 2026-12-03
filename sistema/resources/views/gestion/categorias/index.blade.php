@extends('template.administrador')

@section('title', 'Categorías')
@section('name_section', 'Categorías')
@section('description', 'Organizan el catálogo y el menú lateral de la tienda.')
@section('item_section', 'Inicio')
@section('section', 'Categorías')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Categorías</h2><p class="sub">Organizan el catálogo y el menú lateral de la tienda.</p></div>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $categorias->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Nombre</th><th>Descripción</th><th>Productos</th><th></th></tr></thead>
      <tbody>
        @forelse ($categorias as $categoria)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><b>{{ $categoria->nombre }}</b></td>
          <td>{{ $categoria->descripcion }}</td>
          <td><span class="tag ok">{{ $categoria->productos_count }}</span></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('categorias.edit', $categoria->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('categorias.destroy', $categoria->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-secondary py-4">Aún no hay registros. Crea el primero.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
