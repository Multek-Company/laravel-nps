<?php

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Multek\Nps\Events\NpsResponseSubmitted;
use Multek\Nps\Events\NpsSurveyDismissed;
use Multek\Nps\Http\Controllers\NpsController;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

beforeEach(function () {
    Route::middleware('web')
        ->prefix('api/nps')
        ->group(function () {
            Route::get('/current', [NpsController::class, 'current'])->name('nps.current');
            Route::post('/{survey}/respond', [NpsController::class, 'respond'])->name('nps.respond');
            Route::post('/{survey}/dismiss', [NpsController::class, 'dismiss'])->name('nps.dismiss');
        });
});

it('returns current survey for eligible user', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $response = $this->actingAs($user)->getJson('api/nps/current');

    $response->assertOk();
    $response->assertJsonPath('data.id', $survey->id);
});

it('returns null when no active survey', function () {
    $user = $this->createUser();

    $response = $this->actingAs($user)->getJson('api/nps/current');

    $response->assertOk();
    $response->assertJsonPath('data', null);
});

it('returns null when user already answered', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $user->answerNps($survey, 8);

    $response = $this->actingAs($user)->getJson('api/nps/current');

    $response->assertOk();
    $response->assertJsonPath('data', null);
});

it('submits a response successfully', function () {
    Event::fake([NpsResponseSubmitted::class]);

    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $response = $this->actingAs($user)->postJson(
        "api/nps/{$survey->id}/respond",
        ['score' => 9, 'comment' => 'Great service!']
    );

    $response->assertCreated();
    $response->assertJsonPath('data.score', 9);
    $response->assertJsonPath('data.category', 'promoter');

    expect(NpsResponse::count())->toBe(1);
    Event::assertDispatched(NpsResponseSubmitted::class);
});

it('validates score is required and within range', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $this->actingAs($user)
        ->postJson("api/nps/{$survey->id}/respond", [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('score');

    $this->actingAs($user)
        ->postJson("api/nps/{$survey->id}/respond", ['score' => 11])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('score');

    $this->actingAs($user)
        ->postJson("api/nps/{$survey->id}/respond", ['score' => -1])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('score');
});

it('prevents duplicate responses', function () {
    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $user->answerNps($survey, 8);

    $response = $this->actingAs($user)->postJson(
        "api/nps/{$survey->id}/respond",
        ['score' => 9]
    );

    $response->assertForbidden();
});

it('records a dismissal', function () {
    Event::fake([NpsSurveyDismissed::class]);

    $user = $this->createUser();
    $survey = NpsSurvey::factory()->create();

    $response = $this->actingAs($user)->postJson(
        "api/nps/{$survey->id}/dismiss"
    );

    $response->assertOk();

    expect($user->npsDismissals()->count())->toBe(1);
    Event::assertDispatched(NpsSurveyDismissed::class);
});
