<?php

use Multek\Nps\Models\NpsDismissal;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

it('can answer nps when eligible', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    expect($user->canAnswerNps($survey))->toBeTrue();
});

it('cannot answer nps when already answered this survey', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $user->answerNps($survey, 8);

    expect($user->canAnswerNps($survey))->toBeFalse();
});

it('cannot answer nps within cooldown period', function () {
    $user = $this->createUser();
    $oldSurvey = NpsSurvey::factory()->create();
    $newSurvey = NpsSurvey::factory()->create();

    $user->answerNps($oldSurvey, 9);

    config(['nps.cooldown_days' => 90]);

    expect($user->canAnswerNps($newSurvey))->toBeFalse();
});

it('can answer nps after cooldown expires', function () {
    $user = $this->createUser();
    $oldSurvey = NpsSurvey::factory()->create();
    $newSurvey = NpsSurvey::factory()->create();

    config(['nps.cooldown_days' => 90]);

    // Create a response 91 days ago
    $response = $user->answerNps($oldSurvey, 9);
    $response->update(['created_at' => now()->subDays(91)]);

    expect($user->canAnswerNps($newSurvey))->toBeTrue();
});

it('cannot answer when no active survey exists', function () {
    $user = $this->createUser();

    expect($user->canAnswerNps())->toBeFalse();
});

it('finds current active survey automatically', function () {
    $user = $this->createUser();
    NpsSurvey::factory()->create();

    expect($user->canAnswerNps())->toBeTrue();
});

it('respects custom eligibility check', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    config(['nps.eligibility_check' => fn ($u) => false]);

    expect($user->canAnswerNps($survey))->toBeFalse();

    config(['nps.eligibility_check' => fn ($u) => true]);

    expect($user->canAnswerNps($survey))->toBeTrue();
});

it('records dismissals with incrementing attempt', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $user->dismissNps($survey);
    $user->dismissNps($survey);

    $dismissals = $user->npsDismissals()->where('nps_survey_id', $survey->id)->get();

    expect($dismissals)->toHaveCount(2);
    expect($dismissals[0]->attempt)->toBe(1);
    expect($dismissals[1]->attempt)->toBe(2);
});

it('cannot answer after max dismissal attempts', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    config(['nps.max_attempts' => 3, 'nps.attempt_intervals' => [3, 7]]);

    // Dismiss 3 times (max_attempts) with old dates so intervals pass
    for ($i = 1; $i <= 3; $i++) {
        NpsDismissal::create([
            'nps_survey_id' => $survey->id,
            'user_id' => $user->id,
            'dismissed_at' => now()->subDays(30),
            'attempt' => $i,
        ]);
    }

    expect($user->canAnswerNps($survey))->toBeFalse();
});

it('respects backoff interval after dismissal', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    config(['nps.max_attempts' => 3, 'nps.attempt_intervals' => [3, 7]]);

    // First dismissal just now — should wait 3 days
    NpsDismissal::create([
        'nps_survey_id' => $survey->id,
        'user_id' => $user->id,
        'dismissed_at' => now(),
        'attempt' => 1,
    ]);

    expect($user->canAnswerNps($survey))->toBeFalse();

    // Move dismissal to 4 days ago — should be able to answer now
    NpsDismissal::where('user_id', $user->id)->update(['dismissed_at' => now()->subDays(4)]);

    expect($user->canAnswerNps($survey))->toBeTrue();
});

it('creates nps response via answerNps', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $response = $user->answerNps($survey, 9, 'Great!', ['source' => 'web']);

    expect($response)->toBeInstanceOf(NpsResponse::class);
    expect($response->score)->toBe(9);
    expect($response->comment)->toBe('Great!');
    expect($response->metadata)->toBe(['source' => 'web']);
    expect($response->nps_survey_id)->toBe($survey->id);
    expect($response->user_id)->toBe($user->id);
});

it('returns last nps response', function () {
    $user = $this->createUser();
    $survey1 = NpsSurvey::factory()->create();
    $survey2 = NpsSurvey::factory()->create();

    $user->answerNps($survey1, 5);
    $latest = $user->answerNps($survey2, 10);

    expect($user->lastNpsResponse()->id)->toBe($latest->id);
});

it('returns last nps response date', function () {
    $user = $this->createUser();

    expect($user->lastNpsResponseAt())->toBeNull();

    $survey = NpsSurvey::factory()->create();
    $user->answerNps($survey, 8);

    expect($user->lastNpsResponseAt())->not->toBeNull();
});
