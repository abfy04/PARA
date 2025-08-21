<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'status',
        'total_amount',
        'delivery_area_id',
        'name',
        'phone_number',
        'address',
        'city',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryArea()
    {
        return $this->belongsTo(DeliveryAreas::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'target', 'target_name', 'target_id');
    }
}
