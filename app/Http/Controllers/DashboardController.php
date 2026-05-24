<?php

namespace App\Http\Controllers;

use App\Models\ClientDeal;
use App\Models\Lead;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // Use AnalyticsService to get comprehensive stats
        $stats = $this->analyticsService->getDashboardStats($user);
        
        // Get chart data for the mini dashboard preview
        $chartData = $this->analyticsService->getChartData($user);

        // Recent leads
        $recentLeads = Lead::forUser($user)
            ->with('division')
            ->latest()
            ->take(5)
            ->get();

        // Recent deals
        $recentDeals = ClientDeal::forUser($user)
            ->with(['lead', 'sales', 'division'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', array_merge($stats, [
            'chartData' => $chartData,
            'recentLeads' => $recentLeads,
            'recentDeals' => $recentDeals
        ]));
    }
}
