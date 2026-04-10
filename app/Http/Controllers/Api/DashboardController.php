<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Payment;
use App\Traits\ApiResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success([
            'courses'=>Course::count(),
            'users'=>User::count(),
            'earnings'=>Payment::sum('amount')
        ]);
    }
}