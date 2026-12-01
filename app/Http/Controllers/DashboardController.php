<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view with metrics.
     */
    public function index(): View
    {
        $totalUsers = User::count();
        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard', compact('totalUsers', 'recentUsers'));
    }
}
