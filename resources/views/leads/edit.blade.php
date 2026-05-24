@extends('layouts.app')

@section('title', 'Edit Lead')

@section('content')
<div class="card max-w-2xl mx-auto" style="max-width: 800px;">
    <div class="card-header py-3">
        <h6 class="mb-0 fw-bold">Edit Lead: {{ $lead->name }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('leads.update', $lead) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $lead->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp', $lead->whatsapp) }}">
                    @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $lead->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sumber</label>
                    <input type="text" name="sumber" class="form-control @error('sumber') is-invalid @enderror" value="{{ old('sumber', $lead->sumber) }}">
                    @error('sumber') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Instansi / Pemda</label>
                    <input type="text" name="instansi" class="form-control @error('instansi') is-invalid @enderror" value="{{ old('instansi', $lead->instansi) }}">
                    @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Domisili</label>
                    <input type="text" name="domisili" class="form-control @error('domisili') is-invalid @enderror" value="{{ old('domisili', $lead->domisili) }}">
                    @error('domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kebutuhan</label>
                <textarea name="kebutuhan" class="form-control @error('kebutuhan') is-invalid @enderror" rows="3">{{ old('kebutuhan', $lead->kebutuhan) }}</textarea>
                @error('kebutuhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach(\App\Models\Lead::STATUS_LABELS as $key => $data)
                        <option value="{{ $key }}" {{ old('status', $lead->status) == $key ? 'selected' : '' }}>{{ $data['label'] }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @if(auth()->user()->isSuperadmin())
            <div class="mb-4">
                <label class="form-label">Divisi <span class="text-danger">*</span></label>
                <select name="division_id" class="form-select @error('division_id') is-invalid @enderror" required>
                    <option value="">Pilih Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ old('division_id', $lead->division_id) == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
                @error('division_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            @else
                <input type="hidden" name="division_id" value="{{ auth()->user()->division_id }}">
            @endif

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('leads.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">Update Lead</button>
            </div>
        </form>
    </div>
</div>
@endsection
