<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// [MODELO] Representa la entidad 'Producto' vinculada a la tabla 'productos' en MySQL
class Producto extends Model
{
    protected $table = 'productos';

    // Campos permitidos para registro (create) y modificación (update)
    protected $fillable = [
        'nombre',
        'precio',
        'stock',
    ];
}