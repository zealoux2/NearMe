<?php

return [

    'provider' => 'nominatim',

    'nominatim' => [
        'url' => 'https://nominatim.openstreetmap.org',
        'user_agent' => config('app.name'),
    ],

    'refresh_after' => env('LOCATION_REFRESH_MINUTES', 15),

];