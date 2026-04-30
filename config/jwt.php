<?php
return [
    'secret'      => $_ENV['JWT_SECRET']    ?? '',
    'algorithm'   => $_ENV['JWT_ALGORITHM'] ?? 'HS256',
    'expire_hours'=> (int)($_ENV['JWT_EXPIRE_HOURS'] ?? 2),
];
