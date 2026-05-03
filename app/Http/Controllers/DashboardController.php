<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isStaff = $user->isStaff();
        $today = today();

        // Query dasar Visitor dengan filter role
        $visitorQuery = Visitor::query();
        if ($isStaff) {
            $visitorQuery->where('host_id', $user->id);
        }

        // Statistik hari ini
        $stats = [
            'total_today'       => (clone $visitorQuery)->whereDate('check_in_at', $today)->count(),
            'active_now'        => (clone $visitorQuery)->active()->count(),
            'checked_out_today' => (clone $visitorQuery)->whereDate('check_in_at', $today)->checkedOut()->count(),
            'auto_checkout'     => (clone $visitorQuery)->whereDate('check_in_at', $today)
                                    ->where('checkout_method', 'auto')->count(),
            'total_this_month'  => (clone $visitorQuery)->whereMonth('check_in_at', now()->month)
                                    ->whereYear('check_in_at', now()->year)->count(),
        ];

        // Tamu aktif saat ini
        $activeVisitors = (clone $visitorQuery)->active()
            ->with('host')
            ->orderBy('check_in_at', 'desc')
            ->take(10)
            ->get();

        // Kunjungan hari ini (terbaru)
        $recentVisitors = (clone $visitorQuery)->whereDate('check_in_at', $today)
            ->with('host')
            ->orderBy('check_in_at', 'desc')
            ->take(8)
            ->get();

        // Log aktivitas terbaru - filter untuk staf agar hanya melihat log tamu mereka
        $logQuery = ActivityLog::with(['visitor', 'performer']);
        if ($isStaff) {
            $logQuery->whereHas('visitor', function($q) use ($user) {
                $q->where('host_id', $user->id);
            });
        }
        $recentLogs = $logQuery->latest()->take(10)->get();

        // Data chart kunjungan 7 hari terakhir
        $chartData = collect(range(6, 0))->map(function ($daysAgo) use ($isStaff, $user) {
            $date = now()->subDays($daysAgo);
            $q = Visitor::whereDate('check_in_at', $date);
            if ($isStaff) {
                $q->where('host_id', $user->id);
            }
            return [
                'label' => $date->isoFormat('ddd, D MMM'),
                'count' => $q->count(),
            ];
        });

        // Statistik per tujuan (top 5 host) - Staf tidak perlu melihat ini (atau lihat data global?)
        // Kita biarkan global atau sembunyikan di view
        $topHosts = User::where('role', 'staff')
            ->withCount(['visitsAsHost as visits_count' => function ($q) use ($today) {
                $q->whereDate('check_in_at', $today);
            }])
            ->orderBy('visits_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'activeVisitors',
            'recentVisitors',
            'recentLogs',
            'chartData',
            'topHosts'
        ));
    }
}
