@extends('template.administrador')

@section('title', 'Pedidos y ventas')
@section('name_section', 'Pedidos y ventas')
@section('description', 'Ventas registradas y pedidos recibidos desde la tienda')
@section('item_section', 'Inicio')
@section('section', 'Pedidos y ventas')
@section('module', 'Gestión')

@section('content')
<div class="panel-card">
  <div class="ph">
    <div><h2>Pedidos y ventas</h2><p class="sub">Los pedidos pagados con comprobante llegan ya confirmados (con su código de recojo y el stock descontado); los enviados solo por WhatsApp quedan pendientes hasta que los confirmes. También puedes registrar una venta de mostrador.</p></div>
    <a href="{{ route('ventas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Nueva venta</a>
  </div>
  <h6 class="text-uppercase small text-muted mb-3">Total de registros encontrados: {{ $ventas->count() }}</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Pedido</th><th>Código</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Ítems</th><th>Total</th><th>IGV (incl.)</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        @forelse ($ventas as $v)
        <tr>
          <td><b>#{{ $v->id }}</b></td>
          <td>@if ($v->codigo)<code>{{ $v->codigo }}</code>@else<span class="text-secondary">—</span>@endif</td>
          <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
          <td>{{ $v->cliente->nombre ?? 'Sin nombre' }}</td>
          <td>{{ $v->usuario->name ?? 'Tienda en línea' }}</td>
          <td>{{ $v->detalles_count }}</td>
          <td><b>{{ $ajuste->moneda }} {{ number_format($v->total, 2) }}</b></td>
          <td>{{ $ajuste->moneda }} {{ number_format($v->igv, 2) }}</td>
          <td>
            <span class="tag {{ $v->estado === 'confirmado' ? 'ok' : ($v->estado === 'cancelado' ? 'off' : 'low') }}">{{ ucfirst($v->estado) }}</span>
            @if ($v->comprobante)<span class="tag ok" title="Comprobante subido"><i class="bi bi-receipt"></i></span>@endif
            @if ($v->entregado_at)<span class="tag ok" title="Entregado el {{ $v->entregado_at->format('d/m/Y H:i') }}">Entregado</span>@elseif ($v->codigo && $v->estado === 'confirmado')<span class="tag low">Por recoger</span>@endif
          </td>
          <td class="text-nowrap text-end">
            <a class="btn btn-light btn-sm" href="{{ route('ventas.show', $v->id) }}" aria-label="Ver detalle"><i class="bi bi-eye"></i></a>
            <form method="POST" action="{{ route('ventas.destroy', $v->id) }}" class="d-inline" onsubmit="return confirm('¿Anular este pedido? Si estaba confirmado, el stock será devuelto.');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-light btn-sm text-primary" aria-label="Anular" title="Anular"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center text-secondary py-4">Aún no hay ventas. Registra una o espera un pedido desde la tienda.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
