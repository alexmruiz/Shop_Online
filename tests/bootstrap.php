<?php

$configCache = dirname(__DIR__).'/bootstrap/cache/config.php';

if (is_file($configCache)) {
    throw new RuntimeException(
        'Tests aborted: clear the application config cache before running PHPUnit (php artisan config:clear).'
    );
}

require dirname(__DIR__).'/vendor/autoload.php';
