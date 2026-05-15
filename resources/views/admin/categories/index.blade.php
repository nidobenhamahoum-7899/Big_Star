@extends('layouts.admin')

@section('title', 'Categories Management')
@section('header', 'Categories')

@section('content')
<div class="categories-container">
    <div class="categories-header">
        <div class="header-info">
            <h5>All Categories</h5>
            <p>Manage your product categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Add New Category
        </a>
    </div>
    
    <!-- Search Card -->
    <div class="search-card">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="search-form">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="search-input" placeholder="Search by category name..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">Search</button>
                <a href="{{ route('admin.categories.index') }}" class="reset-btn">
                    <i class="fas fa-sync-alt"></i> Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Categories Table -->
    <div class="categories-card">
        <div class="table-wrapper">
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td data-label="ID">
                            <span class="category-id">#{{ $category->id }}</span>
                        </td>
                        <td data-label="Name">
                            <span class="category-name">{{ $category->nom }}</span>
                        </td>
                        <td data-label="Description">
                            <span class="category-desc">{{ Str::limit($category->description, 80) ?: 'No description' }}</span>
                        </td>
                        <td data-label="Products">
                            <span class="product-count-badge">{{ $category->produits_count ?? $category->produits()->count() }} products</span>
                        </td>
                        <td data-label="Created">
                            <span class="created-date">{{ $category->created_at->format('Y-m-d') }}</span>
                        </td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-edit" title="Edit Category">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(($category->produits_count ?? $category->produits()->count()) == 0)
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this category? This action cannot be undone.')" title="Delete Category">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn-delete disabled" disabled title="Cannot delete category with products">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="fas fa-tags fa-3x"></i>
                            <p>No categories found</p>
                            <a href="{{ route('admin.categories.create') }}" class="btn-add">Add First Category</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $categories->appends(request()->query())->links() }}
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
    
    .categories-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .categories-header {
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
    
    /* Search Card */
    .search-card {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .search-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .search-wrapper i {
        color: var(--text-gray);
        font-size: 18px;
    }
    
    .search-input {
        flex: 1;
        padding: 10px 15px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 10px;
        color: var(--white);
        font-size: 14px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .search-btn {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .reset-btn {
        background: transparent;
        border: 1px solid #333;
        color: var(--text-gray);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .reset-btn:hover {
        border-color: var(--yellow);
        color: var(--yellow);
    }
    
    /* Categories Card */
    .categories-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    /* Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .categories-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .categories-table thead th {
        padding: 15px;
        text-align: left;
        color: var(--yellow);
        font-size: 13px;
        font-weight: 600;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .categories-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: background 0.2s;
    }
    
    .categories-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .categories-table tbody td {
        padding: 12px 15px;
        color: var(--white);
        font-size: 13px;
        vertical-align: middle;
    }
    
    .category-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .category-name {
        font-weight: 600;
        color: var(--white);
    }
    
    .category-desc {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .product-count-badge {
        display: inline-block;
        padding: 4px 10px;
        background: rgba(33, 150, 243, 0.2);
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: var(--info);
    }
    
    .created-date {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-edit, .btn-delete {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }
    
    .btn-edit {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
    }
    
    .btn-edit:hover {
        background: var(--warning);
        color: var(--black);
    }
    
    .btn-delete {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .btn-delete:hover {
        background: var(--danger);
        color: white;
    }
    
    .btn-delete.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .btn-delete.disabled:hover {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .delete-form {
        display: inline-block;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px !important;
    }
    
    .empty-state i {
        color: var(--text-gray);
        margin-bottom: 15px;
    }
    
    .empty-state p {
        color: var(--text-gray);
        margin-bottom: 20px;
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
        .categories-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .btn-add {
            width: 100%;
            justify-content: center;
        }
        
        .search-wrapper {
            flex-direction: column;
        }
        
        .search-input {
            width: 100%;
        }
        
        .search-btn, .reset-btn {
            width: 100%;
            justify-content: center;
        }
        
        .categories-table thead {
            display: none;
        }
        
        .categories-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .categories-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
        }
        
        .categories-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 11px;
        }
        
        .action-buttons {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endsection