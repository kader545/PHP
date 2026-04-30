<?php
return [
    'host'      => $_ENV['SMTP_HOST']     ?? '',
    'port'      => (int)($_ENV['SMTP_PORT'] ?? 587),
    'username'  => $_ENV['SMTP_USERNAME'] ?? '',
    'password'  => $_ENV['SMTP_PASSWORD'] ?? '',
    'from'      => $_ENV['SMTP_FROM']     ?? 'noreply@foncier.gov.ne',
    'from_name' => $_ENV['SMTP_FROM_NAME']?? 'FONCIER+ Niger',
    'encryption'=> 'tls',
];
