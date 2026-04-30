<?php
return [
    'name'        => $_ENV['APP_NAME']    ?? 'FONCIER+',
    'version'     => '1.0.0',
    'env'         => $_ENV['APP_ENV']     ?? 'production',
    'debug'       => ($_ENV['APP_DEBUG']  ?? 'false') === 'true',
    'url'         => $_ENV['APP_URL']     ?? 'https://foncier.gov.ne',
    'timezone'    => 'Africa/Niamey',
    'locale'      => 'fr',
];
