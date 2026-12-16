<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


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
        'merchant_reference',
    ];

    protected $casts = [
        'price' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'payment_sent_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
        'payment_reference',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
