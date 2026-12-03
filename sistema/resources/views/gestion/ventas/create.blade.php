{{-- Hereda la plantilla padre: menú, encabezado y estilos --}}
@extends('template.administrador')

{{-- Rellena los huecos (@yield) de la plantilla --}}
@section('title', 'Nueva venta')
@section('name_section', 'Pedidos y ventas')
@section('description', 'Registrar una venta de mostrador')
@section('item_section', 'Nueva')
@section('section', 'Pedidos y ventas')
@section('module', 'Gestión')

{{-- Ventas: no hay edit. Se registra, se consulta y, si hubo un error, se anula y se registra otra --}}
@section('content')
<div class="panel-card">
  <div class="ph"><div><h2>Nueva venta</h2><p class="sub">El precio incluye IGV (18 %) y se lee del sistema; al registrar, se descuenta el stock.</p></div></div>
  <form action="{{ route('ventas.store') }}" method="POST">
    @csrf {{-- token de seguridad; sin él aparece el error 419 --}}

    <div class="row g-3 mb-3">
      <div class="col-md-6 col-12">
        <label class="form-label" for="cliente_id">Cliente (opcional)</label>
        <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
          <option value="">— Cliente sin registrar —</option>
          @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>{{ $cliente->nombre }}@if ($cliente->dni) · DNI {{ $cliente->dni }}@endif</option>
          @endforeach
        </select>
        @error('cliente_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6 col-12">
        <label class="form-label">Vendedor</label>
        <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
      </div>
    </div>

    <h6 class="text-uppercase small text-muted mb-2">Productos</h6>

    {{-- Errores del detalle: sin productos, repetidos o stock insuficiente --}}
    @if ($errors->has('items*'))
      <div class="alert alert-danger py-2">
        @foreach ($errors->get('items*') as $mensajes)
          @foreach ((array) $mensajes as $mensaje)
            <div>{{ $mensaje }}</div>
          @endforeach
        @endforeach
      </div>
    @endif

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Producto</th>
            <th class="text-center" style="width:120px">Cantidad</th>
            <th class="text-end" style="width:130px">Precio</th>
            <th class="text-end" style="width:130px">Subtotal</th>
            <th style="width:50px"></th>
          </tr>
        </thead>
        <tbody id="items">
          {{-- Si la validación falla, se vuelven a mostrar las filas enviadas --}}
          @foreach (old('items', []) as $i => $item)
            @include('gestion.ventas.item-row', ['index' => $i, 'item' => $item])
          @endforeach
        </tbody>
        <tfoot>
          <tr><td colspan="3" class="text-end text-secondary">IGV incluido ({{ \App\Http\Controllers\VentaController::IGV }} %)</td><td class="text-end" id="igv">{{ $ajuste->moneda }} 0.00</td><td></td></tr>
          <tr><td colspan="3" class="text-end fw-bold">Total (incluye IGV)</td><td class="text-end fw-bold" id="total">{{ $ajuste->moneda }} 0.00</td><td></td></tr>
        </tfoot>
      </table>
    </div>

    <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-4"><i class="bi bi-plus-lg me-1"></i>Agregar producto</button>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Registrar venta</button>
      <a href="{{ route('ventas.index') }}" class="btn btn-light">Cancelar</a>
    </div>
  </form>
</div>

{{-- Molde de una fila vacía (lo copia el JavaScript) --}}
<template id="item-template">
  @include('gestion.ventas.item-row', ['index' => '__INDEX__', 'item' => []])
</template>
@endsection

{{-- La plantilla padre imprime este bloque con @stack('scripts'). Solo calcula los montos en pantalla. --}}
@push('scripts')
<script>
  (() => {
    const moneda = @json($ajuste->moneda);
    const igvPct = {{ \App\Http\Controllers\VentaController::IGV }};
    const tbody = document.getElementById('items');
    const molde = document.getElementById('item-template').innerHTML;
    let indice = {{ count(old('items', [])) > 0 ? max(array_keys(old('items'))) + 1 : 0 }};
    const fmt = n => moneda + ' ' + n.toFixed(2);

    // Recalcula subtotales, IGV (incluido en el precio) y total
    function recalcular() {
      let total = 0;
      tbody.querySelectorAll('tr').forEach(fila => {
        const opcion = fila.querySelector('select').selectedOptions[0];
        const precio = parseFloat(opcion?.dataset.price || 0);
        const cantidad = parseInt(fila.querySelector('input').value || 0, 10);
        const subtotal = precio * (cantidad > 0 ? cantidad : 0);
        fila.querySelector('.price').textContent = fmt(precio);
        fila.querySelector('.subtotal').textContent = fmt(subtotal);
        total += subtotal;
      });
      document.getElementById('igv').textContent = fmt(total * igvPct / (100 + igvPct));
      document.getElementById('total').textContent = fmt(total);
    }

    // Agregar una fila nueva
    document.getElementById('add-item').addEventListener('click', () => {
      tbody.insertAdjacentHTML('beforeend', molde.replaceAll('__INDEX__', indice++));
      recalcular();
    });

    // Quitar una fila
    tbody.addEventListener('click', e => {
      if (e.target.closest('.remove-item')) {
        e.target.closest('tr').remove();
        recalcular();
      }
    });

    // Recalcular al cambiar el producto o la cantidad
    tbody.addEventListener('input', recalcular);

    // Empieza con una fila si no hay ninguna
    if (tbody.children.length === 0) document.getElementById('add-item').click();
    recalcular();
  })();
</script>
@endpush
