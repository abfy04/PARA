<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    /** @use HasFactory<\Database\Factories\OfferFactory> */
    use HasFactory;
    protected $fillable = [
        'start_date',
        'end_date',
        'product_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
