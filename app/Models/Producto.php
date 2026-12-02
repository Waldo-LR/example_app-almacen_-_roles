<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    // Sesión 03: sin 'codigo' aquí, create() lo ignora.
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'precio'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function cantidad()
    {
        return $this->hasMany(Stock_Almacen::class, 'producto_id', 'id');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }
}
