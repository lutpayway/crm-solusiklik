<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyticsService;
use App\Models\Division;
use App\Models\ClientDeal;
use App\Models\Lead;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DealsExport;

class ReportController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Show interactive analytics dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $filters = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'division_id' => $request->get('division_id')
        ];

        $chartData = $this->analyticsService->getChartData($user, $filters);
        $stats = $this->analyticsService->getDashboardStats($user);

        $divisions = $user->isSuperadmin() ? Division::all() : [];

        return view('analytics.index', compact('chartData', 'stats', 'filters', 'divisions'));
    }

    /**
     * Export summarized report to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = $request->user();
        
        $filters = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'division_id' => $request->get('division_id')
        ];

        $stats = $this->analyticsService->getDashboardStats($user);
        
        // Custom queries for PDF specifically
        $query = ClientDeal::forUser($user)->with(['lead', 'sales', 'division']);
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('tanggal_transaksi', [$filters['start_date'], $filters['end_date']]);
        }
        if ($user->isSuperadmin() && !empty($filters['division_id'])) {
            $query->where('division_id', $filters['division_id']);
        }
        
        $recentDeals = $query->latest('tanggal_transaksi')->take(20)->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'stats' => $stats,
            'recentDeals' => $recentDeals,
            'filters' => $filters,
            'date' => now()->format('d M Y, H:i')
        ]);

        return $pdf->download('CRM_Report_' . now()->format('Y_m_d') . '.pdf');
    }

    /**
     * Export raw deals data to Excel
     */
    public function exportExcel(Request $request)
    {
        $filters = [
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'division_id' => $request->get('division_id')
        ];

        return Excel::download(new DealsExport($request->user(), $filters), 'Client_Deals_' . now()->format('Y_m_d') . '.xlsx');
    }
}
