<?php

namespace Multek\Nps\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Multek\Nps\Database\Factories\NpsResponseFactory;
use Multek\Nps\Support\NpsCalculator;

class NpsResponse extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'metadata' => 'array',
        ];
    }

    protected static function newFactory(): NpsResponseFactory
    {
        return NpsResponseFactory::new();
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(NpsSurvey::class, 'nps_survey_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('nps.user_model'));
    }

    public function scopePromoters($query)
    {
        return $query->where('score', '>=', 9);
    }

    public function scopePassives($query)
    {
        return $query->whereBetween('score', [7, 8]);
    }

    public function scopeDetractors($query)
    {
        return $query->where('score', '<=', 6);
    }

    public function getCategoryAttribute(): string
    {
        return NpsCalculator::categorize($this->score);
    }

    public function getIsPromoterAttribute(): bool
    {
        return $this->category === 'promoter';
    }

    public function getIsPassiveAttribute(): bool
    {
        return $this->category === 'passive';
    }

    public function getIsDetractorAttribute(): bool
    {
        return $this->category === 'detractor';
    }
}
