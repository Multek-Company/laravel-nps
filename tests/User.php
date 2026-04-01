<?php

namespace Multek\Nps\Tests;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Multek\Nps\Traits\HasNpsResponses;

class User extends Authenticatable
{
    use HasNpsResponses;

    protected $guarded = [];
}
