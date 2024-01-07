<?php

namespace App\Http\Controllers\v2;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class HomeController extends \App\Http\Controllers\HomeController
{
    public function index(Request $request): Renderable
    {
        return view('v2.task-list', [
            'message' => 'Test message alert'
        ]);
    }
}
