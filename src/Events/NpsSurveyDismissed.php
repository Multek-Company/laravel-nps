<?php

namespace Multek\Nps\Events;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Multek\Nps\Models\NpsSurvey;

class NpsSurveyDismissed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public NpsSurvey $survey,
        public Authenticatable $user,
        public int $attempt,
    ) {}
}
