<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Config;

final readonly class AppConfig
{
    private function __construct(
        public Environment $environment,
        public bool $debug,
        public string $url,
        public DatabaseConfig $database,
    ) {
    }

    /** @param array<string, string> $env */
    public static function fromArray(#[\SensitiveParameter] array $env): self
    {
        $environment = Environment::tryFrom(self::required($env, 'APP_ENV'))
            ?? throw new ConfigException('APP_ENV must be "local" or "production".');

        $debug = self::bool($env, 'APP_DEBUG');

        if ($environment === Environment::Production && $debug) {
            throw new ConfigException('APP_DEBUG must be false in production.');
        }

        return new self(
            environment: $environment,
            debug: $debug,
            url: self::url($env, 'APP_URL'),
            database: new DatabaseConfig(
                host: self::required($env, 'DB_HOST'),
                port: self::port($env, 'DB_PORT'),
                name: self::required($env, 'DB_NAME'),
                user: self::required($env, 'DB_USER'),
                // May be empty on your own computer, but the key must exist.
                password: $env['DB_PASSWORD'] ?? throw new ConfigException('DB_PASSWORD is missing in .env.'),
            ),
        );
    }

    /** @param array<string, string> $env */
    private static function required(#[\SensitiveParameter] array $env, string $key): string
    {
        $value = $env[$key] ?? '';

        return $value !== '' ? $value : throw new ConfigException("$key is missing or empty in .env.");
    }

    /** @param array<string, string> $env */
    private static function bool(#[\SensitiveParameter] array $env, string $key): bool
    {
        return match (strtolower(self::required($env, $key))) {
            'true' => true,
            'false' => false,
            default => throw new ConfigException("$key must be true or false."),
        };
    }

    /** @param array<string, string> $env */
    private static function port(#[\SensitiveParameter] array $env, string $key): int
    {
        $port = filter_var(self::required($env, $key), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);

        return $port !== false ? $port : throw new ConfigException("$key must be a number from 1 to 65535.");
    }

    /** @param array<string, string> $env */
    private static function url(#[\SensitiveParameter] array $env, string $key): string
    {
        $url = rtrim(self::required($env, $key), '/');

        if (preg_match('#^https?://#', $url) !== 1 || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new ConfigException("$key must be a full URL, such as http://localhost:5173.");
        }

        return $url;
    }
}