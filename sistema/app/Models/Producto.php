<?php

namespace App\Models;

use App\Support\Imagen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

#[Fillable(['categoria_id', 'nombre', 'descripcion', 'precio', 'stock', 'imagen'])]
class Producto extends Model
{
    public const STOCK_BAJO = 5;

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detallesVenta(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Producto * — * Promocion (tabla pivote producto_promocion)
    public function promociones(): BelongsToMany
    {
        return $this->belongsToMany(Promocion::class, 'producto_promocion');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoStock::class);
    }

    // Método del diagrama: +actualizarStock(): void (descuenta lo vendido) y deja el rastro en el historial
    public function actualizarStock(int $cantidad, ?Venta $venta = null, ?string $motivo = null): void
    {
        $antes = (int) $this->stock;
        $this->decrement('stock', $cantidad);
        $this->registrarMovimiento('salida', -$cantidad, $antes, $venta, $motivo ?? 'Venta');
    }

    // Devuelve unidades al stock (venta anulada o pedido revertido)
    public function reponerStock(int $cantidad, ?Venta $venta = null, ?string $motivo = null): void
    {
        $antes = (int) $this->stock;
        $this->increment('stock', $cantidad);
        $this->registrarMovimiento('entrada', $cantidad, $antes, $venta, $motivo ?? 'Stock repuesto');
    }

    // Cambio manual desde Productos y stock (ya guardado en la columna): solo anota el movimiento
    public function registrarAjuste(int $antes, ?string $motivo = null): void
    {
        $this->registrarMovimiento('ajuste', (int) $this->stock - $antes, $antes, null, $motivo ?? 'Ajuste manual');
    }

    private function registrarMovimiento(string $tipo, int $cantidad, int $antes, ?Venta $venta, string $motivo): void
    {
        // Si todavía no se ejecutó «php artisan migrate», el stock igual se actualiza (solo no hay historial)
        static $existe = null;
        $existe ??= Schema::hasTable('movimientos_stock');

        if (! $existe || $cantidad === 0) {
            return;
        }

        $this->movimientos()->create([
            'venta_id' => $venta?->id,
            'user_id' => auth()->id(),
            'tipo' => $tipo,
            'cantidad' => $cantidad,
            'stock_antes' => $antes,
            'stock_despues' => (int) $this->stock,
            'motivo' => mb_substr($motivo, 0, 150),
        ]);
    }

    // URL pública de la foto (null = se usa el logo)
    public function imagenUrl(): ?string
    {
        return Imagen::url($this->imagen);
    }

    // Mejor descuento (%) entre las promociones vigentes que le corresponden.
    // $promos permite reutilizar una sola consulta cuando se calculan varios productos (evita N+1).
    public function descuento(?Collection $promos = null): int
    {
        $promos ??= Promocion::vigentes()->with('productos:id')->get();

        return (int) $promos
            ->filter(fn (Promocion $x) => $x->aplicaA($this->id))
            ->max('porcentaje');
    }

    public function precioFinal(?Collection $promos = null): float
    {
        return round((float) $this->precio * (100 - $this->descuento($promos)) / 100, 2);
    }
}
