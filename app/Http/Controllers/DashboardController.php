<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $nextWeek = $today->copy()->addDays(7);

        $totalMembers = Member::count();

        $activeSubscriptions = Subscription::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>', $nextWeek)
            ->count();

        $expiringSoon = Subscription::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->whereDate('end_date', '<=', $nextWeek)
            ->count();

        $expiredSubscriptions = Subscription::whereDate('end_date', '<', $today)
            ->count();

        $recentSubscriptions = Subscription::with(['member', 'membershipPlan'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalMembers',
            'activeSubscriptions',
            'expiringSoon',
            'expiredSubscriptions',
            'recentSubscriptions'
        ));
    }
}