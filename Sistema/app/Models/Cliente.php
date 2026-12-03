<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'dni', 'telefono'])]
class Cliente extends Model
{
    // Cliente 1 — 0..* Venta
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}
