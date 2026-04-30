<?php
return [
    'host'     => $_ENV['DB_HOST']     ?? 'localhost',
    'port'     => (int)($_ENV['DB_PORT'] ?? 5432),
    'database' => $_ENV['DB_DATABASE'] ?? 'foncier_prod',
    'username' => $_ENV['DB_USERNAME'] ?? 'foncier',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset'  => 'utf8',
    'options'  => [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
