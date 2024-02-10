<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;

class PageController extends Controller
{
    public function about(): Renderable
    {
        return view("v2.pages.about");
    }

    public function terms(): Renderable
    {
        return view("v2.pages.terms");
    }

    public function policy(): Renderable
    {
        return view("v2.pages.policy");
    }
}
