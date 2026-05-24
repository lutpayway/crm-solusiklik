<?php

namespace App\Services;

use App\Models\ClientDeal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    /**
     * Get primary dashboard statistics including growth percentage
     */
    public function getDashboardStats(User $user)
    {
        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        // 1. Total Deals
        $totalDeals = ClientDeal::forUser($user)->count();
        $dealsThisMonth = ClientDeal::forUser($user)->where('tanggal_transaksi', '>=', $startOfThisMonth)->count();
        $dealsLastMonth = ClientDeal::forUser($user)->whereBetween('tanggal_transaksi', [$startOfLastMonth, $endOfLastMonth])->count();
        $dealsGrowth = $this->calculateGrowth($dealsThisMonth, $dealsLastMonth);

        // 2. Total Omzet
        $totalOmzet = ClientDeal::forUser($user)->sum('nominal_omzet');
        $omzetThisMonth = ClientDeal::forUser($user)->where('tanggal_transaksi', '>=', $startOfThisMonth)->sum('nominal_omzet');
        $omzetLastMonth = ClientDeal::forUser($user)->whereBetween('tanggal_transaksi', [$startOfLastMonth, $endOfLastMonth])->sum('nominal_omzet');
        $omzetGrowth = $this->calculateGrowth($omzetThisMonth, $omzetLastMonth);

        // 3. Total Leads
        $totalLeads = Lead::forUser($user)->count();
        $leadsThisMonth = Lead::forUser($user)->where('created_at', '>=', $startOfThisMonth)->count();
        $leadsLastMonth = Lead::forUser($user)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $leadsGrowth = $this->calculateGrowth($leadsThisMonth, $leadsLastMonth);

        // 4. Closing Rate
        $closingRate = $totalLeads > 0 ? ($totalDeals / $totalLeads) * 100 : 0;

        return [
            'total_deals' => $totalDeals,
            'deals_growth' => $dealsGrowth,
            'total_omzet' => $totalOmzet,
            'omzet_growth' => $omzetGrowth,
            'total_leads' => $totalLeads,
            'leads_growth' => $leadsGrowth,
            'closing_rate' => round($closingRate, 1)
        ];
    }

    /**
     * Get data for interactive charts with filters
     */
    public function getChartData(User $user, $filters = [])
    {
        $omzetQuery = ClientDeal::forUser($user);
        $leadQuery = Lead::forUser($user);

        // Apply filters
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $omzetQuery->whereBetween('tanggal_transaksi', [$filters['start_date'], $filters['end_date']]);
            $leadQuery->whereBetween('created_at', [$filters['start_date'] . ' 00:00:00', $filters['end_date'] . ' 23:59:59']);
        }

        if ($user->isSuperadmin() && !empty($filters['division_id'])) {
            $omzetQuery->where('division_id', $filters['division_id']);
            $leadQuery->where('division_id', $filters['division_id']);
        }

        // 1. Monthly Omzet (for Area Chart)
        // Group by month
        $monthlyOmzet = (clone $omzetQuery)
            ->select(
                DB::raw('DATE_FORMAT(tanggal_transaksi, "%Y-%m") as month'),
                DB::raw('SUM(nominal_omzet) as total_omzet'),
                DB::raw('COUNT(*) as total_deals')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $chartLabels = [];
        $chartOmzetData = [];
        $chartDealsData = [];
        
        foreach ($monthlyOmzet as $data) {
            $monthName = Carbon::createFromFormat('Y-m', $data->month)->format('M Y');
            $chartLabels[] = $monthName;
            $chartOmzetData[] = (float) $data->total_omzet;
            $chartDealsData[] = (int) $data->total_deals;
        }

        // 2. Lead Status Distribution
        $leadStatusData = (clone $leadQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusLabels = [];
        $statusSeries = [];
        foreach (\App\Models\Lead::STATUS_LABELS as $key => $meta) {
            $statusLabels[] = $meta['label'];
            $statusSeries[] = $leadStatusData[$key] ?? 0;
        }

        // 3. Top Salesman (Omzet)
        $topSalesman = (clone $omzetQuery)
            ->select('sales_id', DB::raw('SUM(nominal_omzet) as total_omzet'), DB::raw('COUNT(*) as total_deals'))
            ->with('sales:id,name')
            ->groupBy('sales_id')
            ->orderBy('total_omzet', 'desc')
            ->limit(5)
            ->get();

        $salesLabels = [];
        $salesOmzetData = [];
        foreach ($topSalesman as $sales) {
            $salesLabels[] = $sales->sales->name;
            $salesOmzetData[] = (float) $sales->total_omzet;
        }

        // 4. Top Lead Sources
        $topSources = (clone $leadQuery)
            ->whereNotNull('sumber')
            ->select('sumber', DB::raw('count(*) as total'))
            ->groupBy('sumber')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->pluck('total', 'sumber')
            ->toArray();

        return [
            'monthly' => [
                'labels' => $chartLabels,
                'omzet' => $chartOmzetData,
                'deals' => $chartDealsData
            ],
            'status' => [
                'labels' => $statusLabels,
                'series' => $statusSeries
            ],
            'top_sales' => [
                'labels' => $salesLabels,
                'series' => $salesOmzetData
            ],
            'top_sources' => [
                'labels' => array_keys($topSources),
                'series' => array_values($topSources)
            ]
        ];
    }

    /**
     * Calculate growth percentage between current and previous value
     */
    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
