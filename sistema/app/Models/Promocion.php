<?php

namespace App\Models;

use App\Support\Imagen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// «Promocion» se pluraliza mal en inglés (promocions): se indica la tabla real
#[Table('promociones')]
#[Fillable(['titulo', 'descripcion', 'porcentaje', 'aplica_todos', 'vence', 'imagen', 'activa'])]
class Promocion extends Model
{
    protected function casts(): array
    {
        return [
            'porcentaje' => 'integer',
            'aplica_todos' => 'boolean',
            'activa' => 'boolean',
            'vence' => 'date',
        ];
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'producto_promocion');
    }

    // Promociones activas y que no hayan vencido
    public function scopeVigentes(Builder $query): Builder
    {
        return $query->where('activa', true)
            ->where(fn ($q) => $q->whereNull('vence')->orWhere('vence', '>=', today()->toDateString()));
    }

    public function vigente(): bool
    {
        return $this->activa && (! $this->vence || $this->vence->gte(today()));
    }

    public function aplicaA(int $productoId): bool
    {
        return $this->aplica_todos || $this->productos->contains('id', $productoId);
    }

    public function imagenUrl(): ?string
    {
        return Imagen::url($this->imagen);
    }
}
