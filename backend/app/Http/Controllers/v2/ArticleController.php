<?php

namespace App\Http\Controllers\v2;

use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function index()
    {
        return view('v2.articles.index');
    }

    public function view($id)
    {
        return view('v2.articles.view');
    }
}
