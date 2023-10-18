<?php

namespace App\Shared\Urls;

class UrlGenerator
{
    private const ADMIN_PREFIX = '/panelofsuperpower/v73/';

    public static function generate(): string
    {
        return '';
    }

    public static function generateAdminUrl(string $url): string
    {
        return self::ADMIN_PREFIX . $url;
    }
}
