<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $table = 'reports';

    protected $fillable = [
        'transactionId', 'status', 'order_id', 'vpa', 'paymentApp',
        'amount', 'user_token', 'UTR', 'description', 'mobile',
        'user_name', 'merchantTransactionId', 'transactionNote', 'user_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isSuccess(): bool
    {
        return in_array($this->status, ['SUCCESS', 'success', '3', 'Success']);
    }
}
