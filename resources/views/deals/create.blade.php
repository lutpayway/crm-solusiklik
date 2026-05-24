@extends('layouts.app')

@section('title', 'Tambah Client Deal')

@section('content')
<div class="card max-w-2xl mx-auto" style="max-width: 800px;">
    <div class="card-header py-3">
        <h6 class="mb-0 fw-bold">Form Tambah Deal</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('deals.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Client (Lead) <span class="text-danger">*</span></label>
                <select name="lead_id" class="form-select @error('lead_id') is-invalid @enderror" required>
                    <option value="">Pilih Lead (Hanya status Hot yang belum ada deal)</option>
                    @foreach($leads as $lead)
                        <option value="{{ $lead->id }}" {{ old('lead_id') == $lead->id ? 'selected' : '' }}>
                            {{ $lead->name }} - {{ $lead->instansi ?? 'Personal' }}
                        </option>
                    @endforeach
                </select>
                @error('lead_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pembelian Barang <span class="text-danger">*</span></label>
                <input type="text" name="pembelian_barang" class="form-control @error('pembelian_barang') is-invalid @enderror" value="{{ old('pembelian_barang') }}" placeholder="Contoh: Ekskavator Komatsu PC200" required>
                @error('pembelian_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nominal Omzet (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="nominal_omzet" class="form-control @error('nominal_omzet') is-invalid @enderror" value="{{ old('nominal_omzet') }}" required min="0">
                    @error('nominal_omzet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="metode_pembayaran" class="form-select @error('metode_pembayaran') is-invalid @enderror" required>
                        <option value="full_payment" {{ old('metode_pembayaran') == 'full_payment' ? 'selected' : '' }}>Full Payment</option>
                        <option value="termin" {{ old('metode_pembayaran') == 'termin' ? 'selected' : '' }}>Termin</option>
                    </select>
                    @error('metode_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_transaksi" class="form-control @error('tanggal_transaksi') is-invalid @enderror" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                    @error('tanggal_transaksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sales In Charge <span class="text-danger">*</span></label>
                    <select name="sales_id" class="form-select @error('sales_id') is-invalid @enderror" required>
                        <option value="">Pilih Sales</option>
                        @foreach($salesUsers as $sales)
                            <option value="{{ $sales->id }}" {{ old('sales_id', auth()->id()) == $sales->id ? 'selected' : '' }}>
                                {{ $sales->name }} ({{ ucfirst($sales->role) }})
                            </option>
                        @endforeach
                    </select>
                    @error('sales_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @if(auth()->user()->isSuperadmin())
            <div class="mb-4">
                <label class="form-label">Divisi <span class="text-danger">*</span></label>
                <select name="division_id" class="form-select @error('division_id') is-invalid @enderror" required>
                    <option value="">Pilih Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
                @error('division_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            @else
                <input type="hidden" name="division_id" value="{{ auth()->user()->division_id }}">
            @endif

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('deals.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Deal</button>
            </div>
        </form>
    </div>
</div>
@endsection
