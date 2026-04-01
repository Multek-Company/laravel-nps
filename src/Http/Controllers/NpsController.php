<?php

namespace Multek\Nps\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Multek\Nps\Events\NpsResponseSubmitted;
use Multek\Nps\Events\NpsSurveyDismissed;
use Multek\Nps\Http\Requests\StoreNpsResponseRequest;
use Multek\Nps\Http\Resources\NpsResponseResource;
use Multek\Nps\Http\Resources\NpsSurveyResource;
use Multek\Nps\Models\NpsSurvey;

class NpsController extends Controller
{
    public function current(Request $request): JsonResponse
    {
        $user = $request->user();
        $survey = NpsSurvey::active()->first();

        if (! $survey || ! method_exists($user, 'canAnswerNps') || ! $user->canAnswerNps($survey)) {
            return response()->json(['data' => null]);
        }

        return response()->json(['data' => new NpsSurveyResource($survey)]);
    }

    public function respond(StoreNpsResponseRequest $request, NpsSurvey $survey): JsonResponse
    {
        $user = $request->user();

        if (! method_exists($user, 'canAnswerNps') || ! $user->canAnswerNps($survey)) {
            return response()->json(['message' => 'You are not eligible to answer this survey.'], 403);
        }

        $response = $user->answerNps(
            $survey,
            $request->validated('score'),
            $request->validated('comment'),
            $request->validated('metadata'),
        );

        $response->load(['survey', 'user']);

        event(new NpsResponseSubmitted($response, $survey, $user));

        return response()->json(['data' => new NpsResponseResource($response)], 201);
    }

    public function dismiss(Request $request, NpsSurvey $survey): JsonResponse
    {
        $user = $request->user();

        if (! method_exists($user, 'dismissNps')) {
            return response()->json(['message' => 'User model does not support NPS dismissals.'], 422);
        }

        $user->dismissNps($survey);

        $attempt = $user->npsDismissals()
            ->where('nps_survey_id', $survey->getKey())
            ->max('attempt');

        event(new NpsSurveyDismissed($survey, $user, $attempt));

        return response()->json(['message' => 'Dismissed.']);
    }
}
