<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Locale;

use NordicMarket\Shared\Http\HttpException;
use NordicMarket\Shared\Http\Request;

enum Locale: string
{
    case Swedish = 'sv-SE';
    case English = 'en-IE';

    /** Used when no locale is given, or when a translation is missing. */
    public const self DEFAULT = self::English;

    public function currency(): string
    {
        return match ($this) {
            self::Swedish => 'SEK',
            self::English => 'EUR',
        };
    }

    public static function fromRequest(Request $request): self
    {
        if (!array_key_exists('locale', $request->query)) {
            return self::DEFAULT;
        }

        return self::tryFrom($request->queryString('locale') ?? '')
            ?? throw new HttpException(400, 'invalid_parameter', 'locale must be sv-SE or en-IE');
    }
}
