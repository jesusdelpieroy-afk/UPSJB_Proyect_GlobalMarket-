@extends('template.administrador')

@section('title', 'Promociones')
@section('name_section', 'Promociones')
@section('description', 'Descuentos por porcentaje a toda la tienda o a productos elegidos.')
@section('item_section', 'Inicio')
@section('section', 'Promociones')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Promociones</h2><p class="sub">Descuentos por porcentaje a toda la tienda o a productos elegidos.</p></div>
    <a href="{{ route('promociones.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $promociones->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Promoción</th><th>Descuento</th><th>Aplica a</th><th>Vence</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        @forelse ($promociones as $promocion)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><b>{{ $promocion->titulo }}</b>@if ($promocion->descripcion)<br><small class="text-secondary">{{ $promocion->descripcion }}</small>@endif</td>
          <td><b>-{{ $promocion->porcentaje }}%</b></td>
          <td>{{ $promocion->aplica_todos ? 'Todos los productos' : $promocion->productos_count.' producto(s)' }}</td>
          <td>{{ $promocion->vence ? $promocion->vence->format('d/m/Y') : '—' }}</td>
          <td>@if (! $promocion->activa)<span class="tag off">Pausada</span>@elseif (! $promocion->vigente())<span class="tag off">Vencida</span>@else<span class="tag ok">Activa</span>@endif</td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('promociones.edit', $promocion->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('promociones.destroy', $promocion->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-secondary py-4">Aún no hay registros. Crea el primero.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
