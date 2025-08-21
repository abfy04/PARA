<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    /** @use HasFactory<\Database\Factories\NotificationFactory> */
    use HasFactory;

    protected $fillable = [
        'target_name',
        'message',
        'target_id',
        'name',
    ];

    public function target()
    {
        return $this->morphTo(__FUNCTION__, 'target_name', 'target_id');
    }
}
