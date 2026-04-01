<?php

namespace Multek\Nps\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Multek\Nps\Models\NpsSurvey;

class NpsSurveyCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public NpsSurvey $survey,
    ) {}
}
