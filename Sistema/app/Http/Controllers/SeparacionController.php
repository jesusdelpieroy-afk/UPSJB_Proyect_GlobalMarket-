<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\DetalleVenta;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Lista de trabajo del encargado: qué productos pidieron los clientes que ya pagaron
// (comprobante subido) para apartarlos en la tienda antes de que lleguen a recogerlos.
class SeparacionController extends Controller
{
    public function index(Request $request): View
    {
        $ajuste = Ajuste::actual();
        $q = trim((string) $request->query('q', ''));

        // Pedidos pagados y sin entregar; el buscador filtra por código o nombre del cliente
        $pedidos = Venta::porEntregar()
            ->with(['cliente', 'separadoPor', 'detalles.producto'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('codigo', 'like', '%'.strtoupper($q).'%')
                      ->orWhereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$q}%"));
                });
            })
            ->orderBy('fecha')   // el más antiguo primero: se atiende en orden de llegada
            ->orderBy('id')
            ->get();

        $porSeparar = $pedidos->whereNull('separado_at')->values();
        $separados = $pedidos->whereNotNull('separado_at')->values();

        // Resumen por producto: cuántas unidades en total hay que apartar (solo pedidos aún sin separar)
        $resumen = DetalleVenta::query()
            ->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('productos', 'productos.id', '=', 'detalle_ventas.producto_id')
            ->where('ventas.estado', 'confirmado')
            ->whereNotNull('ventas.codigo')
            ->whereNull('ventas.entregado_at')
            ->whereNull('ventas.separado_at')
            ->groupBy('productos.id', 'productos.nombre', 'productos.imagen')
            ->orderBy('productos.nombre')
            ->get([
                'productos.id', 'productos.nombre', 'productos.imagen',
                DB::raw('SUM(detalle_ventas.cantidad) as unidades'),
                DB::raw('COUNT(DISTINCT ventas.id) as pedidos'),
            ])
            ->map(function ($fila) {
                $fila->url = \App\Support\Imagen::url($fila->imagen);

                return $fila;
            });

        return view('gestion.separar.index', compact('ajuste', 'q', 'porSeparar', 'separados', 'resumen'));
    }

    // Marca el pedido como separado (productos apartados). La fila se bloquea: dos encargados no lo marcan a la vez.
    public function marcar(Request $request, Venta $venta): RedirectResponse
    {
        $ok = DB::transaction(function () use ($venta, $request) {
            $v = Venta::lockForUpdate()->find($venta->id);

            if (! $v || ! $v->vigenteParaEntrega() || $v->estaSeparado()) {
                return false;
            }

            $v->update(['separado_at' => now(), 'separado_por' => $request->user()->id]);

            return true;
        });

        return back()->with(
            $ok ? 'ok' : 'error',
            $ok ? "Pedido {$venta->codigo} marcado como separado." : 'Este pedido ya no se puede separar (fue entregado, anulado o ya estaba separado).'
        );
    }

    // Por si se marcó por error
    public function deshacer(Venta $venta): RedirectResponse
    {
        if (! $venta->vigenteParaEntrega()) {
            return back()->with('error', 'Este pedido ya no está pendiente de entrega.');
        }

        $venta->update(['separado_at' => null, 'separado_por' => null]);

        return back()->with('ok', "Pedido {$venta->codigo} vuelve a «por separar».");
    }
}
