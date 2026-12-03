@extends('template.administrador')

@section('title', 'Usuarios')
@section('name_section', 'Usuarios')
@section('description', 'Personas que pueden ingresar al panel del encargado.')
@section('item_section', 'Inicio')
@section('section', 'Usuarios')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Usuarios</h2><p class="sub">Personas que pueden ingresar al panel del encargado.</p></div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $usuarios->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th></th></tr></thead>
      <tbody>
        @forelse ($usuarios as $usuario)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><b>{{ $usuario->name }}</b></td>
          <td>{{ $usuario->email }}</td>
          <td>{{ $usuario->telefono ?? '—' }}</td>
          <td><span class="tag ok">{{ $usuario->rol->nombre }}</span></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('usuarios.edit', $usuario->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('usuarios.destroy', $usuario->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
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
