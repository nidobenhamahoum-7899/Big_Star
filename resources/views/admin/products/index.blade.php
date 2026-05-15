@extends('layouts.admin')

@section('title', 'Products Management')
@section('header', 'Products')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Product List</h5>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="productsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price (DA)</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     width="50" height="50" style="object-fit: cover;">
                            @else
                                <i class="fas fa-image fa-2x text-muted"></i>
                            @endif
                        </td>
                        <td>{{ $product->nom_produit }}</td>
                        <td>{{ $product->categorie->nom ?? 'N/A' }}</td>
                        <td>{{ number_format($product->prix, 2) }}</td>
                        <td>
                            @if($product->nb_rest < 5)
                                <span class="badge bg-danger">{{ $product->nb_rest }}</span>
                            @elseif($product->nb_rest < 10)
                                <span class="badge bg-warning">{{ $product->nb_rest }}</span>
                            @else
                                <span class="badge bg-success">{{ $product->nb_rest }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            pageLength: 10,
            ordering: true
        });
    });
</script>
@endpush