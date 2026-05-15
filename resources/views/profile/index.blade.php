@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="profile-page">
    <div class="row">
        <!-- Profile Sidebar -->
        <div class="col-md-3">
            <div class="profile-sidebar">
                <div class="sidebar-header text-center">
                    <i class="fas fa-user-circle fa-4x profile-avatar"></i>
                    <h5>{{ Auth::user()->name }}</h5>
                    <p class="user-email">{{ Auth::user()->email }}</p>
                    <p class="user-phone">{{ Auth::user()->tel ?? 'No phone number' }}</p>
                    <hr class="divider">
                    <div class="stats-row">
                        <div class="stat-item">
                            <h6>{{ $ordersCount ?? 0 }}</h6>
                            <small>Orders</small>
                        </div>
                        <div class="stat-item">
                            <h6>{{ $reviewsCount ?? 0 }}</h6>
                            <small>Reviews</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="profile-nav">
                <a href="{{ route('profile.index') }}" class="nav-item active">
                    <i class="fas fa-id-card"></i> Profile Information
                </a>
                <a href="{{ route('orders.index') }}" class="nav-item">
                    <i class="fas fa-box"></i> My Orders
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-md-9">
            <!-- Profile Information -->
            <div class="profile-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-user-edit"></i> Profile Information</h5>
                </div>
                <div class="card-body-custom">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tel" class="form-label">Phone Number</label>
                                <div class="input-icon">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" class="form-control @error('tel') is-invalid @enderror" 
                                           id="tel" name="tel" value="{{ old('tel', $user->tel) }}" required>
                                </div>
                                @error('tel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="wilaya_id" class="form-label">Wilaya</label>
                                <div class="input-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select class="form-select @error('wilaya_id') is-invalid @enderror" 
                                            id="wilaya_id" name="wilaya_id">
                                        <option value="">Select Wilaya</option>
                                        @foreach($wilayas as $wilaya)
                                            <option value="{{ $wilaya->id }}" {{ old('wilaya_id', $user->wilaya_id) == $wilaya->id ? 'selected' : '' }}>
                                                {{ $wilaya->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('wilaya_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label for="commune_id" class="form-label">Commune</label>
                                <div class="input-icon">
                                    <i class="fas fa-city"></i>
                                    <select class="form-select @error('commune_id') is-invalid @enderror" 
                                            id="commune_id" name="commune_id">
                                        <option value="">Select Commune</option>
                                        @if($user->commune)
                                            <option value="{{ $user->commune->id }}" selected>{{ $user->commune->name }}</option>
                                        @endif
                                    </select>
                                </div>
                                @error('commune_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="profile-card mt-4">
                <div class="card-header-custom">
                    <h5><i class="fas fa-key"></i> Change Password</h5>
                </div>
                <div class="card-body-custom">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" name="current_password" required>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <div class="input-icon">
                                    <i class="fas fa-key"></i>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                <div class="input-icon">
                                    <i class="fas fa-check-circle"></i>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-password">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
    }
    
    .profile-page {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Profile Sidebar */
    .profile-sidebar {
        background: var(--dark-gray);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .profile-avatar {
        color: var(--yellow);
        margin-bottom: 15px;
    }
    
    .sidebar-header h5 {
        color: var(--white);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .user-email, .user-phone {
        color: var(--text-gray);
        font-size: 13px;
        margin-bottom: 5px;
    }
    
    .divider {
        background: rgba(255, 215, 0, 0.1);
        margin: 15px 0;
    }
    
    .stats-row {
        display: flex;
        justify-content: space-around;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-item h6 {
        color: var(--yellow);
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-item small {
        color: var(--text-gray);
        font-size: 11px;
    }
    
    /* Profile Navigation */
    .profile-nav {
        background: var(--dark-gray);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: var(--text-gray);
        text-decoration: none;
        transition: all 0.2s;
        width: 100%;
        background: transparent;
        border: none;
        font-size: 14px;
        font-weight: 500;
    }
    
    .nav-item i {
        width: 20px;
    }
    
    .nav-item:hover {
        background: rgba(255, 215, 0, 0.1);
        color: var(--yellow);
    }
    
    .nav-item.active {
        background: rgba(255, 215, 0, 0.15);
        color: var(--yellow);
        border-left: 3px solid var(--yellow);
    }
    
    .nav-item.logout {
        color: #f44336;
        cursor: pointer;
    }
    
    .nav-item.logout:hover {
        background: rgba(244, 67, 54, 0.1);
        color: #f44336;
    }
    
    /* Profile Cards */
    .profile-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .card-header-custom {
        padding: 18px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .card-header-custom h5 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .card-body-custom {
        padding: 25px;
    }
    
    /* Form Styles */
    .form-label {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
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
    
    .form-control, .form-select {
        width: 100%;
        padding: 10px 15px 10px 40px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 10px;
        color: var(--white);
        font-size: 14px;
    }
    
    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: var(--yellow);
        box-shadow: 0 0 8px rgba(255, 215, 0, 0.2);
    }
    
    .invalid-feedback {
        color: #f44336;
        font-size: 12px;
        margin-top: 5px;
    }
    
    /* Buttons */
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
    
    .btn-password {
        background: transparent;
        border: 2px solid var(--yellow);
        color: var(--yellow);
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
    
    .btn-password:hover {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border-color: transparent;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .card-header-custom, .card-body-custom {
            padding: 18px;
        }
        
        .btn-save, .btn-password {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Load communes when wilaya changes
    $('#wilaya_id').on('change', function() {
        var wilayaId = $(this).val();
        if (wilayaId) {
            $.ajax({
                url: '/api/communes/' + wilayaId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#commune_id').empty();
                    $('#commune_id').append('<option value="">Select Commune</option>');
                    $.each(data, function(key, value) {
                        $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                },
                error: function() {
                    console.log('Error loading communes');
                }
            });
        } else {
            $('#commune_id').empty();
            $('#commune_id').append('<option value="">Select Commune</option>');
        }
    });
</script>
@endpush