<?php

return [
    'jwk_url' => env('IAM_JWK_URL', 'https://login.razavi.ir/api/v1/keys'),
    'authorize_url' => env('IAM_AUTHORIZE_URL', 'https://login.razavi.ir/openidauthorize'),
    'token_url' => env('IAM_TOKEN_URL', 'https://login.razavi.ir/api/v1/oauth/token'),
    'issuer' => env('IAM_ISSUER', 'https://login.razavi.ir'),
    'client_id' => env('IAM_CLIENT_ID', ''),
    'clinet_secret' => env('IAM_CLIENT_SECRET', ''),
    'redirect_uri' => env('IAM_REDIRECT_URI'), // برای redirect_uri
    'requested_claims' => [],//['national_code','username', 'firstname', 'lastname'], // درخواست برای claims
    'leeway' => (int)env('IAM_LEEWAY', 60),
];
