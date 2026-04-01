<?php

namespace Multek\Nps\Facades;

use Illuminate\Support\Facades\Facade;
use Multek\Nps\NpsManager;

/**
 * @method static \Multek\Nps\Models\NpsSurvey|null currentSurvey()
 * @method static array|null forUser(\Illuminate\Contracts\Auth\Authenticatable|null $user = null)
 * @method static \Multek\Nps\Models\NpsResponse respond(int $surveyId, int $score, ?string $comment = null, ?array $metadata = null)
 * @method static float|null score(\Multek\Nps\Models\NpsSurvey|null $survey = null)
 * @method static array stats(\Multek\Nps\Models\NpsSurvey|null $survey = null)
 *
 * @see NpsManager
 */
class Nps extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NpsManager::class;
    }
}
