<?php

use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

it('scopes active surveys correctly', function () {
    NpsSurvey::factory()->create(['is_active' => true]);
    NpsSurvey::factory()->create(['is_active' => false]);

    expect(NpsSurvey::active()->count())->toBe(1);
});

it('excludes surveys that have not started yet', function () {
    NpsSurvey::factory()->create([
        'is_active' => true,
        'starts_at' => now()->addDays(5),
    ]);

    expect(NpsSurvey::active()->count())->toBe(0);
});

it('excludes surveys that have ended', function () {
    NpsSurvey::factory()->create([
        'is_active' => true,
        'starts_at' => now()->subDays(10),
        'ends_at' => now()->subDay(),
    ]);

    expect(NpsSurvey::active()->count())->toBe(0);
});

it('includes surveys with no date constraints', function () {
    NpsSurvey::factory()->create([
        'is_active' => true,
        'starts_at' => null,
        'ends_at' => null,
    ]);

    expect(NpsSurvey::active()->count())->toBe(1);
});

it('detects if user has responded', function () {
    $survey = NpsSurvey::factory()->create();
    $user = $this->createUser();

    expect($survey->hasResponseFrom($user))->toBeFalse();

    NpsResponse::factory()->for($survey, 'survey')->create(['user_id' => $user->id]);

    expect($survey->hasResponseFrom($user))->toBeTrue();
});

it('computes NPS score accessor', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(5)->for($survey, 'survey')->create(['score' => 10]);
    NpsResponse::factory()->count(5)->for($survey, 'survey')->create(['score' => 3]);

    // (5/10 - 5/10) * 100 = 0
    expect($survey->nps_score)->toBe(0.0);
});

it('counts promoters passives and detractors', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(3)->for($survey, 'survey')->create(['score' => 10]);
    NpsResponse::factory()->count(2)->for($survey, 'survey')->create(['score' => 7]);
    NpsResponse::factory()->count(1)->for($survey, 'survey')->create(['score' => 2]);

    expect($survey->promoters_count)->toBe(3);
    expect($survey->passives_count)->toBe(2);
    expect($survey->detractors_count)->toBe(1);
});

it('calculates response rate', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(25)->for($survey, 'survey')->create();

    expect($survey->responseRate(100))->toBe(25.0);
    expect($survey->responseRate(0))->toBe(0.0);
});
