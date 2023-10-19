<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;

final readonly class DashboardController extends AdminController
{
    public function index(): Renderable
    {
        return view('admin.dashboard.index');
    }
}
