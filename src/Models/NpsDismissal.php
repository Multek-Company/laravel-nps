<?php

namespace Multek\Nps\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NpsDismissal extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'dismissed_at' => 'datetime',
            'created_at' => 'datetime',
            'attempt' => 'integer',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (NpsDismissal $dismissal) {
            $dismissal->created_at ??= now();
        });
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(NpsSurvey::class, 'nps_survey_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('nps.user_model'));
    }
}
