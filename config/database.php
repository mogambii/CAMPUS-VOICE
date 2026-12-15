<?php
return [
    'host' => getenv('DB_HOST') ?: '',
    'port' => (int)(getenv('DB_PORT') ?: 5432),
    'username' => getenv('DB_USER') ?: '',
    'password' => getenv('DB_PASS') ?: '',

    'database' => getenv('DB_NAME') ?: ''
];
