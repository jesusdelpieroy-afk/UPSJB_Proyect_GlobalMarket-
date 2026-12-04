{{-- Vista hija: hereda la plantilla padre --}}
@extends('template.administrador')

@section('title', 'Dashboard')
@section('name_section', 'Dashboard')
@section('description', 'Resumen de tu tienda')
@section('item_section', 'Inicio')
@section('section', 'Dashboard')
@section('module', 'Principal')

@section('content')
<div class="dashboard-report">
  <div class="dashboard-toolbar">
    <div>
      <h2>Resumen de ventas</h2>
      <p>Indicadores y productos más vendidos de tu tienda.</p>
    </div>
    <button class="btn btn-primary" type="button" onclick="window.print()">
      <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
    </button>
  </div>

  <div class="dashboard-kpis">
    <article class="dashboard-kpi">
      <span class="dashboard-kpi-icon"><i class="bi bi-cash-stack"></i></span>
      <div><b>{{ $ajuste->moneda }} {{ number_format($salesStats['ventasHoy'], 2) }}</b><span>Ventas de hoy</span></div>
    </article>
    <article class="dashboard-kpi">
      <span class="dashboard-kpi-icon green"><i class="bi bi-calendar2-check"></i></span>
      <div><b>{{ $ajuste->moneda }} {{ number_format($salesStats['ventasMes'], 2) }}</b><span>Ventas del mes</span></div>
    </article>
    <article class="dashboard-kpi">
      <span class="dashboard-kpi-icon dark"><i class="bi bi-people"></i></span>
      <div><b>{{ $salesStats['clientes'] }}</b><span>Clientes registrados</span></div>
    </article>
    <article class="dashboard-kpi">
      <span class="dashboard-kpi-icon amber"><i class="bi bi-exclamation-triangle"></i></span>
      <div><b>{{ $salesStats['stockBajo'] }}</b><span>Productos con stock bajo</span></div>
    </article>
  </div>

  <div class="row g-3 dashboard-charts">
    <div class="col-xl-7">
      <section class="panel-card h-100 dashboard-chart-card">
        <div class="ph">
          <div><h2>Ventas de los últimos 7 días</h2><p class="sub">Total vendido por día, considerando ventas confirmadas.</p></div>
        </div>
        <div class="dashboard-chart"><canvas id="sales-by-day-chart" role="img" aria-label="Gráfico de ventas de los últimos siete días"></canvas></div>
      </section>
    </div>
    <div class="col-xl-5">
      <section class="panel-card h-100 dashboard-chart-card">
        <div class="ph">
          <div><h2>Ventas del mes por categoría</h2><p class="sub">Distribución del monto vendido por categoría.</p></div>
        </div>
        <div class="dashboard-chart dashboard-doughnut"><canvas id="category-sales-chart" role="img" aria-label="Gráfico de ventas del mes por categoría"></canvas></div>
      </section>
    </div>
  </div>

  <section class="panel-card dashboard-products-card">
    <div class="ph">
      <div><h2>Productos más vendidos</h2><p class="sub">Unidades vendidas en cada periodo. Solo se cuentan ventas confirmadas.</p></div>
      <div class="dashboard-periods" role="group" aria-label="Periodo de productos más vendidos">
        <button type="button" class="active" data-sales-period="diario" aria-pressed="true">Diario</button>
        <button type="button" data-sales-period="quincenal" aria-pressed="false">Quincenal</button>
        <button type="button" data-sales-period="mensual" aria-pressed="false">Mensual</button>
      </div>
    </div>
    <p class="dashboard-period-caption" id="sales-period-caption">Ventas de hoy</p>
    <div class="dashboard-chart dashboard-product-chart"><canvas id="top-products-chart" role="img" aria-label="Gráfico de productos más vendidos"></canvas></div>

    @php($periodLabels = ['diario' => 'Ventas de hoy', 'quincenal' => 'Últimos 15 días', 'mensual' => 'Mes actual'])
    <div class="dashboard-rankings">
      @foreach ($productSales as $period => $products)
        <div class="dashboard-ranking {{ $period === 'diario' ? 'active' : '' }}" data-ranking-period="{{ $period }}">
          <h3>{{ $periodLabels[$period] }}</h3>
          <div class="table-responsive">
            <table class="table dashboard-ranking-table">
              <thead><tr><th>Producto</th><th class="text-end">Unidades</th></tr></thead>
              <tbody>
                @forelse ($products as $product)
                  <tr><td>{{ $product['nombre'] }}</td><td class="text-end fw-bold">{{ $product['unidades'] }}</td></tr>
                @empty
                  <tr><td colspan="2" class="text-secondary">No hay ventas confirmadas en este periodo.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <section class="dashboard-inventory">
    <h2 class="dashboard-section-title">Resumen de inventario</h2>
    <div class="stat-grid">
      <div class="stat"><div class="ico"><i class="bi bi-box-seam"></i></div><div><b>{{ $stats['total'] }}</b><span>Productos</span></div></div>
      <div class="stat"><div class="ico g"><i class="bi bi-check2-circle"></i></div><div><b>{{ $stats['conStock'] }}</b><span>Con stock</span></div></div>
      <div class="stat"><div class="ico d"><i class="bi bi-slash-circle"></i></div><div><b>{{ $stats['agotados'] }}</b><span>Agotados</span></div></div>
      <div class="stat"><div class="ico y"><i class="bi bi-lightning-charge"></i></div><div><b>{{ $stats['promos'] }}</b><span>Promociones activas</span></div></div>
      <div class="stat"><div class="ico"><i class="bi bi-tags"></i></div><div><b>{{ $stats['categorias'] }}</b><span>Categorías</span></div></div>
      <div class="stat"><div class="ico y"><i class="bi bi-bag-check"></i></div><div><b>{{ $stats['pendientes'] }}</b><span>Pedidos pendientes</span></div></div>
      <div class="stat"><div class="ico g"><i class="bi bi-cash-stack"></i></div><div><b style="font-size:1.15rem">{{ $ajuste->moneda }} {{ number_format($stats['valor'], 2) }}</b><span>Valor del inventario</span></div></div>
    </div>
  </section>

  <div class="row g-3">
    <div class="col-xl-7">
      <div class="panel-card h-100">
        <div class="ph"><div><h2>Atajos</h2><p class="sub">Lo que más usarás para actualizar tu tienda.</p></div></div>
        <div class="quick">
          <button type="button" onclick="location.href='{{ route('productos.create') }}'"><i class="bi bi-plus-circle"></i> Nuevo producto</button>
          <button type="button" onclick="location.href='{{ route('promociones.create') }}'"><i class="bi bi-lightning-charge"></i> Nueva promoción</button>
          <button type="button" onclick="location.href='{{ route('categorias.index') }}'"><i class="bi bi-tags"></i> Categorías</button>
          <button type="button" onclick="location.href='{{ route('portada.edit') }}'"><i class="bi bi-image"></i> Editar portada</button>
        </div>
        <h2 class="mt-4 mb-3" style="font-size:1rem;font-weight:800">Últimos productos</h2>
        <div class="table-responsive"><table class="table mb-0"><tbody>
          @forelse ($recientes as $p)
            <tr>
              <td style="width:60px"><img class="thumb {{ $p->imagen ? '' : 'is-logo' }}" src="{{ $p->imagenUrl() ?? asset('img/logo.png') }}" alt=""></td>
              <td><b>{{ $p->nombre }}</b><br><small class="text-secondary">{{ $p->categoria->nombre }}</small></td>
              <td class="text-end fw-bold">{{ $ajuste->moneda }} {{ number_format($p->precio, 2) }}</td>
            </tr>
          @empty
            <tr><td class="text-secondary">Aún no hay productos.</td></tr>
          @endforelse
        </tbody></table></div>
      </div>
    </div>
    <div class="col-xl-5">
      <div class="panel-card h-100">
        <div class="ph"><div><h2>Stock por revisar</h2><p class="sub">Productos agotados o con pocas unidades.</p></div></div>
        @forelse ($porRevisar as $p)
          <div class="cat-row">
            <img class="thumb rounded-3" style="width:40px;height:40px;object-fit:cover" src="{{ $p->imagenUrl() ?? asset('img/logo.png') }}" alt="">
            <span class="name">{{ $p->nombre }}</span>
            @if ($p->stock <= 0)<span class="tag off">Agotado</span>@else<span class="tag low">Quedan {{ $p->stock }}</span>@endif
          </div>
        @empty
          <p class="text-secondary mb-0"><i class="bi bi-check-circle text-success me-1"></i>Todo el stock está en orden.</p>
        @endforelse
        <h2 class="mt-4 mb-3" style="font-size:1rem;font-weight:800">Últimos pedidos</h2>
        @forelse ($pedidos as $v)
          <div class="cat-row">
            <i class="bi bi-bag-check text-primary"></i>
            <span class="name"><a class="text-decoration-none" href="{{ route('ventas.show', $v->id) }}">Pedido #{{ $v->id }}</a> <small>({{ $v->cliente->nombre ?? 'Sin nombre' }})</small></span>
            <span class="tag {{ $v->estado === 'confirmado' ? 'ok' : ($v->estado === 'cancelado' ? 'off' : 'low') }}">{{ ucfirst($v->estado) }}</span>
          </div>
        @empty
          <p class="text-secondary mb-0">Aún no hay pedidos.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
<script type="application/json" id="dashboard-data">@json($dashboardData)</script>
<span class="dashboard-currency" data-currency="{{ $ajuste->moneda }}" hidden></span>
@endsection

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.2/chart.umd.min.js"></script>
  <script src="{{ asset('js/dashboard.js') }}" defer></script>
@endpush
