@extends('layouts.app')

@section('title', 'Tambah Lead')

@section('content')
<div class="card max-w-2xl mx-auto" style="max-width: 800px;">
    <div class="card-header py-3">
        <h6 class="mb-0 fw-bold">Form Tambah Lead</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('leads.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp') }}" placeholder="Contoh: 08123456789">
                    @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sumber</label>
                    <input type="text" name="sumber" class="form-control @error('sumber') is-invalid @enderror" value="{{ old('sumber') }}" placeholder="Contoh: Facebook Ads, Referensi">
                    @error('sumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Instansi / Pemda</label>
                    <input type="text" name="instansi" class="form-control @error('instansi') is-invalid @enderror" value="{{ old('instansi') }}">
                    @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Domisili</label>
                    <input type="text" name="domisili" class="form-control @error('domisili') is-invalid @enderror" value="{{ old('domisili') }}">
                    @error('domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kebutuhan (Contoh: Ekskavator, Genset, dll)</label>
                <textarea name="kebutuhan" class="form-control @error('kebutuhan') is-invalid @enderror" rows="3">{{ old('kebutuhan') }}</textarea>
                @error('kebutuhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <a href="{{ route('leads.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Lead</button>
            </div>
        </form>
    </div>
</div>
@endsection
