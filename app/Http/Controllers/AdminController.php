<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalServices = Service::count();
        $pendingServices = Service::where('status', 'Pending')->count();
        $inProgressServices = Service::where('status', 'In Progress')->count();
        $completedServices = Service::where('status', 'Completed')->count();
        $totalRevenue = Service::sum('cost');

        $recentServices = Service::with('car')->latest()->take(5)->get();

        // Monthly revenue chart
        $months = [];
        $monthlyRevenue = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0, 0, 0, $i, 1));
            $monthlyRevenue[] = Service::whereMonth('created_at', $i)->sum('cost');
        }

        return view('admin.dashboard', compact(
            'totalServices', 'pendingServices', 'inProgressServices', 'completedServices',
            'totalRevenue', 'recentServices', 'months', 'monthlyRevenue'
        ));
    }
}
