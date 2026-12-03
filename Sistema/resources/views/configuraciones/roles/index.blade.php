@extends('template.administrador')

@section('title', 'Roles')
@section('name_section', 'Roles')
@section('description', 'Perfiles de acceso de los usuarios del panel.')
@section('item_section', 'Inicio')
@section('section', 'Roles')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Roles</h2><p class="sub">Perfiles de acceso de los usuarios del panel.</p></div>
    <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $roles->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Nombre</th><th>Descripción</th><th>Usuarios</th><th></th></tr></thead>
      <tbody>
        @forelse ($roles as $rol)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><b>{{ $rol->nombre }}</b></td>
          <td>{{ $rol->descripcion }}</td>
          <td><span class="tag ok">{{ $rol->usuarios_count }}</span></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('roles.edit', $rol->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('roles.destroy', $rol->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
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
