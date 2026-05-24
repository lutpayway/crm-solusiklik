@extends('layouts.app')

@section('title', 'Analytics & Reports')

@section('content')
<!-- Top Actions & Filters -->
<div class="card border-0 mb-4 bg-transparent shadow-none">
    <div class="card-body p-0 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('analytics.index') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <div>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" title="Start Date">
            </div>
            <div>
                <span class="text-muted">to</span>
            </div>
            <div>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" title="End Date">
            </div>
            @if(auth()->user()->isSuperadmin())
            <div>
                <select name="division_id" class="form-select">
                    <option value="">All Divisions</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Apply</button>
            <a href="{{ route('analytics.index') }}" class="btn btn-light">Reset</a>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('reports.export.excel', request()->all()) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="{{ route('reports.export.pdf', request()->all()) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
        </div>
    </div>
</div>

<!-- Primary Charts -->
<div class="row g-4 mb-4">
    <!-- Omzet vs Deals Trend -->
    <div class="col-12">
        <div class="card border-0 h-100">
            <div class="card-header border-0 pb-0">
                <h6 class="mb-0 fw-bold">Trend Penjualan & Closing</h6>
            </div>
            <div class="card-body">
                <div id="trendChart"></div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Analytics -->
<div class="row g-4 mb-4">
    <!-- Top Salesman -->
    <div class="col-md-6">
        <div class="card border-0 h-100">
            <div class="card-header border-0 pb-0">
                <h6 class="mb-0 fw-bold">Top Salesman Berdasarkan Omzet</h6>
            </div>
            <div class="card-body">
                <div id="topSalesChart"></div>
            </div>
        </div>
    </div>

    <!-- Lead Status Ratio -->
    <div class="col-md-6">
        <div class="card border-0 h-100">
            <div class="card-header border-0 pb-0">
                <h6 class="mb-0 fw-bold">Rasio Status Leads</h6>
            </div>
            <div class="card-body">
                <div id="statusChart"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Shared configuration for modern look
        const commonOptions = {
            fontFamily: 'Inter, sans-serif',
            toolbar: { show: true }
        };

        // 1. Trend Chart (Mixed Area & Line)
        var trendOptions = {
            ...commonOptions,
            series: [{
                name: 'Total Omzet (Rp)',
                type: 'area',
                data: @json($chartData['monthly']['omzet'])
            }, {
                name: 'Total Deals',
                type: 'line',
                data: @json($chartData['monthly']['deals'])
            }],
            chart: {
                height: 350,
                type: 'line',
            },
            stroke: {
                width: [0, 4],
                curve: 'smooth'
            },
            colors: ['#0d6efd', '#10b981'],
            fill: {
                type: ['gradient', 'solid'],
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.3,
                    opacityTo: 0.05,
                    stops: [0, 100]
                }
            },
            labels: @json($chartData['monthly']['labels']),
            yaxis: [{
                title: { text: 'Omzet' },
                labels: {
                    formatter: function (value) {
                        if (value >= 1000000) return "Rp " + (value / 1000000).toFixed(1) + "M";
                        return value;
                    }
                }
            }, {
                opposite: true,
                title: { text: 'Deals' }
            }],
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4,
            }
        };
        new ApexCharts(document.querySelector("#trendChart"), trendOptions).render();

        // 2. Top Salesman (Horizontal Bar)
        var topSalesOptions = {
            ...commonOptions,
            series: [{
                name: 'Omzet',
                data: @json($chartData['top_sales']['series'])
            }],
            chart: {
                type: 'bar',
                height: 300
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            colors: ['#6366f1'],
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    if (val >= 1000000) return (val / 1000000).toFixed(1) + "M";
                    return val;
                }
            },
            xaxis: {
                categories: @json($chartData['top_sales']['labels']),
                labels: {
                    formatter: function (value) {
                        if (value >= 1000000) return (value / 1000000).toFixed(0) + "M";
                        return value;
                    }
                }
            }
        };
        if(topSalesOptions.series[0].data.length > 0) {
            new ApexCharts(document.querySelector("#topSalesChart"), topSalesOptions).render();
        } else {
            document.querySelector("#topSalesChart").innerHTML = '<div class="text-center py-5 text-muted">Belum ada data</div>';
        }

        // 3. Lead Status Ratio (Pie/Donut)
        var statusOptions = {
            ...commonOptions,
            series: @json($chartData['status']['series']),
            labels: @json($chartData['status']['labels']),
            chart: {
                type: 'pie',
                height: 300
            },
            colors: ['#0d6efd', '#0dcaf0', '#6c757d', '#ffc107', '#dc3545'],
            legend: {
                position: 'bottom'
            }
        };
        new ApexCharts(document.querySelector("#statusChart"), statusOptions).render();
    });
</script>
@endpush
