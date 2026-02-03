<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <--- Add this
use App\Models\Bill; // <--- Add this
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index() 
    {
        // This gathers system-wide data for your admin dashboard
        $data = [
            'totalUsers' => User::count(),
            'totalPaid' => Bill::where('status', 'Paid')->sum('amount'),
            'pendingCount' => Bill::where('status', 'Pending')->count(),
            'categoryCount' => 4, // You can change this to Category::count() later
        ];

        // This gets the 5 most recently registered users to show in your table
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('data', 'recentUsers'));
    }
}