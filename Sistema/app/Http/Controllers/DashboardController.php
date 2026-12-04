<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Página principal del panel (ruta /admin con nombre dashboard.index)
    public function index(): View
    {
        $ajuste = Ajuste::actual();
        $total = Producto::count();
        $agotados = Producto::where('stock', '<=', 0)->count();

        $stats = [
            'total' => $total,
            'conStock' => $total - $agotados,
            'agotados' => $agotados,
            'promos' => Promocion::vigentes()->count(),
            'categorias' => Categoria::count(),
            'valor' => (float) Producto::selectRaw('COALESCE(SUM(precio * stock), 0) as v')->value('v'),
            'pendientes' => Venta::where('estado', 'pendiente')->count(),
        ];

        $recientes = Producto::with('categoria')->latest()->take(5)->get();
        $porRevisar = Producto::where('stock', '<=', Producto::STOCK_BAJO)->orderBy('stock')->take(6)->get();
        $pedidos = Venta::with('cliente')->latest()->take(5)->get();

        $ahora = now();
        $hoy = $ahora->copy()->startOfDay();
        $inicioSemana = $hoy->copy()->subDays(6);
        $inicioMes = $ahora->copy()->startOfMonth();
        $inicioQuincena = $hoy->copy()->subDays(14);

        $ventasSemana = Venta::query()
            ->where('estado', 'confirmado')
            ->whereBetween('fecha', [$inicioSemana, $ahora])
            ->get(['fecha', 'total'])
            ->groupBy(fn (Venta $venta) => $venta->fecha->toDateString());

        $salesByDay = collect(range(0, 6))->map(function (int $dias) use ($inicioSemana, $ventasSemana) {
            $dia = $inicioSemana->copy()->addDays($dias);

            return [
                'label' => $dia->format('d/m'),
                'date' => $dia->toDateString(),
                'total' => (float) $ventasSemana->get($dia->toDateString(), collect())->sum('total'),
            ];
        })->all();

        $productSales = [
            'diario' => $this->productosMasVendidos($hoy, $ahora),
            'quincenal' => $this->productosMasVendidos($inicioQuincena, $ahora),
            'mensual' => $this->productosMasVendidos($inicioMes, $ahora),
        ];

        $categorySales = DB::table('categorias')
            ->join('productos', 'productos.categoria_id', '=', 'categorias.id')
            ->join('detalle_ventas', 'detalle_ventas.producto_id', '=', 'productos.id')
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->where('ventas.estado', 'confirmado')
            ->whereBetween('ventas.fecha', [$inicioMes, $ahora])
            ->groupBy('categorias.id', 'categorias.nombre')
            ->orderBy('categorias.nombre')
            ->get([
                'categorias.nombre as nombre',
                DB::raw('SUM(detalle_ventas.subtotal) as total'),
            ])
            ->map(fn ($categoria) => [
                'nombre' => $categoria->nombre,
                'total' => (float) $categoria->total,
            ]);

        $salesStats = [
            'ventasHoy' => (float) Venta::where('estado', 'confirmado')->whereBetween('fecha', [$hoy, $ahora])->sum('total'),
            'ventasMes' => (float) Venta::where('estado', 'confirmado')->whereBetween('fecha', [$inicioMes, $ahora])->sum('total'),
            'clientes' => Cliente::count(),
            'stockBajo' => Producto::where('stock', '<=', Producto::STOCK_BAJO)->count(),
        ];
        $dashboardData = compact('salesByDay', 'categorySales', 'productSales');

        return view('principal.dashboard.index', compact(
            'ajuste',
            'stats',
            'salesStats',
            'salesByDay',
            'categorySales',
            'productSales',
            'dashboardData',
            'recientes',
            'porRevisar',
            'pedidos',
        ));
    }

    /**
     * Return the five products with the most confirmed units sold in a date range.
     *
     * @return Collection<int, array{nombre: string, unidades: int}>
     */
    private function productosMasVendidos(Carbon $desde, Carbon $hasta): Collection
    {
        return DB::table('productos')
            ->join('detalle_ventas', 'detalle_ventas.producto_id', '=', 'productos.id')
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->where('ventas.estado', 'confirmado')
            ->whereBetween('ventas.fecha', [$desde, $hasta])
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('unidades')
            ->orderBy('productos.nombre')
            ->limit(5)
            ->get([
                'productos.nombre as nombre',
                DB::raw('SUM(detalle_ventas.cantidad) as unidades'),
            ])
            ->map(fn ($producto) => [
                'nombre' => $producto->nombre,
                'unidades' => (int) $producto->unidades,
            ]);
    }
}
