<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Historial (kardex) del stock: cada vez que sube o baja la cantidad de un producto queda una fila.
        // productos.stock sigue siendo la cantidad actual; esta tabla explica POR QUÉ cambió.
        Schema::create('movimientos_stock', function (Blueprint $table) {
            $table->id();
            // Producto 1 — 0..* MovimientoStock: si se borra el producto, se borra su historial
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            // Venta que originó el movimiento (vacío en los ajustes manuales). Si la venta se anula, queda el rastro.
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->nullOnDelete();
            // Quién lo hizo (vacío cuando el cliente sube su comprobante desde la tienda)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipo', 20);                      // salida | entrada | ajuste
            $table->integer('cantidad');                     // con signo: -2 = bajó 2, +5 = subió 5
            $table->unsignedInteger('stock_antes');
            $table->unsignedInteger('stock_despues');
            $table->string('motivo', 150)->nullable();
            $table->timestamps();

            $table->index(['producto_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_stock');
    }
};
