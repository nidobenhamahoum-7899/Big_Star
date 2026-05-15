@extends('layouts.admin')

@section('title', 'Edit Category')
@section('header', 'Edit Category: ' . $category->nom)

@section('content')
<div class="category-edit-container">
    <!-- Edit Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-edit"></i> Edit Category Information</h5>
            <p>Update the category details below</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Category Name <span class="required">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-tag"></i>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                               value="{{ old('nom', $category->nom) }}" required>
                    </div>
                    @error('nom')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="input-icon">
                        <i class="fas fa-align-left"></i>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="5">{{ old('description', $category->description) }}</textarea>
                    </div>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <small class="form-hint">Optional. Provide a brief description of the category.</small>
                </div>
                
                <!-- Category Statistics -->
                <div class="stats-box">
                    <div class="stats-row">
                        <div class="stat">
                            <i class="fas fa-box"></i>
                            <div>
                                <span class="stat-label">Products in this category</span>
                                <span class="stat-number">{{ $category->produits()->count() }}</span>
                            </div>
                        </div>
                        <div class="stat">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <span class="stat-label">Created</span>
                                <span class="stat-value">{{ $category->created_at->format('F d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    @if($category->produits()->count() == 0)
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Delete this category? This action cannot be undone.')">
                                <i class="fas fa-trash-alt"></i> Delete Category
                            </button>
                        </form>
                    @endif
                </div>
            </form>
        </div>
    </div>
    
    <!-- Products in Category Card -->
    <div class="products-card">
        <div class="products-card-header">
            <h5><i class="fas fa-box"></i> Products in this Category</h5>
        </div>
        <div class="products-card-body">
            @if($category->produits()->count() > 0)
                <div class="table-wrapper">
                    <table class="products-table">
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
                                <td data-label="ID">
                                    <span class="product-id">#{{ $product->id }}</span>
                                </td>
                                <td data-label="Product Name">
                                    <div class="product-cell">
                                        @if($product->images->first())
                                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                                 class="product-thumb" alt="{{ $product->nom_produit }}">
                                        @else
                                            <div class="product-thumb-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                        <span>{{ $product->nom_produit }}</span>
                                    </div>
                                </td>
                                <td data-label="Price">
                                    <span class="product-price">{{ number_format($product->prix, 2) }} DA</span>
                                </td>
                                <td data-label="Stock">
                                    @if($product->nb_rest < 5)
                                        <span class="stock-badge low">{{ $product->nb_rest }} left</span>
                                    @else
                                        <span class="stock-badge good">{{ $product->nb_rest }} in stock</span>
                                    @endif
                                </td>
                                <td data-label="Action">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit-product">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($category->produits()->count() > 10)
                    <div class="show-more">
                        <p>Showing first 10 products. Total: <strong>{{ $category->produits()->count() }}</strong> products.</p>
                        <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="view-all-link">
                            View All Products <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
            @else
                <div class="empty-products">
                    <i class="fas fa-box-open fa-3x"></i>
                    <p>No products in this category yet.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-add-product">
                        <i class="fas fa-plus"></i> Add First Product
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --gray: #2A2A2A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
        --success: #4CAF50;
        --warning: #FF9800;
        --danger: #f44336;
        --info: #2196F3;
    }
    
    .category-edit-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* Form Card */
    .form-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
        margin-bottom: 25px;
    }
    
    .form-card-header {
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .form-card-header h5 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-card-header p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .form-card-body {
        padding: 25px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }
    
    .form-label {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    .required {
        color: var(--danger);
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-gray);
        font-size: 14px;
    }
    
    textarea.form-control {
        padding: 10px 15px 10px 40px;
        min-height: 120px;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 15px 10px 40px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 10px;
        color: var(--white);
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--yellow);
        box-shadow: 0 0 8px rgba(255, 215, 0, 0.2);
    }
    
    .form-hint {
        color: var(--text-gray);
        font-size: 11px;
        margin-top: 5px;
    }
    
    .error-message {
        color: var(--danger);
        font-size: 12px;
        margin-top: 5px;
    }
    
    /* Stats Box */
    .stats-box {
        background: rgba(255, 215, 0, 0.03);
        border: 1px solid rgba(255, 215, 0, 0.1);
        border-radius: 12px;
        padding: 15px 20px;
        margin: 20px 0;
    }
    
    .stats-row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .stat {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .stat i {
        width: 35px;
        height: 35px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--yellow);
        font-size: 16px;
    }
    
    .stat-label {
        display: block;
        color: var(--text-gray);
        font-size: 11px;
        margin-bottom: 2px;
    }
    
    .stat-number {
        display: block;
        color: var(--yellow);
        font-size: 20px;
        font-weight: 700;
    }
    
    .stat-value {
        display: block;
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 20px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .btn-save {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-save:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .btn-cancel {
        background: transparent;
        border: 1px solid #333;
        color: var(--text-gray);
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-cancel:hover {
        border-color: var(--yellow);
        color: var(--yellow);
    }
    
    .btn-delete {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid var(--danger);
        color: var(--danger);
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-delete:hover {
        background: var(--danger);
        color: white;
    }
    
    .delete-form {
        margin-left: auto;
    }
    
    /* Products Card */
    .products-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .products-card-header {
        padding: 18px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .products-card-header h5 {
        color: var(--yellow);
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .products-card-body {
        padding: 20px;
    }
    
    /* Products Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    
    .products-table thead th {
        padding: 12px;
        text-align: left;
        color: var(--yellow);
        font-size: 12px;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .products-table tbody td {
        padding: 12px;
        color: var(--white);
        font-size: 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .product-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .product-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .product-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .product-thumb-placeholder {
        width: 40px;
        height: 40px;
        background: var(--black);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .product-price {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .stock-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .stock-badge.good {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .stock-badge.low {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .btn-edit-product {
        background: rgba(33, 150, 243, 0.2);
        border: 1px solid var(--info);
        color: var(--info);
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
    }
    
    .btn-edit-product:hover {
        background: var(--info);
        color: white;
    }
    
    .show-more {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .show-more p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .view-all-link {
        color: var(--yellow);
        text-decoration: none;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .view-all-link:hover {
        opacity: 0.8;
    }
    
    /* Empty Products */
    .empty-products {
        text-align: center;
        padding: 50px;
    }
    
    .empty-products i {
        color: var(--text-gray);
        margin-bottom: 15px;
    }
    
    .empty-products p {
        color: var(--text-gray);
        margin-bottom: 20px;
    }
    
    .btn-add-product {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add-product:hover {
        opacity: 0.9;
        color: var(--black);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-card-header, .form-card-body {
            padding: 18px;
        }
        
        .stats-row {
            flex-direction: column;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-save, .btn-cancel, .btn-delete {
            width: 100%;
            justify-content: center;
        }
        
        .delete-form {
            margin-left: 0;
            width: 100%;
        }
        
        .products-table thead {
            display: none;
        }
        
        .products-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .products-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
        }
        
        .products-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 11px;
        }
        
        .show-more {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
@endsection