<?php
return [
    'base_url'  => $_ENV['API_BASE_URL']  ?? 'https://foncier.gov.ne',
    'timeout'   => (int)($_ENV['API_TIMEOUT'] ?? 30),
    'version'   => 'v1',
    'v3_prefix' => '/api/v3',
];
