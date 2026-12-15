<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan',
        'price',
        'status',
        'starts_at',
        'ends_at',
        'payment_url',
        'payment_sent_at',
        'payment_confirmed_at',
        'admin_note',
        'payment_method',
        'payment_reference',
    ];

    protected $casts = [
        'price' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'payment_sent_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
