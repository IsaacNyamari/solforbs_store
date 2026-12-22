<?php

return [

    /*
    | Admin > Deployments can only start a deployment when this is true. It runs
    | commands on the server, so switch it on only on the server you deploy to.
    */

    'enabled' => (bool) env('DEPLOY_ENABLED', false),

    'branch' => env('DEPLOY_BRANCH', 'main'),

    // Cron has a short PATH: give full paths if a program is not found.
    'bash' => env('DEPLOY_BASH', 'bash'),
    'composer' => env('DEPLOY_COMPOSER', 'composer'),
    'npm' => env('DEPLOY_NPM', 'npm'),

];
