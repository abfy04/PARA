<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Categorie;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'company_id',
        'stock',
        'number_click',
        'offer_price',   
    ];

    public function category()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }




    public function packs()
    {
        return $this->belongsToMany(Pack::class, 'pack_products');
    }

    public function offer ()
    {
        return $this->hasOne(Offer::class);
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'target', 'target_name', 'target_id');
    }

    public function favourites()
    {
        return $this->morphMany(Favourite::class, 'target', 'target_name', 'target_id');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'target', 'target_name', 'target_id');
    }

}
