<?php

namespace App\Shared\View\Links;

class HeaderLinks
{
    public const LINKS = [
        [
            'to' => '/tasks',
            'names' => ['tasks.index', 'tasks.view'],
            'route' => 'tasks.index',
            'label' => 'Задания',
        ],
        [
            'to' => '/articles',
            'names' => ['articles.index', 'articles.show'],
            'route' => 'articles.index',
            'label' => 'Статьи',
        ],
        [
            'to' => '/',
            'names' => ['tests'],
            'route' => 'tests',
            'label' => 'Тесты',
        ],
        [
            'to' => '/',
            'names' => ['handbook'],
            'route' => 'handbook',
            'label' => 'Справочник',
        ],
//        [
//            'to' => '/',
//            'names' => ['about'],
//            'route' => 'about',
//            'label' => 'О проекте',
//        ],
    ];

    public static function getHeaderLinks(): array
    {
        $currentRouteName = '';
        if (request()->route()) {
            $currentRouteName = request()->route()->getName();
        }
        $links = [];
        foreach (self::LINKS as $link) {
            $links[] = [
                'to' => $link['to'],
                'isActive' => in_array($currentRouteName, $link['names']),
                'route' => $link['route'],
                'label' => $link['label'],
            ];
        }

        return $links;
    }
}
