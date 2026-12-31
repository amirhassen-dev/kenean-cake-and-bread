<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $primaryKey = 'payment_id';

    protected $fillable = [
        'order_id',
        'branch_id',
        'payment_method',
        'amount',
        'payment_status',
        'transaction_reference',
        'payment_screenshot',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'is_test',
        'test_details',
        'refund_reason',
        'refund_amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'is_test' => 'boolean',
        'test_details' => 'array',
        'verified_at' => 'datetime',
    ];

    protected $appends = [
        'receipt_url',
    ];

    public function getReceiptUrlAttribute(): ?string
    {
        return app(\App\Services\MediaStorageService::class)->signedReceiptUrl(
            $this->payment_id ? (int) $this->payment_id : null,
            $this->payment_screenshot
        );
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by', 'user_id');
    }
}
