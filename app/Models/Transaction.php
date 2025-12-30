<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    const FAWRY = 'fawry';
    const STRIPE = 'stripe';
    const PAYPAL = 'paypal';

    public static $types = [
        self::FAWRY,
        self::STRIPE,
        self::PAYPAL,
    ];

    protected $fillable = [
        'user_id',
        'course_id',
        'transaction_id',
        'amount',
        'tax',
        'discount',
        'total_amount',
        'payment_gateway',
        'gateway_reference',
        'status',
        'metadata',
        'credit'
    ];

    protected $casts = [
        'metadata' => 'array',
        'amount' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
