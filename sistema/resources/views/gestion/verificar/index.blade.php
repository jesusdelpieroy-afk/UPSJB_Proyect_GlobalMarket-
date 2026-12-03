@extends('template.administrador')

@section('title', 'Verificar código')
@section('name_section', 'Verificar código')
@section('description', 'Valida el código o QR que muestra el cliente y entrega sus productos')
@section('item_section', 'Inicio')
@section('section', 'Verificar código')
@section('module', 'Gestión')

@section('content')
<div class="row g-3">
  <div class="col-xl-5">
    <div class="panel-card">
      <div class="ph"><div><h2>Código de recojo</h2><p class="sub">Escribe el código que muestra el cliente o escanea su QR con la cámara.</p></div></div>
      <form method="GET" action="{{ route('verificar.index') }}" id="formCodigo" data-base="{{ route('verificar.index') }}">
        <label class="form-label" for="codigo">Código</label>
        <div class="input-group mb-2">
          <input id="codigo" name="codigo" class="form-control form-control-lg text-uppercase" placeholder="GM-XXXX-XXXX" maxlength="20" autocomplete="off" autocapitalize="characters" spellcheck="false" value="{{ $codigo }}" @if (! $venta) autofocus @endif>
          <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Verificar</button>
        </div>
      </form>
      <button class="btn btn-outline-secondary w-100 mt-2" type="button" id="btnScan"><i class="bi bi-qr-code-scan me-1"></i>Escanear QR con la cámara</button>
      <div id="scanBox" class="scan-box" hidden>
        <video id="scanVideo" playsinline muted></video>
        <div class="scan-frame"></div>
      </div>
      <p class="small text-secondary mt-2 mb-0" id="scanMsg" hidden></p>
    </div>

    <div class="panel-card">
      <div class="ph"><div><h2>Últimas entregas</h2></div></div>
      @forelse ($recientes as $r)
        <a class="d-flex justify-content-between align-items-center text-decoration-none py-2 border-bottom" href="{{ route('verificar.show', $r->codigo) }}">
          <span><b class="text-dark">{{ $r->codigo }}</b><br><small class="text-secondary">{{ $r->cliente->nombre ?? 'Sin nombre' }}</small></span>
          <small class="text-secondary">{{ $r->entregado_at->format('d/m H:i') }}</small>
        </a>
      @empty
        <p class="text-secondary small mb-0">Todavía no se ha entregado ningún pedido con código.</p>
      @endforelse
    </div>
  </div>

  <div class="col-xl-7">
    @if ($codigo)
      @php
        if (! $venta) { [$clase, $icono, $titulo, $texto] = ['bad', 'x-octagon-fill', 'Código no válido', "No existe ningún pedido con el código {$codigo}. Revisa que esté bien escrito."]; }
        elseif ($venta->estado === 'cancelado') { [$clase, $icono, $titulo, $texto] = ['bad', 'x-octagon-fill', 'Pedido anulado', 'Este pedido fue anulado. No se debe entregar.']; }
        elseif ($venta->estado !== 'confirmado') { [$clase, $icono, $titulo, $texto] = ['warn', 'hourglass-split', 'Pago sin confirmar', 'El pedido aún no está confirmado. No entregues hasta confirmarlo.']; }
        elseif ($venta->entregado_at) { [$clase, $icono, $titulo, $texto] = ['warn', 'exclamation-triangle-fill', 'Ya fue entregado', 'Entregado el '.$venta->entregado_at->format('d/m/Y H:i').($venta->entregadoPor ? ' por '.$venta->entregadoPor->name : '').'. No lo entregues otra vez.']; }
        else { [$clase, $icono, $titulo, $texto] = ['good', 'patch-check-fill', 'Código válido', 'Pago confirmado. Entrega los productos de la lista y marca la entrega.']; }
      @endphp
      <div class="verif-banner {{ $clase }}" role="status">
        <i class="bi bi-{{ $icono }}"></i>
        <div><h2>{{ $titulo }}</h2><p>{{ $texto }}</p></div>
      </div>

      @if ($venta)
      <div class="panel-card">
        <div class="ph">
          <div><h2>Pedido {{ $venta->codigo }}</h2><p class="sub">{{ $venta->fecha->format('d/m/Y H:i') }} · Cliente: {{ $venta->cliente->nombre ?? 'Sin nombre' }}@if ($venta->cliente?->telefono) · {{ $venta->cliente->telefono }}@endif</p></div>
          <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-light btn-sm">Ver pedido completo</a>
        </div>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th></th><th>Producto a entregar</th><th class="text-center">Cantidad</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
              @foreach ($venta->detalles as $d)
              <tr>
                <td style="width:60px"><img class="thumb {{ $d->producto->imagen ? '' : 'is-logo' }}" src="{{ $d->producto->imagenUrl() ?? asset('img/logo.png') }}" alt=""></td>
                <td><b>{{ $d->producto->nombre }}</b></td>
                <td class="text-center"><span class="qty-big">{{ $d->cantidad }}</span></td>
                <td class="text-end">{{ $ajuste->moneda }} {{ number_format($d->subtotal, 2) }}</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="3" class="text-end fw-bold">Total pagado</td><td class="text-end fw-bold">{{ $ajuste->moneda }} {{ number_format($venta->total, 2) }}</td></tr></tfoot>
          </table>
        </div>

        <div class="row g-3 align-items-start mt-1">
          <div class="col-md-7 small text-secondary">
            @if ($venta->metodo_pago)<div>Método: <b class="text-dark">{{ $venta->metodo_pago }}</b></div>@endif
            @if ($venta->codigo_operacion)<div>N.º de operación: <b class="text-dark">{{ $venta->codigo_operacion }}</b></div>@endif
            @if ($venta->estado === 'confirmado' && ! $venta->entregado_at)
              <div>Productos: @if ($venta->estaSeparado())<b class="text-success">separados</b> ({{ $venta->separado_at->format('d/m H:i') }})@else<b class="text-warning">aún sin separar</b> · <a href="{{ route('separar.index', ['q' => $venta->codigo]) }}">ir a separarlos</a>@endif</div>
            @endif
            @if ($venta->comprobante)<div><a href="{{ route('ventas.comprobante', $venta->id) }}" target="_blank" rel="noopener"><i class="bi bi-image me-1"></i>Ver comprobante subido</a></div>@endif
          </div>
          <div class="col-md-5">
            @if ($venta->vigenteParaEntrega())
              <form method="POST" action="{{ route('verificar.entregar', $venta->codigo) }}">
                @csrf
                <button class="btn btn-success btn-lg w-100" type="submit"><i class="bi bi-box2-heart me-1"></i>Marcar como entregado</button>
              </form>
            @endif
          </div>
        </div>
      </div>
      @endif
    @else
      <div class="panel-card text-center py-5">
        <i class="bi bi-qr-code-scan display-3 text-secondary"></i>
        <h2 class="h5 fw-bold mt-3">Esperando un código</h2>
        <p class="text-secondary mb-0">Escribe el código del cliente o escanea su QR para ver qué productos le corresponden y si su pago es válido.</p>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/verificar.js') }}"></script>
@endpush
