<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Audit Events
    |--------------------------------------------------------------------------
    |
    | The Eloquent model events that should be recorded.
    |
    */

    'events' => [
        'created',
        'updated',
        'deleted',
        'restored',
    ],

    /*
    |--------------------------------------------------------------------------
    | Causer
    |--------------------------------------------------------------------------
    |
    | The authenticated user responsible for the audit.
    |
    | Set the guard name when your application uses a specific
    | authentication guard such as "admin" or "member".
    |
    | When null, Laravel's default authentication guard is used.
    |
    */

    'causer' => [
        'guard' => null,
    ],
];