<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailAnalysis extends Model
{
    protected $fillable = [
        'user_id',
        'sender',
        'sender_name',
        'subject',
        'risk_score',
        'risk_level',
        'summary',
        'analyzed_at',
    ];

    protected $casts = [
        'risk_score' => 'integer',
        'analyzed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function signals(): HasMany
    {
        return $this->hasMany(AnalysisSignal::class);
    }
}
