<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['product_id', 'description', 'quantity', 'unit', 'unit_price', 'line_total', 'position'];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2'];
    }
}
