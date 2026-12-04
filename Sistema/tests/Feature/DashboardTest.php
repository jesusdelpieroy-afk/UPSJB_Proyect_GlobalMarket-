<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_reports_confirmed_best_sellers_for_each_period(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-20 12:00:00', 'America/Lima'));

        try {
            $categoria = Categoria::create(['nombre' => 'Accesorios']);
            $productoDiario = $this->crearProducto($categoria, 'Producto diario');
            $productoQuincenal = $this->crearProducto($categoria, 'Producto quincenal');
            $productoMensual = $this->crearProducto($categoria, 'Producto mensual');

            $this->crearVenta($productoDiario, now(), 3, 30, 'confirmado');
            $this->crearVenta($productoQuincenal, now()->subDays(10), 5, 50, 'confirmado');
            $this->crearVenta($productoMensual, now()->subDays(17), 8, 80, 'confirmado');
            $this->crearVenta($productoMensual, now(), 100, 1000, 'pendiente');

            $rol = Rol::create(['nombre' => 'Encargado']);
            $this->actingAs(User::factory()->create(['rol_id' => $rol->id]));

            $this->get(route('dashboard.index'))
                ->assertOk()
                ->assertViewHas('productSales', function (array $ventas) {
                    return $ventas['diario']->first()['nombre'] === 'Producto diario'
                        && $ventas['diario']->first()['unidades'] === 3
                        && $ventas['quincenal']->first()['nombre'] === 'Producto quincenal'
                        && $ventas['quincenal']->first()['unidades'] === 5
                        && $ventas['mensual']->first()['nombre'] === 'Producto mensual'
                        && $ventas['mensual']->first()['unidades'] === 8;
                })
                ->assertViewHas('salesByDay', function (array $dias) {
                    return count($dias) === 7 && $dias[6]['total'] === 30.0;
                })
                ->assertViewHas('salesStats', fn (array $stats) => $stats['ventasMes'] === 160.0);
        } finally {
            Carbon::setTestNow();
        }
    }

    private function crearProducto(Categoria $categoria, string $nombre): Producto
    {
        return Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => $nombre,
            'precio' => 10,
            'stock' => 20,
        ]);
    }

    private function crearVenta(Producto $producto, Carbon $fecha, int $cantidad, float $total, string $estado): void
    {
        $venta = Venta::create([
            'fecha' => $fecha,
            'estado' => $estado,
            'total' => $total,
            'igv' => 0,
        ]);

        DetalleVenta::create([
            'venta_id' => $venta->id,
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
            'precio_unitario' => 10,
            'subtotal' => $total,
        ]);
    }
}
