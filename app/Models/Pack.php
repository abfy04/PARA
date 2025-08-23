<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pack extends Model
{
    /** @use HasFactory<\Database\Factories\PackFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'pack_products');
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'target', 'target_name', 'target_id');
    }

     public function favourites()
    {
        return $this->morphMany(Favourite::class, 'target', 'target_name', 'target_id');
    }
}
