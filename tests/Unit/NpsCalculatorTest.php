<?php

use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;
use Multek\Nps\Support\NpsCalculator;

it('calculates NPS score with all promoters', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(10)->for($survey, 'survey')->create(['score' => 10]);

    $score = NpsCalculator::calculate($survey->responses);

    expect($score)->toBe(100.0);
});

it('calculates NPS score with all detractors', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(10)->for($survey, 'survey')->create(['score' => 3]);

    $score = NpsCalculator::calculate($survey->responses);

    expect($score)->toBe(-100.0);
});

it('calculates NPS score with all passives', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->count(10)->for($survey, 'survey')->create(['score' => 8]);

    $score = NpsCalculator::calculate($survey->responses);

    expect($score)->toBe(0.0);
});

it('calculates NPS score with mixed responses', function () {
    $survey = NpsSurvey::factory()->create();

    // 5 promoters, 3 passives, 2 detractors = (5/10 - 2/10) * 100 = 30
    NpsResponse::factory()->count(5)->for($survey, 'survey')->create(['score' => 10]);
    NpsResponse::factory()->count(3)->for($survey, 'survey')->create(['score' => 8]);
    NpsResponse::factory()->count(2)->for($survey, 'survey')->create(['score' => 3]);

    $score = NpsCalculator::calculate($survey->responses);

    expect($score)->toBe(30.0);
});

it('returns zero for empty responses', function () {
    $score = NpsCalculator::calculate(collect());

    expect($score)->toBe(0.0);
});

it('categorizes scores correctly', function () {
    expect(NpsCalculator::categorize(10))->toBe('promoter');
    expect(NpsCalculator::categorize(9))->toBe('promoter');
    expect(NpsCalculator::categorize(8))->toBe('passive');
    expect(NpsCalculator::categorize(7))->toBe('passive');
    expect(NpsCalculator::categorize(6))->toBe('detractor');
    expect(NpsCalculator::categorize(0))->toBe('detractor');
});
