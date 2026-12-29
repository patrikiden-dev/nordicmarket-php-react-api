<?php

declare(strict_types=1);

/*
 * Calculates SEK prices from the EUR prices.
 *
 *   php apps/api/bin/update-sek-prices.php                preview with today's rate
 *   php apps/api/bin/update-sek-prices.php --run          save with today's rate
 *   php apps/api/bin/update-sek-prices.php --rate=11.20   use your own rate
 */

use NordicMarket\Features\Pricing\ExchangeRateException;
use NordicMarket\Features\Pricing\FrankfurterExchangeRateProvider;
use NordicMarket\Features\Pricing\PdoPriceRepository;
use NordicMarket\Features\Pricing\SekPriceCalculator;
use NordicMarket\Shared\Config\AppConfig;
use NordicMarket\Shared\Config\ConfigException;
use NordicMarket\Shared\Config\EnvFile;
use NordicMarket\Shared\Database\ConnectionFactory;
use NordicMarket\Shared\Database\DatabaseException;

require dirname(__DIR__) . '/vendor/autoload.php';

$options = getopt('', ['run', 'rate:']);

try {
    $rate = isset($options['rate'])
        ? (float) str_replace(',', '.', (string) $options['rate'])
        : new FrankfurterExchangeRateProvider()->eurToSek();

    $calculator = new SekPriceCalculator($rate);
    $config = AppConfig::fromArray(EnvFile::read(dirname(__DIR__) . '/.env'));
    $repository = new PdoPriceRepository(new ConnectionFactory($config->database)->create());

    $eurPrices = $repository->eurPrices();
    $sekPrices = array_map($calculator->fromEur(...), $eurPrices);

    echo "1 EUR = $rate SEK", PHP_EOL;

    foreach (array_slice($sekPrices, 0, 8, true) as $id => $sek) {
        echo "  Product $id: {$eurPrices[$id]} EUR -> $sek SEK", PHP_EOL;
    }

    if (isset($options['run'])) {
        $repository->saveSekPrices($sekPrices);
        echo 'Saved ', count($sekPrices), ' SEK prices.', PHP_EOL;
    } else {
        echo 'Preview of ', count($sekPrices), ' prices. Nothing was saved. Add --run to save.', PHP_EOL;
    }
} catch (ExchangeRateException | ConfigException | DatabaseException $exception) {
    echo $exception->getMessage(), PHP_EOL;
    exit(1);
}
