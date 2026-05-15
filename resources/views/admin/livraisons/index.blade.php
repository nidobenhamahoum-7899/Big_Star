@extends('layouts.admin')

@section('title', 'Delivery Companies Management')
@section('header', 'Delivery Companies')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Delivery Companies</h5>
            <a href="{{ route('admin.livraisons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Delivery Company
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-md-12">
                <form method="GET" action="{{ route('admin.livraisons.index') }}" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Search by Company Name</label>
                        <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Filter by Wilaya</label>
                        <select name="wilaya" class="form-select">
                            <option value="">All Wilayas</option>
                            @foreach($wilayas as $wilaya)
                                <option value="{{ $wilaya->name }}" {{ request('wilaya') == $wilaya->name ? 'selected' : '' }}>
                                    {{ $wilaya->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Delivery Companies Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Company Name</th>
                        <th>Wilaya</th>
                        <th>Delivery Fee (DA)</th>
                        <th>Stop Desk (DA)</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livraisons as $livraison)
                    <tr>
                        <td>{{ $livraison->id }}</td>
                        <td>
                            <strong>{{ $livraison->nom_entrprise }}</strong>
                        </td>
                        <td>{{ $livraison->wilaya }}</td>
                        <td>
                            @if($livraison->tarif)
                                {{ number_format($livraison->tarif, 2) }} DA
                            @else
                                <span class="text-muted">Not set</span>
                            @endif
                        </td>
                        <td>
                            @if($livraison->stop_desk)
                                {{ number_format($livraison->stop_desk, 2) }} DA
                            @else
                                <span class="text-muted">Not set</span>
                            @endif
                        </td>
                        <td>
                            @if($livraison->annule == 0)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Deactivated</span>
                            @endif
                        </td>
                        <td>{{ $livraison->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('admin.livraisons.edit', $livraison->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.livraisons.destroy', $livraison->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this delivery company?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                            <form action="{{ route('admin.livraisons.toggle-status', $livraison->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('POST')
                                @if($livraison->annule == 0)
                                    <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Deactivate this delivery company?')">
                                        <i class="fas fa-ban"></i> Deactivate
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Activate this delivery company?')">
                                        <i class="fas fa-check"></i> Activate
                                    </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No delivery companies found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $livraisons->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection