@extends('template.administrador')

@section('title', 'Métodos de pago')
@section('name_section', 'Métodos de pago')
@section('description', 'Códigos QR de Yape/Plin y cuentas bancarias que verá el cliente al pagar')
@section('item_section', 'Inicio')
@section('section', 'Métodos de pago')
@section('module', 'Configuraciones')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Métodos de pago</h2><p class="sub">El cliente los ve al pagar su pedido en la tienda. Solo se muestran los activos.</p></div>
    <a href="{{ route('pagos.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nuevo método</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $metodos->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>QR</th><th>Método</th><th>Titular</th><th>Número / cuenta</th><th>CCI</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        @forelse ($metodos as $m)
        <tr>
          <td style="width:70px">
            @if ($m->imagenUrl())
              <a href="{{ $m->imagenUrl() }}" target="_blank" rel="noopener"><img class="thumb" src="{{ $m->imagenUrl() }}" alt="QR de {{ $m->nombre }}"></a>
            @else
              <span class="text-secondary small">—</span>
            @endif
          </td>
          <td><b>{{ $m->nombre }}</b>@if ($m->instrucciones)<br><small class="text-secondary">{{ $m->instrucciones }}</small>@endif</td>
          <td>{{ $m->titular ?: '—' }}</td>
          <td>{{ $m->numero ?: '—' }}</td>
          <td>{{ $m->cci ?: '—' }}</td>
          <td><span class="tag {{ $m->activo ? 'ok' : 'off' }}">{{ $m->activo ? 'Activo' : 'Oculto' }}</span></td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('pagos.edit', $m->id) }}" aria-label="Editar"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('pagos.destroy', $m->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este método de pago?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Eliminar"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-secondary py-4">Aún no hay métodos de pago. Agrega tu Yape, Plin o cuenta BCP.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
