<?php

namespace App\Services\ViewComposers;

use Illuminate\View\View;

final readonly class Breadcrumbs
{
    public function compose(View $view): View
    {
        $fullUrl = $_SERVER['REQUEST_URI'];
        $urls = explode('/', $fullUrl);

        $breadcrumbs = [
            ['name' => 'Главная', 'url' => '/home', 'text' => ''],
            ['name' => 'Задания', 'url' => '/tasks', 'text' => 'tasks'],
            ['name' => 'Пользовательское соглашение и Политика использования кук', 'url' => '/terms/user', 'text' => 'user'],
            ['name' => 'Условия пользования проекта', 'url' => '/terms/cookie', 'text' => 'cookie'],
            ['name' => 'Категории', 'url' => '/categories', 'text' => 'categories'],
            ['name' => 'Профиль', 'url' => '/profile', 'text' => 'profile'],
        ];

        $excludedWords = ['terms']; // Слова, которые не должны добавляться

        $crumbs = [];

        foreach ($urls as $urlSegment) {
            if (!in_array($urlSegment, $excludedWords)) {
                $found = false;
                foreach ($breadcrumbs as $breadcrumb) {
                    if ($urlSegment === $breadcrumb['text']) {
                        $crumbs[] = $breadcrumb;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $crumbs[] = ['name' => $urlSegment, 'url' => ''];
                }
            }
        }

        $view->with('crumbs', $crumbs);

        return $view;
    }
}
