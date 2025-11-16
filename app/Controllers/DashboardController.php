<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {

        return view('dashboard/index', [
            'title'        => 'Dashboard',
            'hideFooter'   => true,
            'isSupervisor' => true,
        ]);
    }
}
