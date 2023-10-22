<?php

namespace App\Services\ViewComposers;

use Illuminate\View\View;

final readonly class Breadcrumbs
{
    public function compose(View $view): View
    {
        return $view;
    }
}
