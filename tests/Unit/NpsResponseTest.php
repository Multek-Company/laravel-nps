<?php

use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

it('returns correct category for promoter scores', function () {
    $response = NpsResponse::factory()->for(NpsSurvey::factory(), 'survey')->create(['score' => 9]);

    expect($response->category)->toBe('promoter');
    expect($response->is_promoter)->toBeTrue();
    expect($response->is_passive)->toBeFalse();
    expect($response->is_detractor)->toBeFalse();
});

it('returns correct category for passive scores', function () {
    $response = NpsResponse::factory()->for(NpsSurvey::factory(), 'survey')->create(['score' => 7]);

    expect($response->category)->toBe('passive');
    expect($response->is_passive)->toBeTrue();
    expect($response->is_promoter)->toBeFalse();
    expect($response->is_detractor)->toBeFalse();
});

it('returns correct category for detractor scores', function () {
    $response = NpsResponse::factory()->for(NpsSurvey::factory(), 'survey')->create(['score' => 4]);

    expect($response->category)->toBe('detractor');
    expect($response->is_detractor)->toBeTrue();
    expect($response->is_promoter)->toBeFalse();
    expect($response->is_passive)->toBeFalse();
});

it('scopes promoters correctly', function () {
    $survey = NpsSurvey::factory()->create();

    NpsResponse::factory()->for($survey, 'survey')->create(['score' => 10]);
    NpsResponse::factory()->for($survey, 'survey')->create(['score' => 9]);
    NpsResponse::factory()->for($survey, 'survey')->create(['score' => 7]);
    NpsResponse::factory()->for($survey, 'survey')->create(['score' => 3]);

    expect(NpsResponse::promoters()->count())->toBe(2);
    expect(NpsResponse::passives()->count())->toBe(1);
    expect(NpsResponse::detractors()->count())->toBe(1);
});

it('belongs to a survey', function () {
    $survey = NpsSurvey::factory()->create();
    $response = NpsResponse::factory()->for($survey, 'survey')->create();

    expect($response->survey->id)->toBe($survey->id);
});
