<?php

namespace App\Models;

use App\Support\Imagen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'titular', 'numero', 'cci', 'instrucciones', 'imagen', 'activo', 'orden'])]
class MetodoPago extends Model
{
    protected $table = 'metodos_pago';

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'orden' => 'integer'];
    }

    // Solo los activos se muestran al cliente
    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('orden')->orderBy('id');
    }

    // Foto del QR (null = no tiene)
    public function imagenUrl(): ?string
    {
        return Imagen::url($this->imagen);
    }
}
