@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <h1>My Profile</h1>
        <div class="header-line"></div>
        <p class="header-subtitle">Manage your account settings and preferences</p>
    </div>
    
    <div class="profile-content">
        <!-- Profile Information -->
        <div class="profile-card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-user-circle"></i> Profile Information
                </h3>
                <p>Update your account's profile information and email address.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
        
        <!-- Update Password -->
        <div class="profile-card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-key"></i> Update Password
                </h3>
                <p>Ensure your account is using a long, random password to stay secure.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>
        
        <!-- Delete Account -->
        <div class="profile-card danger-card">
            <div class="card-header">
                <h3>
                    <i class="fas fa-trash-alt"></i> Delete Account
                </h3>
                <p>Once your account is deleted, all of its resources and data will be permanently deleted.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
        --error: #f44336;
        --error-dark: #d32f2f;
    }
    
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 0;
    }
    
    /* Header */
    .profile-header {
        margin-bottom: 30px;
    }
    
    .profile-header h1 {
        color: var(--white);
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
    }
    
    .header-line {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
        margin-bottom: 15px;
    }
    
    .header-subtitle {
        color: var(--text-gray);
        font-size: 14px;
    }
    
    /* Profile Content */
    .profile-content {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    
    /* Profile Cards */
    .profile-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .profile-card .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .profile-card .card-header h3 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .profile-card .card-header p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .profile-card .card-body {
        padding: 25px;
    }
    
    /* Danger Card */
    .danger-card {
        border-color: rgba(244, 67, 54, 0.3);
    }
    
    .danger-card .card-header {
        border-bottom-color: rgba(244, 67, 54, 0.2);
        background: rgba(244, 67, 54, 0.05);
    }
    
    .danger-card .card-header h3 {
        color: var(--error);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            padding: 15px;
        }
        
        .profile-header h1 {
            font-size: 26px;
        }
        
        .profile-card .card-header {
            padding: 15px 20px;
        }
        
        .profile-card .card-body {
            padding: 20px;
        }
    }
</style>
@endsection