@extends('layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit User: ' . $user->name)

@section('content')
<div class="user-form-container">
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-user-edit"></i> Edit User Information</h5>
            <p>Update user details below</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" id="userForm">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" placeholder="Enter full name" required>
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
                                   value="{{ old('email', $user->email) }}" placeholder="Enter email address" required>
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
                                   value="{{ old('tel', $user->tel) }}" placeholder="Enter phone number">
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
                                <option value="0" {{ $user->is_admin == 0 ? 'selected' : '' }}>Regular User</option>
                                <option value="1" {{ $user->is_admin == 1 ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-icon">
                            <i class="fas fa-key"></i>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Leave blank to keep current">
                        </div>
                        <small class="form-hint">Leave blank to keep current password</small>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-icon">
                            <i class="fas fa-check-circle"></i>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   placeholder="Confirm new password">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Wilaya</label>
                        <div class="input-icon">
                            <i class="fas fa-map-marker-alt"></i>
                            <select name="wilaya_id" class="form-control" id="wilaya_id">
                                <option value="">Select Wilaya</option>
                                @foreach($wilayas as $wilaya)
                                    <option value="{{ $wilaya->id }}" {{ old('wilaya_id', $user->wilaya_id) == $wilaya->id ? 'selected' : '' }}>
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
                                @if($user->commune)
                                    <option value="{{ $user->commune->id }}" selected>{{ $user->commune->name }}</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- User Info Box -->
                <div class="info-box">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-calendar-alt"></i> Member Since:</span>
                        <span class="info-value">{{ $user->created_at->format('F d, Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-edit"></i> Last Updated:</span>
                        <span class="info-value">{{ $user->updated_at->format('F d, Y H:i') }}</span>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Update User
                    </button>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn-view">
                        <i class="fas fa-eye"></i> View Profile
                    </a>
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
        --info: #2196F3;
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
    
    .form-hint {
        color: var(--text-gray);
        font-size: 11px;
        margin-top: 4px;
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
    
    /* Info Box */
    .info-box {
        background: rgba(255, 215, 0, 0.03);
        border: 1px solid rgba(255, 215, 0, 0.1);
        border-radius: 12px;
        padding: 15px 20px;
        margin: 20px 0;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .info-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .info-label {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .info-label i {
        color: var(--yellow);
        margin-right: 5px;
    }
    
    .info-value {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
        flex-wrap: wrap;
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
    
    .btn-view {
        background: rgba(33, 150, 243, 0.2);
        border: 1px solid var(--info);
        color: var(--info);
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
    
    .btn-view:hover {
        background: var(--info);
        color: white;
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-card-header, .form-card-body {
            padding: 18px;
        }
        
        .info-box {
            flex-direction: column;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-save, .btn-view, .btn-cancel {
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
    
    // Password confirmation validation (only when password is filled)
    $('#password').on('input', function() {
        var password = $(this).val();
        var confirmField = $('#password_confirmation');
        
        if (password.length > 0) {
            confirmField.prop('required', true);
        } else {
            confirmField.prop('required', false);
            confirmField.css('border-color', '#333');
        }
    });
    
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