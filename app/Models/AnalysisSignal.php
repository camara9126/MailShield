<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalysisSignal extends Model
{
    protected $fillable = [
        'email_analysis_id',
        'category',
        'points',
        'message',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    public function emailAnalysis(): BelongsTo
    {
        return $this->belongsTo(EmailAnalysis::class);
    }
}
