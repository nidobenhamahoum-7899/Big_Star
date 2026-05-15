@extends('layouts.admin')

@section('title', 'Products Management')
@section('header', 'Products')

@section('content')
<div class="products-container">
    <div class="products-header">
        <div class="header-info">
            <h5>Product List</h5>
            <p>Manage all your products from here</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
    
    <div class="products-card">
        <div class="table-wrapper">
            <table class="products-table" id="productsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price (DA)</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td data-label="ID">
                            <span class="product-id">#{{ $product->id }}</span>
                        </td>
                        <td data-label="Image">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     class="product-image" alt="{{ $product->nom_produit }}">
                            @else
                                <div class="no-image">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td data-label="Product Name">
                            <span class="product-name">{{ $product->nom_produit }}</span>
                        </td>
                        <td data-label="Category">
                            <span class="category-badge">{{ $product->categorie->nom ?? 'N/A' }}</span>
                        </td>
                        <td data-label="Price">
                            <span class="product-price">{{ number_format($product->prix, 2) }} DA</span>
                        </td>
                        <td data-label="Stock">
                            @if($product->nb_rest < 5)
                                <span class="stock-badge stock-danger">{{ $product->nb_rest }} left</span>
                            @elseif($product->nb_rest < 10)
                                <span class="stock-badge stock-warning">{{ $product->nb_rest }} left</span>
                            @else
                                <span class="stock-badge stock-success">{{ $product->nb_rest }} in stock</span>
                            @endif
                        </td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this product? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="pagination-wrapper">
            {{ $products->links() }}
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
    
    .products-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .header-info h5 {
        color: var(--yellow);
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 5px 0;
    }
    
    .header-info p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .btn-add {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    
    .btn-add:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: var(--black);
    }
    
    /* Products Card */
    .products-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    /* Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .products-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .products-table thead th {
        padding: 15px 15px;
        text-align: left;
        color: var(--yellow);
        font-size: 13px;
        font-weight: 600;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .products-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: background 0.2s;
    }
    
    .products-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .products-table tbody td {
        padding: 12px 15px;
        color: var(--white);
        font-size: 13px;
        vertical-align: middle;
    }
    
    /* Product Image */
    .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 10px;
    }
    
    .no-image {
        width: 50px;
        height: 50px;
        background: var(--black);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .product-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .product-name {
        font-weight: 500;
        color: var(--white);
    }
    
    .category-badge {
        display: inline-block;
        padding: 4px 10px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 20px;
        font-size: 12px;
        color: var(--yellow);
    }
    
    .product-price {
        color: var(--yellow);
        font-weight: 600;
    }
    
    /* Stock Badges */
    .stock-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .stock-success {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .stock-warning {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
    }
    
    .stock-danger {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-edit {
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
    
    .btn-edit:hover {
        background: var(--info);
        color: white;
    }
    
    .btn-delete {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid var(--danger);
        color: var(--danger);
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
    }
    
    .btn-delete:hover {
        background: var(--danger);
        color: white;
    }
    
    .delete-form {
        display: inline-block;
    }
    
    /* Pagination */
    .pagination-wrapper {
        padding: 20px;
        display: flex;
        justify-content: center;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .pagination {
        --bs-pagination-color: var(--white);
        --bs-pagination-bg: var(--dark-gray);
        --bs-pagination-border-color: var(--gray);
        --bs-pagination-hover-color: var(--black);
        --bs-pagination-hover-bg: var(--yellow);
        --bs-pagination-hover-border-color: var(--yellow);
        --bs-pagination-focus-color: var(--black);
        --bs-pagination-focus-bg: var(--yellow);
        --bs-pagination-active-color: var(--black);
        --bs-pagination-active-bg: var(--yellow);
        --bs-pagination-active-border-color: var(--yellow);
        --bs-pagination-disabled-color: #666;
        --bs-pagination-disabled-bg: var(--dark-gray);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .products-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .btn-add {
            width: 100%;
            justify-content: center;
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
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .products-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 12px;
        }
        
        .action-buttons {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            pageLength: 10,
            ordering: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            dom: '<"datatable-top"lf>rt<"datatable-bottom"ip>',
            responsive: true
        });
    });
</script>
@endpush