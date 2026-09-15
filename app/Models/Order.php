<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_id', 'user_token', 'user_id', 'status', 'amount', 'utr',
        'plan_id', 'customer_name', 'customer_mobile', 'redirect_url',
        'remark1', 'remark2', 'gateway_txn', 'method', 'HDFC_TXNID',
        'upiLink', 'description', 'byteTransactionId', 'paytm_txn_ref',
        'user_mode', 'create_date',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'create_date' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ───────────────────────────────────────────────

    public function scopeSuccess($query)
    {
        return $query->where('status', 'SUCCESS');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    public function scopeFailure($query)
    {
        return $query->where('status', 'FAILURE');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('create_date', today());
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─── Helpers ──────────────────────────────────────────────

    public static function generateOrderId(): string
    {
        return 'ORD' . strtoupper(bin2hex(random_bytes(5))) . time();
    }

    public function isSuccess(): bool
    {
        return $this->status === 'SUCCESS';
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }
}
