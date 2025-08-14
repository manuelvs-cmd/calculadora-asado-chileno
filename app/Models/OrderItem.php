<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'friend_id',
        'product_id',
        'quantity',
        'price_per_unit'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:2',
        'price_per_unit' => 'decimal:2'
    ];
    
    // Relaciones
    public function friend()
    {
        return $this->belongsTo(Friend::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Calcular subtotal
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price_per_unit;
    }
}
