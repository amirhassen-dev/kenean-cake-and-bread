<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDeviceToken extends Model
{
    use HasFactory;

    protected $table = 'customer_device_tokens';
    protected $primaryKey = 'token_id';

    protected $fillable = [
        'user_id',
        'branch_id',
        'device_token',
        'endpoint',
        'p256dh',
        'auth_token',
        'platform',
        'app_version',
        'user_agent',
        'last_used_at',
    ];

    protected $hidden = [
        'p256dh',
        'auth_token',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
