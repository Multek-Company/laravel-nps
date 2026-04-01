<?php

namespace Multek\Nps;

use Illuminate\Contracts\Auth\Authenticatable;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;
use Multek\Nps\Support\NpsCalculator;

class NpsManager
{
    public function currentSurvey(): ?NpsSurvey
    {
        return NpsSurvey::active()->first();
    }

    public function forUser(?Authenticatable $user = null): ?array
    {
        $user ??= auth()->user();

        if (! $user) {
            return null;
        }

        $survey = $this->currentSurvey();

        if (! $survey) {
            return null;
        }

        if (! method_exists($user, 'canAnswerNps') || ! $user->canAnswerNps($survey)) {
            return null;
        }

        return [
            'survey_id' => $survey->getKey(),
            'name' => $survey->name,
            'description' => $survey->description,
        ];
    }

    public function respond(int $surveyId, int $score, ?string $comment = null, ?array $metadata = null): NpsResponse
    {
        $user = auth()->user();
        $survey = NpsSurvey::findOrFail($surveyId);

        $response = $user->answerNps($survey, $score, $comment, $metadata);

        $response->load(['survey', 'user']);

        event(new Events\NpsResponseSubmitted($response, $survey, $user));

        return $response;
    }

    public function score(?NpsSurvey $survey = null): ?float
    {
        $query = NpsResponse::query();

        if ($survey) {
            $query->where('nps_survey_id', $survey->getKey());
        }

        $responses = $query->get();

        if ($responses->isEmpty()) {
            return null;
        }

        return NpsCalculator::calculate($responses);
    }

    public function stats(?NpsSurvey $survey = null): array
    {
        $query = NpsResponse::query();

        if ($survey) {
            $query->where('nps_survey_id', $survey->getKey());
        }

        $responses = $query->get();

        return [
            'score' => $responses->isNotEmpty() ? NpsCalculator::calculate($responses) : null,
            'total' => $responses->count(),
            'promoters' => $responses->filter(fn ($r) => $r->score >= 9)->count(),
            'passives' => $responses->filter(fn ($r) => $r->score >= 7 && $r->score <= 8)->count(),
            'detractors' => $responses->filter(fn ($r) => $r->score <= 6)->count(),
        ];
    }
}
