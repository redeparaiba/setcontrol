<?php

namespace App\Http\Controllers\Gestor;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\View\View;

class DashboardController extends AdminDashboardController
{
    public function index(): View
    {
        return view('gestor.dashboard', $this->getDashboardData());
    }
}
