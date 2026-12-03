{{-- Una fila del detalle de venta. Se usa dos veces: para volver a dibujar las filas si la validación
     falla y como molde que JavaScript copia al pulsar «Agregar producto».
     items[0][producto_id], items[1][producto_id]... llegan al controlador como el arreglo $request->items.
     data-price guarda el precio para que JavaScript calcule el subtotal en pantalla (el servidor lo vuelve
     a leer de la base de datos: nunca confía en este valor). --}}
<tr>
  <td>
    <select name="items[{{ $index }}][producto_id]" class="form-select form-select-sm" aria-label="Producto">
      <option value="" data-price="0">— Elige un producto —</option>
      @foreach ($productos as $producto)
        <option value="{{ $producto->id }}" data-price="{{ $producto->precio_venta }}"
          @selected(($item['producto_id'] ?? '') == $producto->id)>
          {{ $producto->nombre }} (stock: {{ $producto->stock }})
        </option>
      @endforeach
    </select>
  </td>
  <td>
    <input type="number" name="items[{{ $index }}][cantidad]" min="1" max="999" step="1"
      class="form-control form-control-sm text-center" value="{{ $item['cantidad'] ?? 1 }}" aria-label="Cantidad">
  </td>
  <td class="text-end price">{{ $ajuste->moneda }} 0.00</td>
  <td class="text-end subtotal">{{ $ajuste->moneda }} 0.00</td>
  <td class="text-center">
    <button type="button" class="btn btn-light btn-sm remove-item" title="Quitar" aria-label="Quitar fila"><i class="bi bi-trash"></i></button>
  </td>
</tr>
