@extends('layouts.admin')

@section('title', 'Add User')
@section('header', 'Add New User')

@section('content')
<div class="user-form-container">
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-user-plus"></i> Create New User</h5>
            <p>Fill in the details below to add a new user</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.users.store') }}" method="POST" id="userForm">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" placeholder="Enter full name" required>
                        </div>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" placeholder="Enter email address" required>
                        </div>
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <div class="input-icon">
                            <i class="fas fa-phone"></i>
                            <input type="tel" name="tel" class="form-control @error('tel') is-invalid @enderror" 
                                   value="{{ old('tel') }}" placeholder="Enter phone number">
                        </div>
                        @error('tel')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Admin Status</label>
                        <div class="input-icon">
                            <i class="fas fa-shield-alt"></i>
                            <select name="is_admin" class="form-control">
                                <option value="0">Regular User</option>
                                <option value="1">Administrator</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Enter password" required>
                        </div>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Confirm Password <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-check-circle"></i>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   placeholder="Confirm password" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Wilaya</label>
                        <div class="input-icon">
                            <i class="fas fa-map-marker-alt"></i>
                            <select name="wilaya_id" class="form-control" id="wilaya_id">
                                <option value="">Select Wilaya</option>
                                @foreach($wilayas as $wilaya)
                                    <option value="{{ $wilaya->id }}" {{ old('wilaya_id') == $wilaya->id ? 'selected' : '' }}>
                                        {{ $wilaya->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Commune</label>
                        <div class="input-icon">
                            <i class="fas fa-city"></i>
                            <select name="commune_id" class="form-control" id="commune_id">
                                <option value="">Select Commune</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Create User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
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
        --error: #f44336;
    }
    
    .user-form-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .form-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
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
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-label {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    .required {
        color: var(--error);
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
    
    select.form-control {
        padding: 10px 15px 10px 40px;
        cursor: pointer;
    }
    
    select.form-control option {
        background: var(--black);
        color: var(--white);
    }
    
    .error-message {
        color: var(--error);
        font-size: 12px;
        margin-top: 5px;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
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
    
    /* Password strength indicator */
    .password-strength {
        margin-top: 8px;
    }
    
    .strength-bar {
        height: 4px;
        background: #333;
        border-radius: 2px;
        margin-top: 5px;
        transition: all 0.3s;
    }
    
    .strength-text {
        font-size: 11px;
        color: var(--text-gray);
    }
    
    .strength-bar.weak {
        width: 25%;
        background: var(--error);
    }
    
    .strength-bar.medium {
        width: 50%;
        background: var(--warning);
    }
    
    .strength-bar.strong {
        width: 75%;
        background: var(--info);
    }
    
    .strength-bar.very-strong {
        width: 100%;
        background: var(--success);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-card-header, .form-card-body {
            padding: 18px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-save, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Load communes when wilaya changes
    $('#wilaya_id').on('change', function() {
        var wilayaId = $(this).val();
        if (wilayaId) {
            $.ajax({
                url: '/api/communes/' + wilayaId,
                type: 'GET',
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
            $('#commune_id').empty().append('<option value="">Select Commune</option>');
        }
    });
    
    // Password strength checker
    $('#password').on('input', function() {
        var password = $(this).val();
        var strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]+/)) strength++;
        if (password.match(/[A-Z]+/)) strength++;
        if (password.match(/[0-9]+/)) strength++;
        if (password.match(/[$@#&!]+/)) strength++;
        
        var strengthBar = $('.strength-bar');
        var strengthText = $('.strength-text');
        
        if (strength <= 2) {
            strengthBar.removeClass().addClass('strength-bar weak');
            strengthText.text('Weak password');
        } else if (strength == 3) {
            strengthBar.removeClass().addClass('strength-bar medium');
            strengthText.text('Medium password');
        } else if (strength == 4) {
            strengthBar.removeClass().addClass('strength-bar strong');
            strengthText.text('Strong password');
        } else if (strength >= 5) {
            strengthBar.removeClass().addClass('strength-bar very-strong');
            strengthText.text('Very strong password');
        } else {
            strengthBar.removeClass().addClass('strength-bar');
            strengthText.text('');
        }
    });
    
    // Confirm password validation
    $('#password_confirmation').on('input', function() {
        var password = $('#password').val();
        var confirm = $(this).val();
        
        if (password !== confirm) {
            $(this).css('border-color', 'var(--error)');
        } else {
            $(this).css('border-color', '#333');
        }
    });
</script>
@endsection