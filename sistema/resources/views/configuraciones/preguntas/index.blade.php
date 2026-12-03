@extends('template.administrador')

@section('title', 'Preguntas frecuentes')
@section('name_section', 'Preguntas frecuentes')
@section('description', 'Se muestran en la tienda y las usa el asistente virtual.')
@section('item_section', 'Inicio')
@section('section', 'Preguntas frecuentes')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Preguntas frecuentes</h2><p class="sub">Se muestran en la tienda y las usa el asistente virtual.</p></div>
    <a href="{{ route('preguntas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo registro</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $preguntas->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nº</th><th>Orden</th><th>Pregunta</th><th>Respuesta</th><th></th></tr></thead>
      <tbody>
        @forelse ($preguntas as $pregunta)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $pregunta->orden }}</td>
          <td><b>{{ $pregunta->pregunta }}</b></td>
          <td><small class="text-secondary">{{ \Illuminate\Support\Str::limit($pregunta->respuesta, 90) }}</small></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('preguntas.edit', $pregunta->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('preguntas.destroy', $pregunta->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este registro?');">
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
