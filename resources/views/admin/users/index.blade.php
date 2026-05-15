@extends('layouts.admin')

@section('title', 'Users Management')
@section('header', 'Users')

@section('content')
<div class="users-container">
    <div class="users-header">
        <div class="header-info">
            <h5>All Users</h5>
            <p>Manage your customers and administrators</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalUsers }}</h3>
                <p>Total Users</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $newUsersThisMonth }}</h3>
                <p>New This Month</p>
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $activeUsers }}</h3>
                <p>Active Customers</p>
            </div>
        </div>
    </div>
    
    <!-- Search Bar -->
    <div class="search-card">
        <form method="GET" action="{{ route('admin.users.index') }}" class="search-form">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="search-input" placeholder="Search by name, email or phone..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">Search</button>
                <a href="{{ route('admin.users.index') }}" class="reset-btn">
                    <i class="fas fa-sync-alt"></i> Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Users Table -->
    <div class="users-card">
        <div class="table-wrapper">
            <table class="users-table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Orders</th>
                        <th>Reviews</th>
                        <th>Joined</th>
                        <th>Admin</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td data-label="ID">
                            <span class="user-id">#{{ $user->id }}</span>
                        </td>
                        <td data-label="Avatar">
                            <img src="https://ui-avatars.com/api/?background=FFD700&color=000&name={{ urlencode($user->name) }}" 
                                 class="user-avatar" alt="{{ $user->name }}">
                        </td>
                        <td data-label="Name">
                            <span class="user-name">{{ $user->name }}</span>
                        </td>
                        <td data-label="Email">
                            <span class="user-email">{{ $user->email }}</span>
                        </td>
                        <td data-label="Phone">
                            <span class="user-phone">{{ $user->tel ?? 'N/A' }}</span>
                        </td>
                        <td data-label="Location">
                            @if($user->commune && $user->wilaya)
                                <span class="location-badge">
                                    <i class="fas fa-map-marker-alt"></i> {{ $user->commune->name }}, {{ $user->wilaya->name }}
                                </span>
                            @else
                                <span class="text-muted">Not set</span>
                            @endif
                        </td>
                        <td data-label="Orders">
                            <span class="stat-badge orders">{{ $user->commandes->count() }}</span>
                        </td>
                        <td data-label="Reviews">
                            <span class="stat-badge reviews">{{ $user->stars->count() }}</span>
                        </td>
                        <td data-label="Joined">
                            <span class="join-date">{{ $user->created_at->format('Y-m-d') }}</span>
                        </td>
                        <td data-label="Admin">
                            @if($user->is_admin)
                                <span class="admin-badge yes">Yes</span>
                            @else
                                <span class="admin-badge no">No</span>
                            @endif
                        </td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn-view" title="View User">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit" title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(!$user->is_admin || $user->id != auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this user? This action cannot be undone.')" title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center empty-state">
                                <i class="fas fa-users fa-3x"></i>
                                <p>No users found</p>
                                <a href="{{ route('admin.users.create') }}" class="btn-add">Add First User</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $users->appends(request()->query())->links() }}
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
    
    .users-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .users-header {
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
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-card {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .stat-icon {
        width: 55px;
        height: 55px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon i {
        font-size: 24px;
        color: var(--yellow);
    }
    
    .stat-card.success .stat-icon i {
        color: var(--success);
    }
    
    .stat-card.info .stat-icon i {
        color: var(--info);
    }
    
    .stat-info h3 {
        color: var(--white);
        font-size: 28px;
        font-weight: 800;
        margin: 0;
    }
    
    .stat-info p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 5px 0 0;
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
        gap: 5px;
    }
    
    .reset-btn:hover {
        border-color: var(--yellow);
        color: var(--yellow);
    }
    
    /* Users Card */
    .users-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    /* Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }
    
    .users-table thead th {
        padding: 15px;
        text-align: left;
        color: var(--yellow);
        font-size: 13px;
        font-weight: 600;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .users-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: background 0.2s;
    }
    
    .users-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .users-table tbody td {
        padding: 12px 15px;
        color: var(--white);
        font-size: 13px;
        vertical-align: middle;
    }
    
    .user-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .user-name {
        font-weight: 600;
        color: var(--white);
    }
    
    .user-email {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .user-phone {
        font-family: monospace;
        font-size: 13px;
    }
    
    .location-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: var(--text-gray);
    }
    
    .location-badge i {
        font-size: 10px;
        color: var(--yellow);
    }
    
    .stat-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .stat-badge.orders {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .stat-badge.reviews {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
    }
    
    .join-date {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .admin-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .admin-badge.yes {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .admin-badge.no {
        background: rgba(158, 158, 158, 0.2);
        color: #9E9E9E;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-view, .btn-edit, .btn-delete {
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
    
    .btn-view {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .btn-view:hover {
        background: var(--info);
        color: white;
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
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
    }
    
    @media (max-width: 768px) {
        .users-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .btn-add {
            width: 100%;
            justify-content: center;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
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
        
        .users-table thead {
            display: none;
        }
        
        .users-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .users-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .users-table tbody td::before {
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
<script>
    $(document).ready(function() {
        // Initialize any tooltips if needed
        $('[title]').tooltip();
    });
</script>
@endpush