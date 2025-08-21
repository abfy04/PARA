<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    protected $fillable = [
        'user_id',
        'target_name',
        'target_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relation polymorphic
    public function target()
    {
        return $this->morphTo(__FUNCTION__, 'target_name', 'target_id');
    }
}
