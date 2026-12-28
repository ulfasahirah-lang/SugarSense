<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Snack;
use App\Models\SugarLog;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers  = User::where('is_admin', false)->count();
        $totalSnacks = Snack::count();
        $totalLogs   = SugarLog::count();
        $todayLogs   = SugarLog::whereDate('consumed_at', today())->count();

        $recentUsers = User::where('is_admin', false)
            ->latest()
            ->limit(5)
            ->get();

        $topSnacks = SugarLog::selectRaw('snack_name, COUNT(*) as count, SUM(total_sugar) as total_sugar')
            ->groupBy('snack_name')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSnacks', 'totalLogs', 'todayLogs', 'recentUsers', 'topSnacks'
        ));
    }
}
