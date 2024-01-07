<?php

namespace App\Shared\Urls;

class UrlGenerator
{
    private const ADMIN_PREFIX = '/panelofsuperpower/v73/';
    private const TASK_URL = 'tasks';

    public static function generate(): string
    {
        return '';
    }

    public static function generateAdminUrl(string $url): string
    {
        return self::ADMIN_PREFIX . $url;
    }

    public static function generateUrlToTask(string $id): string
    {
        return self::TASK_URL . '/' . $id;
    }
}
