<?php

namespace Multek\Nps\Support;

use Illuminate\Support\Collection;

class NpsCalculator
{
    public static function calculate(Collection $responses): float
    {
        $total = $responses->count();

        if ($total === 0) {
            return 0.0;
        }

        $promoters = $responses->filter(fn ($r) => $r->score >= 9)->count();
        $detractors = $responses->filter(fn ($r) => $r->score <= 6)->count();

        return round(($promoters / $total - $detractors / $total) * 100, 2);
    }

    public static function categorize(int $score): string
    {
        return match (true) {
            $score >= 9 => 'promoter',
            $score >= 7 => 'passive',
            default => 'detractor',
        };
    }
}
