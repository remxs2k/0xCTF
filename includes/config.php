
<?php

$envFile = dirname(__DIR__) . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException('.env file not found.');
}

$env = parse_ini_file($envFile, false, INI_SCANNER_RAW);

if ($env === false) {
    throw new RuntimeException('Could not read .env file.');
}

$required = [
    'DB_HOST',
    'DB_PORT',
    'DB_NAME',
    'DB_USER',
    'DB_PASSWORD'
];

foreach ($required as $key) {
    if (!isset($env[$key])) {
        throw new RuntimeException("Missing configuration: {$key}");
    }
}

define('DB_HOST', $env['DB_HOST']);
define('DB_PORT', $env['DB_PORT']);
define('DB_NAME', $env['DB_NAME']);
define('DB_USER', $env['DB_USER']);
define('DB_PASSWORD', $env['DB_PASSWORD']);
