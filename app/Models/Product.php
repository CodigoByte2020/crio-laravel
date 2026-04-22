<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    
    protected static function booted(): void
    {
        static::saving(function ($product) {
            $product->hover_image = $product->hover_image_path ? '1' : '';
        });
    }

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'hover_image',
        'hover_image_path',
        'tipo',
        'unidad',
        'categoria',
        'subcategoria',
        'rapidin',
        'peso_pieza',
        'peso_caja',
        'temperatura',
        'temperatura_transp',
    ];
}
