<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cooldown Period
    |--------------------------------------------------------------------------
    |
    | Number of days before a user can answer another NPS survey after
    | submitting a response to any survey.
    |
    */
    'cooldown_days' => 90,

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    |
    | Enable or disable the package-provided API routes. When disabled, you
    | can still use the Facade / Manager directly (e.g. via Inertia sharing).
    |
    */
    'routes_enabled' => false,

    'route_prefix' => 'api/nps',

    'route_middleware' => ['api', 'auth:sanctum'],

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    */
    'user_model' => env('NPS_USER_MODEL', 'App\\Models\\User'),

    /*
    |--------------------------------------------------------------------------
    | Custom Eligibility Check
    |--------------------------------------------------------------------------
    |
    | An optional closure that receives the User and returns a boolean.
    | This runs AFTER the cooldown and dismissal checks pass.
    |
    | Example:
    |   'eligibility_check' => function ($user) {
    |       return $user->created_at->diffInDays(now()) > 30;
    |   },
    |
    */
    'eligibility_check' => null,

    /*
    |--------------------------------------------------------------------------
    | Dismissal Strategy
    |--------------------------------------------------------------------------
    |
    | Controls how the package behaves when a user dismisses the NPS prompt.
    |
    | max_attempts: how many times to show the survey after dismissals.
    |   After this many dismissals, stop showing for this survey.
    |
    | attempt_intervals: days to wait between each attempt after a dismissal.
    |   Array length should be max_attempts - 1 (gaps between attempts).
    |   e.g. [3, 7] means: show again after 3 days, then 7 days, then stop.
    |
    */
    'max_attempts' => 3,

    'attempt_intervals' => [3, 7],

];
