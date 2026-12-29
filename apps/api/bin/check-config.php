<?php

declare(strict_types=1);

use NordicMarket\Shared\Config\AppConfig;
use NordicMarket\Shared\Config\ConfigException;
use NordicMarket\Shared\Config\EnvFile;

require dirname(__DIR__) . '/vendor/autoload.php';

try {
    $config = AppConfig::fromArray(EnvFile::read(dirname(__DIR__) . '/.env'));
} catch (ConfigException $exception) {
    echo 'Config error: ', $exception->getMessage(), PHP_EOL;
    exit(1);
}

echo 'Config OK', PHP_EOL;
echo 'Environment: ', $config->environment->value, PHP_EOL;
echo 'Debug:       ', $config->debug ? 'on' : 'off', PHP_EOL;
echo 'URL:         ', $config->url, PHP_EOL;
echo 'Database:    ', $config->database->name, ' on ', $config->database->host, ':', $config->database->port, PHP_EOL;
echo 'User:        ', $config->database->user, PHP_EOL;
echo 'Password:    ', $config->database->password === '' ? '(empty)' : '(set)', PHP_EOL;