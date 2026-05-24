@extends('layouts.app')

@section('title', 'Leads Management')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Data Leads</h6>
        <div class="d-flex gap-2">
            @if(!auth()->user()->isAgent())
            <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Lead
            </a>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-excel me-1"></i> Import
            </button>
            @endif
        </div>
    </div>
    <div class="card-body">
        
        <!-- Filter & Search Form -->
        <form action="{{ route('leads.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, email, WA..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Lead::STATUS_LABELS as $key => $data)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $data['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort_name" class="form-select">
                    <option value="asc" {{ request('sort_name', 'asc') == 'asc' ? 'selected' : '' }}>A - Z</option>
                    <option value="desc" {{ request('sort_name') == 'desc' ? 'selected' : '' }}>Z - A</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary">Filter</button>
                <a href="{{ route('leads.index') }}" class="btn btn-light">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Instansi / Domisili</th>
                        <th>Kebutuhan</th>
                        <th>Status</th>
                        @if(auth()->user()->isSuperadmin())
                        <th>Divisi</th>
                        @endif
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $lead->name }}</div>
                            <div class="small text-muted">Ditambah oleh: {{ $lead->creator->name }}</div>
                        </td>
                        <td>
                            <div><i class="bi bi-whatsapp text-success me-1"></i> {{ $lead->whatsapp ?? '-' }}</div>
                            <div class="small"><i class="bi bi-envelope text-primary me-1"></i> {{ $lead->email ?? '-' }}</div>
                        </td>
                        <td>
                            <div>{{ $lead->instansi ?? '-' }}</div>
                            <div class="small text-muted">{{ $lead->domisili ?? '-' }}</div>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($lead->kebutuhan ?? '-', 30) }}</td>
                        <td>
                            @if(auth()->user()->isAgent())
                                <form action="{{ route('leads.updateStatus', $lead) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach(\App\Models\Lead::STATUS_LABELS as $key => $data)
                                            <option value="{{ $key }}" {{ $lead->status == $key ? 'selected' : '' }}>{{ $data['label'] }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="badge bg-{{ $lead->status_color }}">{{ $lead->status_label }}</span>
                            @endif
                        </td>
                        @if(auth()->user()->isSuperadmin())
                        <td><span class="badge bg-secondary">{{ $lead->division->name }}</span></td>
                        @endif
                        <td class="text-end">
                            @if(!auth()->user()->isAgent())
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Aksi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('leads.edit', $lead) }}"><i class="bi bi-pencil me-2"></i> Edit</a></li>
                                    <li>
                                        <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Yakin hapus lead ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i> Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperadmin() ? '7' : '6' }}" class="text-center py-4 text-muted">Belum ada data lead</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $leads->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Leads (CSV)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File CSV</label>
                        <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                        <div class="form-text mt-2">
                            Format kolom yang didukung: name, whatsapp, email, instansi, domisili, kebutuhan, sumber.
                            @if(auth()->user()->isSuperadmin())
                            <br>Sertakan kolom <code>division_id</code> untuk menentukan divisi.
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Import Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
