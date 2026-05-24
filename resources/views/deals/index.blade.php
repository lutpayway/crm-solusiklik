@extends('layouts.app')

@section('title', 'Client Deals Management')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Data Client Deals</h6>
        <a href="{{ route('deals.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Deal
        </a>
    </div>
    <div class="card-body">
        
        <!-- Filter Form -->
        <form action="{{ route('deals.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-2">
                <select name="year" class="form-select">
                    <option value="">Tahun</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="month" class="form-select">
                    <option value="">Bulan</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Tanggal Spesifik">
            </div>
            <div class="col-md-3">
                <select name="sort_omzet" class="form-select">
                    <option value="">Urutkan Omzet</option>
                    <option value="desc" {{ request('sort_omzet') == 'desc' ? 'selected' : '' }}>Tertinggi ke Terendah</option>
                    <option value="asc" {{ request('sort_omzet') == 'asc' ? 'selected' : '' }}>Terendah ke Tertinggi</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary">Filter</button>
                <a href="{{ route('deals.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th>Client (Lead)</th>
                        <th>Pembelian Barang</th>
                        <th>Nominal Omzet</th>
                        <th>Pembayaran</th>
                        <th>Tanggal Transaksi</th>
                        <th>Sales</th>
                        @if(auth()->user()->isSuperadmin())
                        <th>Divisi</th>
                        @endif
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deals as $deal)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $deal->lead->name }}</div>
                            <div class="small text-muted"><i class="bi bi-whatsapp"></i> {{ $deal->lead->whatsapp ?? '-' }}</div>
                        </td>
                        <td>{{ $deal->pembelian_barang }}</td>
                        <td class="fw-bold text-success">{{ $deal->formatted_omzet }}</td>
                        <td>
                            <span class="badge bg-{{ $deal->metode_pembayaran == 'full_payment' ? 'success' : 'warning' }}">
                                {{ $deal->metode_label }}
                            </span>
                        </td>
                        <td>{{ $deal->tanggal_transaksi->format('d M Y') }}</td>
                        <td>{{ $deal->sales->name }}</td>
                        @if(auth()->user()->isSuperadmin())
                        <td><span class="badge bg-secondary">{{ $deal->division->name }}</span></td>
                        @endif
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Aksi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('deals.edit', $deal) }}"><i class="bi bi-pencil me-2"></i> Edit</a></li>
                                    <li>
                                        <form action="{{ route('deals.destroy', $deal) }}" method="POST" onsubmit="return confirm('Yakin hapus deal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperadmin() ? '8' : '7' }}" class="text-center py-4 text-muted">Belum ada data deals</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $deals->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
