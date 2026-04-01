<?php

namespace Multek\Nps\Events;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

class NpsResponseSubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public NpsResponse $response,
        public NpsSurvey $survey,
        public Authenticatable $user,
    ) {}
}
