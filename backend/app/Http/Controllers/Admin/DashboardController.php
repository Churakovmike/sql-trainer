<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;

class DashboardController extends AdminController
{
    public function index(): Renderable
    {
        return view('admin.dashboard.index');
    }
}
