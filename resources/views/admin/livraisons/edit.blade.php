@extends('layouts.admin')

@section('title', 'Edit Delivery Company')
@section('header', 'Edit Delivery Company: ' . $livraison->nom_entrprise)

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Delivery Company Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.livraisons.update', $livraison->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Company Name *</label>
                    <input type="text" name="nom_entrprise" class="form-control @error('nom_entrprise') is-invalid @enderror" 
                           value="{{ old('nom_entrprise', $livraison->nom_entrprise) }}" required>
                    @error('nom_entrprise')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Wilaya *</label>
                    <select name="wilaya" class="form-select @error('wilaya') is-invalid @enderror" required>
                        <option value="">Select Wilaya</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->name }}" {{ old('wilaya', $livraison->wilaya) == $wilaya->name ? 'selected' : '' }}>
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
                           value="{{ old('tarif', $livraison->tarif) }}" placeholder="e.g., 500">
                    @error('tarif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Standard delivery fee for this wilaya</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stop Desk Fee (DA)</label>
                    <input type="number" step="0.01" name="stop_desk" class="form-control @error('stop_desk') is-invalid @enderror" 
                           value="{{ old('stop_desk', $livraison->stop_desk) }}" placeholder="e.g., 200">
                    @error('stop_desk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Fee for delivery to stop desk/relay point</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="annule" class="form-check-input" id="annule" value="1" {{ old('annule', $livraison->annule) ? 'checked' : '' }}>
                        <label class="form-check-label" for="annule">
                            Deactivate this delivery company
                        </label>
                        <small class="text-muted d-block">If checked, this company won't be available for customers</small>
                    </div>
                </div>
            </div>
            
            <!-- Company Information -->
            <div class="alert alert-info mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <strong><i class="fas fa-calendar"></i> Created:</strong>
                        {{ $livraison->created_at->format('F d, Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong><i class="fas fa-edit"></i> Last Updated:</strong>
                        {{ $livraison->updated_at->format('F d, Y H:i') }}
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Delivery Company
                </button>
                <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <form action="{{ route('admin.livraisons.destroy', $livraison->id) }}" method="POST" class="d-inline float-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this delivery company?')">
                        <i class="fas fa-trash"></i> Delete Company
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection