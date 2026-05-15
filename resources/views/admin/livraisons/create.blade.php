@extends('layouts.admin')

@section('title', 'Add Delivery Company')
@section('header', 'Add New Delivery Company')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Create New Delivery Company</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.livraisons.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Company Name *</label>
                    <input type="text" name="nom_entrprise" class="form-control @error('nom_entrprise') is-invalid @enderror" 
                           value="{{ old('nom_entrprise') }}" required autofocus>
                    @error('nom_entrprise')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Wilaya *</label>
                    <select name="wilaya" class="form-select @error('wilaya') is-invalid @enderror" required>
                        <option value="">Select Wilaya</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->name }}" {{ old('wilaya') == $wilaya->name ? 'selected' : '' }}>
                                {{ $wilaya->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilaya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Delivery Fee (DA)</label>
                    <input type="number" step="0.01" name="tarif" class="form-control @error('tarif') is-invalid @enderror" 
                           value="{{ old('tarif') }}" placeholder="e.g., 500">
                    @error('tarif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Standard delivery fee for this wilaya</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stop Desk Fee (DA)</label>
                    <input type="number" step="0.01" name="stop_desk" class="form-control @error('stop_desk') is-invalid @enderror" 
                           value="{{ old('stop_desk') }}" placeholder="e.g., 200">
                    @error('stop_desk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Fee for delivery to stop desk/relay point</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="annule" class="form-check-input" id="annule" value="1" {{ old('annule') ? 'checked' : '' }}>
                        <label class="form-check-label" for="annule">
                            Deactivate this delivery company
                        </label>
                        <small class="text-muted d-block">If checked, this company won't be available for customers</small>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Delivery Company
                </button>
                <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection