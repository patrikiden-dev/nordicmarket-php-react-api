<?php

declare(strict_types=1);

namespace NordicMarket\Features\Pricing;

use NordicMarket\Features\Pricing\Contracts\ExchangeRateProvider;

/** Free exchange rates without an API key: https://frankfurter.dev */
final class FrankfurterExchangeRateProvider implements ExchangeRateProvider
{
    private const string URL = 'https://api.frankfurter.dev/v2/rate/eur/sek';

    public function eurToSek(): float
    {
        $curl = curl_init(self::URL);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_PROTOCOLS_STR => 'https',
            CURLOPT_USERAGENT => 'NordicMarket/1.0',
        ]);
        $body = curl_exec($curl);

        if (!is_string($body)) {
            throw new ExchangeRateException('Could not reach the exchange rate service: ' . curl_error($curl));
        }

        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $rate = json_decode($body, true)['rate'] ?? null;

        if ($status !== 200 || !is_numeric($rate)) {
            throw new ExchangeRateException("Unexpected answer from the exchange rate service (status $status).");
        }

        return (float) $rate;
    }
}
