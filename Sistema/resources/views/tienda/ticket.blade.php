<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Pedido {{ $venta->codigo }} | {{ $a->nombre }}</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#D2141B">
  <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
</head>
<body class="ticket-body">
<main class="ticket-wrap">
  <a class="ticket-back" href="{{ route('tienda.index') }}"><i class="bi bi-arrow-left"></i> Volver a la tienda</a>

  <article class="ticket" aria-labelledby="tkTitulo">
    <header class="ticket-head">
      <img src="{{ asset('img/logo.png') }}" alt="">
      <div><b>{{ $a->nombre }}</b><small>Pase de recojo</small></div>
    </header>

    @if ($venta->estado === 'cancelado')
      <div class="ticket-state bad"><i class="bi bi-x-octagon-fill"></i> Pedido anulado</div>
    @elseif ($venta->entregado_at)
      <div class="ticket-state warn"><i class="bi bi-box2-heart-fill"></i> Entregado el {{ $venta->entregado_at->format('d/m/Y H:i') }}</div>
    @elseif ($venta->estado === 'confirmado')
      <div class="ticket-state good"><i class="bi bi-patch-check-fill"></i> Pago registrado · listo para recoger</div>
    @else
      <div class="ticket-state warn"><i class="bi bi-hourglass-split"></i> Pendiente de confirmación</div>
    @endif

    <div class="ticket-code" id="tkTitulo" aria-label="Código del pedido">{{ $venta->codigo }}</div>
    <div class="ticket-qr" id="tkQr" data-url="{{ $verificarUrl }}" aria-label="Código QR del pedido"></div>
    <p class="ticket-help">Muestra este código o el QR en la tienda para recoger tus productos. <b>Es único y solo sirve una vez.</b></p>

    <ul class="ticket-items">
      @foreach ($venta->detalles as $d)
        <li><span><b>{{ $d->cantidad }}</b> × {{ $d->producto->nombre }}</span><span>{{ $a->moneda }} {{ number_format($d->subtotal, 2) }}</span></li>
      @endforeach
      <li class="total"><span>Total pagado</span><span>{{ $a->moneda }} {{ number_format($venta->total, 2) }}</span></li>
    </ul>

    <dl class="ticket-meta">
      <div><dt>Cliente</dt><dd>{{ $venta->cliente->nombre ?? '—' }}</dd></div>
      <div><dt>Fecha</dt><dd>{{ $venta->fecha->format('d/m/Y H:i') }}</dd></div>
      @if ($a->direccion)<div><dt>Recoge en</dt><dd>{{ $a->direccion }}</dd></div>@endif
      @if ($a->horario)<div><dt>Horario</dt><dd>{{ $a->horario }}</dd></div>@endif
    </dl>

    <div class="ticket-actions">
      <button class="btn btn-primary" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Imprimir / guardar PDF</button>
      <button class="btn btn-light" type="button" id="tkCopy" data-code="{{ $venta->codigo }}"><i class="bi bi-copy me-1"></i>Copiar código</button>
    </div>
  </article>
</main>

<script src="{{ asset('js/qr.js') }}"></script>
<script>
  (function () {
    var box = document.getElementById("tkQr");
    try { box.innerHTML = GMQR.svg(box.dataset.url, { size: 220 }); } catch (e) { box.hidden = true; }
    document.getElementById("tkCopy").addEventListener("click", function (e) {
      var b = e.currentTarget;
      (navigator.clipboard ? navigator.clipboard.writeText(b.dataset.code) : Promise.reject()).then(function () {
        b.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado';
      }).catch(function () { b.textContent = b.dataset.code; });
    });
  })();
</script>
</body>
</html>
