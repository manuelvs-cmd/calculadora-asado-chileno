<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    protected $fillable = ['name'];
    
    // Relaciones
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Calcular total del amigo
    public function getTotalCostAttribute()
    {
        return $this->orderItems->sum('subtotal');
    }
}
