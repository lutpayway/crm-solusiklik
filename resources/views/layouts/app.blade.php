<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - CRM Solusiklik</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-bg: #f4f7f6;
            --sidebar-bg: #1e1e2d;
            --card-shadow: 0 4px 20px 0 rgba(0,0,0,0.05);
            --transition-speed: 0.3s;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: #3f4254;
        }
        .sidebar {
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: #fff;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, .6);
            padding: 0.8rem 1rem;
            margin-bottom: 0.4rem;
            border-radius: 0.5rem;
            transition: all var(--transition-speed) ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, .1);
            transform: translateX(5px);
        }
        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            font-size: 1.1rem;
        }
        .main-content {
            padding: 2rem;
        }
        .topbar {
            background-color: #fff;
            box-shadow: var(--card-shadow);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0.75rem;
        }
        .card {
            border: none;
            box-shadow: var(--card-shadow);
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            transition: box-shadow var(--transition-speed) ease;
        }
        .card:hover {
            box-shadow: 0 10px 30px 0 rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,.05);
            font-weight: 600;
            padding: 1.25rem 1.5rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        
        /* Growth Indicators */
        .text-success-modern { color: #10b981 !important; }
        .text-danger-modern { color: #ef4444 !important; }
        .bg-success-light { background-color: rgba(16, 185, 129, 0.1); color: #10b981; }
        .bg-danger-light { background-color: rgba(239, 68, 68, 0.1); color: #ef4444; }
        
    </style>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    @stack('styles')
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar d-flex flex-column">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white min-vh-100">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center pb-3 mb-md-4 me-md-auto text-white text-decoration-none border-bottom border-secondary w-100">
                        <span class="fs-5 fw-bold d-none d-sm-inline"><i class="bi bi-hexagon-fill text-primary me-2"></i>CRM Solusiklik</span>
                        <i class="bi bi-hexagon-fill ms-2 d-sm-none fs-4 text-primary"></i>
                    </a>
                    
                    <div class="mb-4 w-100 d-none d-sm-block bg-dark bg-opacity-25 p-3 rounded">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px; font-weight: bold;">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-bold lh-1 mb-1">{{ auth()->user()->name }}</div>
                                <div class="small">
                                    <span class="badge bg-{{ auth()->user()->role_badge }} rounded-pill px-2">{{ ucfirst(auth()->user()->role) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                        <li class="nav-item w-100">
                            <a href="{{ route('dashboard') }}" class="nav-link align-middle {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="bi bi-grid-1x2"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('analytics.index') }}" class="nav-link align-middle {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                                <i class="bi bi-bar-chart-line"></i> <span class="ms-1 d-none d-sm-inline">Analytics</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('leads.index') }}" class="nav-link align-middle {{ request()->routeIs('leads.*') ? 'active' : '' }}">
                                <i class="bi bi-people"></i> <span class="ms-1 d-none d-sm-inline">Leads</span>
                            </a>
                        </li>
                        @if(auth()->user()->hasRole('superadmin', 'admin'))
                        <li class="nav-item w-100">
                            <a href="{{ route('deals.index') }}" class="nav-link align-middle {{ request()->routeIs('deals.*') ? 'active' : '' }}">
                                <i class="bi bi-briefcase"></i> <span class="ms-1 d-none d-sm-inline">Client Deals</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                    <hr>
                    <div class="dropdown pb-4 w-100 mt-auto">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-3" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-4 me-2"></i>
                            <span class="d-none d-sm-inline mx-1">Account</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col py-3 main-content">
                <div class="d-flex justify-content-between align-items-center topbar">
                    <h4 class="mb-0 fw-bold">@yield('title')</h4>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3">
                            <i class="bi bi-building me-1"></i>
                            {{ auth()->user()->division ? auth()->user()->division->name : 'All Divisions' }}
                        </span>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
