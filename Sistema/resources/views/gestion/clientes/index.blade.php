@extends('template.administrador')

@section('title', 'Clientes')
@section('name_section', 'Clientes')
@section('description', 'Personas que hicieron pedidos en la tienda.')
@section('item_section', 'Inicio')
@section('section', 'Clientes')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Clientes</h2><p class="sub">Personas que hicieron pedidos en la tienda.</p></div>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $clientes->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Nombre</th><th>DNI</th><th>Teléfono</th><th>Pedidos</th><th></th></tr></thead>
      <tbody>
        @forelse ($clientes as $cliente)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><b>{{ $cliente->nombre }}</b></td>
          <td>{{ $cliente->dni ?? '—' }}</td>
          <td>{{ $cliente->telefono ?? '—' }}</td>
          <td><span class="tag ok">{{ $cliente->ventas_count }}</span></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('clientes.edit', $cliente->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('clientes.destroy', $cliente->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">Aún no hay registros. Crea el primero.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
