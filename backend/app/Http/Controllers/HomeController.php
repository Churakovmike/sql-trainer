<?php

namespace App\Http\Controllers;

use App\Services\Tasks\TaskService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index(Request $request): Renderable
    {
        return view('v2.home.index');
    }

    public function termsOfUser(): Renderable
    {
        return view('home.terms-of-user');
    }

    public function termsOfCookie(): Renderable
    {
        return view('home.terms-of-cookie');
    }
}
