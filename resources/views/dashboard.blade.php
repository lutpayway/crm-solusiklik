@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
<div class="row g-4 mb-4">
    <!-- Total Deals -->
    <div class="col-md-3">
        <div class="card h-100 border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-primary-light text-primary rounded p-2" style="background-color: rgba(13, 110, 253, 0.1);">
                        <i class="bi bi-briefcase-fill fs-5"></i>
                    </div>
                    @if($deals_growth > 0)
                        <span class="badge bg-success-light rounded-pill"><i class="bi bi-arrow-up-short"></i> {{ $deals_growth }}%</span>
                    @elseif($deals_growth < 0)
                        <span class="badge bg-danger-light rounded-pill"><i class="bi bi-arrow-down-short"></i> {{ abs($deals_growth) }}%</span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill">-</span>
                    @endif
                </div>
                <h6 class="text-muted fw-semibold mb-1">Total Deals</h6>
                <h3 class="fw-bold mb-0">{{ number_format($total_deals) }}</h3>
                <small class="text-muted mt-2 d-block">vs bulan lalu</small>
            </div>
        </div>
    </div>
    
    <!-- Total Omzet -->
    <div class="col-md-3">
        <div class="card h-100 border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-success-light text-success rounded p-2" style="background-color: rgba(25, 135, 84, 0.1);">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                    @if($omzet_growth > 0)
                        <span class="badge bg-success-light rounded-pill"><i class="bi bi-arrow-up-short"></i> {{ $omzet_growth }}%</span>
                    @elseif($omzet_growth < 0)
                        <span class="badge bg-danger-light rounded-pill"><i class="bi bi-arrow-down-short"></i> {{ abs($omzet_growth) }}%</span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill">-</span>
                    @endif
                </div>
                <h6 class="text-muted fw-semibold mb-1">Total Omzet</h6>
                <h3 class="fw-bold mb-0 fs-4">Rp {{ number_format($total_omzet, 0, ',', '.') }}</h3>
                <small class="text-muted mt-2 d-block">vs bulan lalu</small>
            </div>
        </div>
    </div>
    
    <!-- Total Leads -->
    <div class="col-md-3">
        <div class="card h-100 border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-info-light text-info rounded p-2" style="background-color: rgba(13, 202, 240, 0.1);">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    @if($leads_growth > 0)
                        <span class="badge bg-success-light rounded-pill"><i class="bi bi-arrow-up-short"></i> {{ $leads_growth }}%</span>
                    @elseif($leads_growth < 0)
                        <span class="badge bg-danger-light rounded-pill"><i class="bi bi-arrow-down-short"></i> {{ abs($leads_growth) }}%</span>
                    @else
                        <span class="badge bg-light text-secondary rounded-pill">-</span>
                    @endif
                </div>
                <h6 class="text-muted fw-semibold mb-1">Total Leads</h6>
                <h3 class="fw-bold mb-0">{{ number_format($total_leads) }}</h3>
                <small class="text-muted mt-2 d-block">vs bulan lalu</small>
            </div>
        </div>
    </div>

    <!-- Closing Rate -->
    <div class="col-md-3">
        <div class="card h-100 border-0 bg-primary text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="bg-white bg-opacity-25 rounded p-2">
                        <i class="bi bi-lightning-charge-fill fs-5"></i>
                    </div>
                </div>
                <h6 class="text-white-50 fw-semibold mb-1">Closing Rate</h6>
                <h3 class="fw-bold mb-0 text-white">{{ $closing_rate }}%</h3>
                <small class="text-white-50 mt-2 d-block">Lead to Deal ratio</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Chart -->
    <div class="col-md-8">
        <div class="card h-100 border-0">
            <div class="card-header border-0 pb-0">
                <h6 class="mb-0 fw-bold">Grafik Penjualan Bulanan</h6>
            </div>
            <div class="card-body pt-0">
                <div id="dashboardSalesChart"></div>
            </div>
        </div>
    </div>
    
    <!-- Mini Analytics (Top Source) -->
    <div class="col-md-4">
        <div class="card h-100 border-0">
            <div class="card-header border-0 pb-0">
                <h6 class="mb-0 fw-bold">Top Lead Sources</h6>
            </div>
            <div class="card-body">
                <div id="sourceChart"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Deals -->
    <div class="col-md-6">
        <div class="card h-100 border-0">
            <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Recent Deals</h6>
                @if(auth()->user()->hasRole('superadmin', 'admin'))
                    <a href="{{ route('deals.index') }}" class="btn btn-sm btn-light">View All</a>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless align-middle mb-0">
                        <thead class="table-light rounded">
                            <tr>
                                <th class="rounded-start">Client</th>
                                <th>Omzet</th>
                                <th class="rounded-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDeals as $deal)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $deal->lead->name }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($deal->pembelian_barang, 25) }}</div>
                                </td>
                                <td class="fw-bold text-success-modern">{{ $deal->formatted_omzet }}</td>
                                <td>
                                    <span class="badge bg-{{ $deal->metode_pembayaran == 'full_payment' ? 'success' : 'warning' }}-light">
                                        {{ $deal->metode_label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    <div class="mb-2"><i class="bi bi-inbox fs-3"></i></div>
                                    Belum ada data deals
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Leads -->
    <div class="col-md-6">
        <div class="card h-100 border-0">
            <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Recent Leads</h6>
                <a href="{{ route('leads.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless align-middle mb-0">
                        <thead class="table-light rounded">
                            <tr>
                                <th class="rounded-start">Name</th>
                                <th>Status</th>
                                <th class="rounded-end">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLeads as $lead)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $lead->name }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($lead->instansi ?? '-', 20) }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $lead->status_color }}-light px-2 py-1 rounded-pill">{{ $lead->status_label }}</span>
                                </td>
                                <td class="small text-muted">{{ $lead->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    <div class="mb-2"><i class="bi bi-inbox fs-3"></i></div>
                                    Belum ada data leads
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Sales Chart (Area) ---
        var salesOptions = {
            series: [{
                name: 'Omzet',
                data: @json($chartData['monthly']['omzet'])
            }],
            chart: {
                type: 'area',
                height: 300,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif',
                zoom: { enabled: false }
            },
            colors: ['#0d6efd'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: {
                categories: @json($chartData['monthly']['labels']),
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        if (value >= 1000000) return "Rp " + (value / 1000000).toFixed(1) + "M";
                        return value;
                    }
                }
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4,
            }
        };

        var salesChart = new ApexCharts(document.querySelector("#dashboardSalesChart"), salesOptions);
        salesChart.render();

        // --- Source Chart (Donut) ---
        var sourceOptions = {
            series: @json($chartData['top_sources']['series']),
            labels: @json($chartData['top_sources']['labels']),
            chart: {
                type: 'donut',
                height: 250,
                fontFamily: 'Inter, sans-serif',
            },
            plotOptions: {
                pie: {
                    donut: { size: '70%' }
                }
            },
            dataLabels: { enabled: false },
            legend: {
                position: 'bottom'
            },
            colors: ['#0d6efd', '#10b981', '#f59e0b', '#6366f1', '#ec4899']
        };

        if(sourceOptions.series.length > 0) {
            var sourceChart = new ApexCharts(document.querySelector("#sourceChart"), sourceOptions);
            sourceChart.render();
        } else {
            document.querySelector("#sourceChart").innerHTML = '<div class="text-center text-muted py-4">Belum ada data sumber lead</div>';
        }
    });
</script>
@endpush
