<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// Guarda y borra imágenes en el disco «public» (storage/app/public), como indica la guía 13.
// En la base de datos solo se guarda la ruta (por ejemplo productos/abc123.png).
// Para verlas desde el navegador hace falta el acceso directo: php artisan storage:link
class Imagen
{
    // $carpeta: productos, promociones o portada
    public static function guardar(UploadedFile $archivo, string $carpeta): string
    {
        return $archivo->store($carpeta, 'public');
    }

    // Borra el archivo anterior (al reemplazar la imagen o al eliminar el registro)
    public static function borrar(?string $ruta): void
    {
        if ($ruta) {
            Storage::disk('public')->delete($ruta);
        }
    }

    // URL pública: asset('storage/' . ruta). Acepta también las rutas antiguas «uploads/...»
    public static function url(?string $ruta): ?string
    {
        if (! $ruta) {
            return null;
        }

        return str_starts_with($ruta, 'uploads/') ? asset($ruta) : asset('storage/'.$ruta);
    }
}
