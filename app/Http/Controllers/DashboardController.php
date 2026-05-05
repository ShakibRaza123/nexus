<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function hr()
    {
        return view('hr.dashboard');
    }

    public function accounts()
    {
        return view('accounts.dashboard');
    }

    public function employee()
    {
        return view('employee.dashboard');
    }
}