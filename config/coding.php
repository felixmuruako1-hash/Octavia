<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Code Execution Driver
    |--------------------------------------------------------------------------
    |
    | Never "sync" or anything that runs inside PHP-FPM (prompt.md §14).
    | - null:   executes nothing; every submission reports "unavailable".
    |            Safe default for any environment without a real sandbox.
    | - docker: runs submissions in locked-down, single-use containers from
    |            a queue worker. Requires the `docker` CLI on that worker.
    |
    */

    'driver' => env('CODE_EXECUTION_DRIVER', 'null'),

];
