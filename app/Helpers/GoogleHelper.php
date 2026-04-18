<?php

namespace App\Helpers;

class GoogleHelper
{
    public static function extractOriginalText(string $text): string
    {
        $parts = explode('(Original)', $text);
        return isset($parts[1]) ? trim($parts[1]) : trim($text);
    }
}
