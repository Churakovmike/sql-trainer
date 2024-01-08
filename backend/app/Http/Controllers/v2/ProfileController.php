<?php

namespace App\Http\Controllers\v2;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Response;

class ProfileController
{
    public function index()
    {
        return new Response('profile');
    }
}
