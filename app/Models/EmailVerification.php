<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailVerification extends Model
{
    //
        protected $fillable = [
        'user_id',
        'pending_user_id',
        'purpose',
        'code',
        'expires_at',
    ];

    public function pendingUser()
    {
        return $this->belongsTo(PendingUser::class);
    }
    
}
