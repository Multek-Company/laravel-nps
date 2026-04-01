<?php

namespace Multek\Nps\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Multek\Nps\Database\Factories\NpsSurveyFactory;
use Multek\Nps\Support\NpsCalculator;

class NpsSurvey extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): NpsSurveyFactory
    {
        return NpsSurveyFactory::new();
    }

    public function responses(): HasMany
    {
        return $this->hasMany(NpsResponse::class);
    }

    public function dismissals(): HasMany
    {
        return $this->hasMany(NpsDismissal::class);
    }

    public function scopeActive($query)
    {
        return $query
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function getNpsScoreAttribute(): float
    {
        return NpsCalculator::calculate($this->responses);
    }

    public function getTotalResponsesAttribute(): int
    {
        return $this->responses()->count();
    }

    public function getPromotersCountAttribute(): int
    {
        return $this->responses()->promoters()->count();
    }

    public function getPassivesCountAttribute(): int
    {
        return $this->responses()->passives()->count();
    }

    public function getDetractorsCountAttribute(): int
    {
        return $this->responses()->detractors()->count();
    }

    public function responseRate(int $totalUsers): float
    {
        if ($totalUsers === 0) {
            return 0.0;
        }

        return round(($this->total_responses / $totalUsers) * 100, 2);
    }

    public function hasResponseFrom(Model $user): bool
    {
        return $this->responses()->where('user_id', $user->getKey())->exists();
    }
}
