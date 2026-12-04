<?php
declare(strict_types=1);

return [
    'host'     => getenv('DB_HOST') ?: 'db',
    'port'     => (int) (getenv('DB_PORT') ?: 3306),
    'database' => getenv('DB_NAME') ?: 'dec12_stage_v2',
    'username' => getenv('DB_USER') ?: 'dec12_v2_user',
    'password' => getenv('DB_PASS') ?: 'dec12_v2_local_pass',
    'charset'  => 'utf8mb4',
];
