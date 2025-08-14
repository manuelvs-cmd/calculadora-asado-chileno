<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category', 
        'default_price',
        'unit',
        'is_active'
    ];
    
    protected $casts = [
        'default_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];
    
    // Scope para productos activos
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope para filtrar por categoría
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
