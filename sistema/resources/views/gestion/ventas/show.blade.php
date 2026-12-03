@extends('template.administrador')

@section('title', 'Pedido #'.$venta->id)
@section('name_section', 'Pedido #'.$venta->id)
@section('description', 'Detalle de la venta o pedido')
@section('item_section', 'Detalle')
@section('section', 'Pedidos y ventas')
@section('module', 'Gestión')

@section('content')
<div class="row g-3">
  <div class="col-xl-8">
    <div class="panel-card">
      <div class="ph"><div><h2>Productos del pedido</h2><p class="sub">{{ $venta->fecha->format('d/m/Y H:i') }} · Cliente: {{ $venta->cliente->nombre ?? 'Sin nombre' }}@if ($venta->cliente?->telefono) · {{ $venta->cliente->telefono }}@endif</p></div></div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th></th><th>Producto</th><th>Cant.</th><th>P. unitario</th><th>Subtotal</th><th>Stock actual</th></tr></thead>
          <tbody>
            @foreach ($venta->detalles as $d)
            <tr>
              <td style="width:60px"><img class="thumb {{ $d->producto->imagen ? '' : 'is-logo' }}" src="{{ $d->producto->imagenUrl() ?? asset('img/logo.png') }}" alt=""></td>
              <td><b>{{ $d->producto->nombre }}</b></td>
              <td>{{ $d->cantidad }}</td>
              <td>{{ $ajuste->moneda }} {{ number_format($d->precio_unitario, 2) }}</td>
              <td><b>{{ $ajuste->moneda }} {{ number_format($d->subtotal, 2) }}</b></td>
              <td>{{ $d->producto->stock }} {{-- Solo en pedidos pendientes: en uno confirmado el stock ya fue descontado --}}@if ($venta->estado === 'pendiente' && ! $d->validarStock())<span class="tag off ms-1">Insuficiente</span>@endif</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr><td colspan="4" class="text-end text-secondary">IGV incluido (18 %)</td><td colspan="2">{{ $ajuste->moneda }} {{ number_format($venta->igv, 2) }}</td></tr>
            <tr><td colspan="4" class="text-end fw-bold">Total</td><td colspan="2" class="fw-bold">{{ $ajuste->moneda }} {{ number_format($venta->total, 2) }}</td></tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    @if ($venta->codigo)
    <div class="panel-card">
      <div class="ph"><div><h2>Pago y recojo</h2><p class="sub">Código único del cliente para recoger en tienda.</p></div></div>
      <div class="code-pill mb-3">{{ $venta->codigo }}</div>
      <dl class="small mb-3">
        @if ($venta->metodo_pago)<dt>Método de pago</dt><dd>{{ $venta->metodo_pago }}</dd>@endif
        @if ($venta->codigo_operacion)<dt>N.º de operación</dt><dd><b>{{ $venta->codigo_operacion }}</b></dd>@endif
        @if ($venta->comprobante_at)<dt>Comprobante subido</dt><dd>{{ $venta->comprobante_at->format('d/m/Y H:i') }}</dd>@endif
        <dt>Entrega</dt>
        <dd>@if ($venta->entregado_at)<span class="tag ok">Entregado</span> {{ $venta->entregado_at->format('d/m/Y H:i') }}@if ($venta->entregadoPor) · {{ $venta->entregadoPor->name }}@endif
            @elseif ($venta->estado === 'confirmado')<span class="tag low">Por recoger</span>
            @else<span class="tag off">No disponible</span>@endif</dd>
      </dl>
      @if ($venta->comprobante)
        <a href="{{ route('ventas.comprobante', $venta->id) }}" target="_blank" rel="noopener" class="d-block mb-3">
          <img src="{{ route('ventas.comprobante', $venta->id) }}" alt="Comprobante de pago" class="comprobante-img">
        </a>
      @endif
      <a href="{{ route('verificar.show', $venta->codigo) }}" class="btn btn-outline-primary w-100"><i class="bi bi-qr-code-scan me-1"></i>Abrir en verificación</a>
    </div>
    @endif
    <div class="panel-card">
      <div class="ph"><div><h2>Estado del pedido</h2><p class="sub">Confirmar descuenta el stock; cancelar o volver a pendiente lo devuelve.</p></div></div>
      <form method="POST" action="{{ route('ventas.update', $venta->id) }}">
        @csrf
        @method('PUT')
        <label class="form-label" for="estado">Estado</label>
        <select name="estado" id="estado" class="form-select mb-3">
          @foreach (\App\Models\Venta::ESTADOS as $e)
            <option value="{{ $e }}" @selected($venta->estado === $e)>{{ ucfirst($e) }}</option>
          @endforeach
        </select>
        <button class="btn btn-primary w-100" type="submit">Guardar estado</button>
      </form>
      @if ($venta->usuario)<p class="small text-secondary mt-3 mb-0">Atendido por {{ $venta->usuario->name }}.</p>@endif
      <form method="POST" action="{{ route('ventas.destroy', $venta->id) }}" class="mt-3" onsubmit="return confirm('¿Anular esta venta? Si estaba confirmada, el stock será devuelto.');">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger w-100" type="submit"><i class="bi bi-x-circle me-1"></i>Anular venta</button>
      </form>
      <a href="{{ route('ventas.index') }}" class="btn btn-light w-100 mt-2">Volver al listado</a>
    </div>
  </div>
</div>
@endsection
