<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Config;

final class EnvFile
{
    /** @return array<string, string> */
    public static function read(string $path): array
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new ConfigException('The .env file is missing. Copy .env.example to .env.');
        }

        $content = (string) file_get_contents($path);

        // Some Windows editors add an invisible marker (BOM) at the start.
        if (str_starts_with($content, "\u{FEFF}")) {
            $content = substr($content, 3);
        }

        $values = [];

        foreach (preg_split('/\R/', $content) ?: [] as $index => $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (preg_match('/^([A-Z][A-Z0-9_]*)\s*=\s*(.*)$/', $line, $match) !== 1) {
                // Never print the line itself: it could contain a password.
                throw new ConfigException('Invalid syntax in .env on line ' . ($index + 1) . '.');
            }

            $values[$match[1]] = self::unquote($match[2]);
        }

        return $values;
    }

    private static function unquote(string $value): string
    {
        $isQuoted = strlen($value) >= 2
            && ($value[0] === '"' || $value[0] === "'")
            && $value[0] === $value[strlen($value) - 1];

        return $isQuoted ? substr($value, 1, -1) : $value;
    }
}