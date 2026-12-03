<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['codigo', 'cliente_id', 'user_id', 'fecha', 'estado', 'total', 'igv', 'metodo_pago',
    'codigo_operacion', 'comprobante', 'comprobante_hash', 'comprobante_at', 'entregado_at', 'entregado_por', 'separado_at', 'separado_por'])]
class Venta extends Model
{
    public const ESTADOS = ['pendiente', 'confirmado', 'cancelado'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'comprobante_at' => 'datetime',
            'entregado_at' => 'datetime',
            'separado_at' => 'datetime',
            'total' => 'decimal:2',
            'igv' => 'decimal:2',
        ];
    }

    // Letras y números sin caracteres que se confunden (sin 0/O, 1/I/L)
    private const ALFABETO_CODIGO = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    // Código de recojo único (ej.: GM-7K3Q-9XPA). Se comprueba contra la base y la columna
    // tiene índice UNIQUE: nunca habrá dos pedidos con el mismo código.
    public static function generarCodigo(): string
    {
        do {
            $parte = fn () => implode('', array_map(
                fn () => self::ALFABETO_CODIGO[random_int(0, strlen(self::ALFABETO_CODIGO) - 1)], range(1, 4)));
            $codigo = 'GM-'.$parte().'-'.$parte();
        } while (static::where('codigo', $codigo)->exists());

        return $codigo;
    }

    // Quita espacios y pasa a mayúsculas lo que escribe o escanea el encargado
    public static function normalizarCodigo(string $texto): string
    {
        return strtoupper(trim($texto));
    }

    // ¿Pagado y todavía sin entregar? Solo entonces el código sirve para recoger
    public function vigenteParaEntrega(): bool
    {
        return $this->estado === 'confirmado' && $this->entregado_at === null;
    }

    // Pedidos con código, pagados y aún no entregados: los que el encargado debe tener listos en la tienda.
    // (Las ventas de mostrador no tienen código ni se recogen después, por eso no aparecen aquí.)
    public function scopePorEntregar(Builder $query): Builder
    {
        return $query->where('estado', 'confirmado')->whereNotNull('codigo')->whereNull('entregado_at');
    }

    public function estaSeparado(): bool
    {
        return $this->separado_at !== null;
    }

    public function separadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'separado_por');
    }

    public function entregadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entregado_por');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Quien atendió el pedido (puede estar vacío: pedido hecho desde la tienda)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Venta 1 ◆— 1..* DetalleVenta
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Método del diagrama: +calcularTotal(): double
    // Los precios ya incluyen el IGV (18 %): se separa del total.
    public function calcularTotal(): float
    {
        $this->total = round($this->detalles()->sum('subtotal'), 2);
        $this->igv = round($this->total * 18 / 118, 2); // total × 18 / 118

        return (float) $this->total;
    }
}
