<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Support;

/**
 * Turns a title into a URL-safe slug.
 *
 *   "Blue Women's Handbag"          -> blue-womens-handbag
 *   "Blå Väska för Öland"           -> bla-vaska-for-oland
 *   "Black & Brown Slipper"  (en)   -> black-and-brown-slipper
 *   "Svart & Brun Toffel"    (sv)   -> svart-och-brun-toffel
 *
 * Does not need the intl extension.
 */
final class Slugger
{
    private const array AMPERSAND = ['en' => ' and ', 'sv' => ' och '];

    private const array LETTERS = [
        'å' => 'a', 'ä' => 'a', 'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'æ' => 'ae',
        'ö' => 'o', 'ø' => 'o', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'œ' => 'oe',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ü' => 'u', 'ú' => 'u', 'ù' => 'u', 'û' => 'u',
        'ç' => 'c', 'ñ' => 'n', 'ý' => 'y', 'ÿ' => 'y', 'ß' => 'ss', 'ð' => 'd', 'þ' => 'th',
    ];

    public static function slugify(string $text, string $locale = 'en-IE'): string
    {
        $slug = mb_strtolower($text, 'UTF-8');

        // "å" can also be stored as "a" + a separate ring character (NFD).
        // Removing those separate marks gives the same slug for both forms.
        $slug = self::replace('/\p{Mn}+/u', '', $slug);

        $slug = strtr($slug, self::LETTERS);

        // Apostrophes disappear: women's -> womens
        $slug = self::replace("/['’‘`´]/u", '', $slug);

        $language = substr($locale, 0, 2);
        $slug = str_replace('&', self::AMPERSAND[$language] ?? ' ', $slug);

        // Everything else that is not a-z or 0-9 becomes one hyphen
        $slug = self::replace('/[^a-z0-9]+/', '-', $slug);

        return trim($slug, '-');
    }

    private static function replace(string $pattern, string $replacement, string $text): string
    {
        return preg_replace($pattern, $replacement, $text)
            ?? throw new \InvalidArgumentException('Text is not valid UTF-8.');
    }
}
