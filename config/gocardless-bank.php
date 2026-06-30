<?php

return [
    'secret_id' => env('GOCARDLESS_SECRET_ID'),
    'secret_key' => env('GOCARDLESS_SECRET_KEY'),
    'redirect_uri' => env('GOCARDLESS_REDIRECT_URI'),
    'endpoint' => env('GOCARDLESS_ENDPOINT', 'https://bankaccountdata.gocardless.com'),
];
