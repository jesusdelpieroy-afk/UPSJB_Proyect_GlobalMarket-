<?php

namespace App\Providers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Índices de texto de máximo 191 caracteres (compatibilidad con MySQL)
        Schema::defaultStringLength(191);

        // Datos que necesitan los parciales del panel en todas las páginas
        View::composer('partials.header', function ($view) {
            $view->with('stockBajo', Producto::where('stock', '<=', Producto::STOCK_BAJO)
                ->orderBy('stock')->take(6)->get());
        });
        View::composer('partials.sidebar', function ($view) {
            $view->with('pedidosPendientes', Venta::where('estado', 'pendiente')->count());
            // Pedidos pagados que aún no se han apartado (0 si todavía no se ejecutó php artisan migrate)
            $porSeparar = 0;
            try {
                $porSeparar = Venta::porEntregar()->whereNull('separado_at')->count();
            } catch (\Throwable $e) {
                //
            }
            $view->with('pedidosPorSeparar', $porSeparar);
        });
    }
}
