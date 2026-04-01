<?php

namespace Multek\Nps\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Multek\Nps\Models\NpsDismissal;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

trait HasNpsResponses
{
    public function npsResponses(): HasMany
    {
        return $this->hasMany(NpsResponse::class, 'user_id');
    }

    public function npsDismissals(): HasMany
    {
        return $this->hasMany(NpsDismissal::class, 'user_id');
    }

    public function canAnswerNps(?NpsSurvey $survey = null): bool
    {
        $survey ??= NpsSurvey::active()->first();

        if (! $survey) {
            return false;
        }

        // Already answered this survey
        if ($survey->hasResponseFrom($this)) {
            return false;
        }

        // Within cooldown from any previous response
        $cooldownDays = config('nps.cooldown_days', 90);
        $lastResponse = $this->lastNpsResponseAt();

        if ($lastResponse && $lastResponse->diffInDays(now()) < $cooldownDays) {
            return false;
        }

        // Check dismissal limits
        $dismissals = $this->npsDismissals()
            ->where('nps_survey_id', $survey->getKey())
            ->orderBy('attempt')
            ->get();

        $maxAttempts = config('nps.max_attempts', 3);
        $attemptIntervals = config('nps.attempt_intervals', [3, 7]);

        // Exhausted all attempts (dismissed max_attempts times)
        if ($dismissals->count() >= $maxAttempts) {
            return false;
        }

        // Check backoff interval since last dismissal
        if ($dismissals->isNotEmpty()) {
            $lastDismissal = $dismissals->last();
            $attemptIndex = $lastDismissal->attempt - 1; // 0-based index for intervals array

            if (isset($attemptIntervals[$attemptIndex])) {
                $waitDays = $attemptIntervals[$attemptIndex];

                if ($lastDismissal->dismissed_at->diffInDays(now()) < $waitDays) {
                    return false;
                }
            }
        }

        // Custom eligibility check
        $eligibilityCheck = config('nps.eligibility_check');

        if ($eligibilityCheck !== null) {
            return (bool) call_user_func($eligibilityCheck, $this);
        }

        return true;
    }

    public function dismissNps(NpsSurvey $survey): void
    {
        $currentAttempt = $this->npsDismissals()
            ->where('nps_survey_id', $survey->getKey())
            ->max('attempt') ?? 0;

        $this->npsDismissals()->create([
            'nps_survey_id' => $survey->getKey(),
            'dismissed_at' => now(),
            'attempt' => $currentAttempt + 1,
        ]);
    }

    public function answerNps(NpsSurvey $survey, int $score, ?string $comment = null, ?array $metadata = null): NpsResponse
    {
        return $this->npsResponses()->create([
            'nps_survey_id' => $survey->getKey(),
            'score' => $score,
            'comment' => $comment,
            'metadata' => $metadata,
        ]);
    }

    public function lastNpsResponse(): ?NpsResponse
    {
        return $this->npsResponses()->latest('id')->first();
    }

    public function lastNpsResponseAt(): ?Carbon
    {
        return $this->npsResponses()->latest('id')->value('created_at');
    }
}
