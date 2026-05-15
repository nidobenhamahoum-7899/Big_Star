@extends('layouts.admin')

@section('title', 'Edit Category')
@section('header', 'Edit Category: ' . $category->nom)

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Category Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                           value="{{ old('nom', $category->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="5">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Optional. Provide a brief description of the category.</small>
                </div>
            </div>
            
            <!-- Category Statistics -->
            <div class="alert alert-info mt-3">
                <div class="row">
                    <div class="col-md-6">
                        <strong><i class="fas fa-box"></i> Products in this category:</strong>
                        <span class="badge bg-primary">{{ $category->produits()->count() }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong><i class="fas fa-calendar"></i> Created:</strong>
                        {{ $category->created_at->format('F d, Y') }}
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                @if($category->produits()->count() == 0)
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline float-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this category? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete Category
                        </button>
                    </form>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Products in this category -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Products in this Category</h5>
    </div>
    <div class="card-body">
        @if($category->produits()->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->produits()->limit(10)->get() as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->nom_produit }}</td>
                            <td>{{ number_format($product->prix, 2) }} DA</td>
                            <td>{{ $product->nb_rest }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-info">
                                    Edit Product
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($category->produits()->count() > 10)
                <p class="text-muted">Showing first 10 products. Total: {{ $category->produits()->count() }} products.</p>
            @endif
        @else
            <p class="text-muted text-center">No products in this category yet.</p>
            <div class="text-center">
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
        @endif
    </div>
</div>
@endsection