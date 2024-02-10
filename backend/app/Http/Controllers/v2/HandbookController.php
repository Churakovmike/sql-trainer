<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;

class HandbookController extends Controller
{
    public function index(): Renderable
    {
        return view('v2.handbook.index');
    }
}
