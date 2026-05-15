<section class="profile-section">
    <header class="section-header">
        <h2>Update Password</h2>
        <p>Ensure your account is using a long, random password to stay secure.</p>
        <div class="header-line"></div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="current_password">Current Password</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input id="current_password" name="current_password" type="password" class="form-input" autocomplete="current-password">
            </div>
            @error('current_password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <div class="input-wrapper">
                <i class="fas fa-key"></i>
                <input id="password" name="password" type="password" class="form-input" autocomplete="new-password">
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <div class="input-wrapper">
                <i class="fas fa-check-circle"></i>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password">
            </div>
            @error('password_confirmation')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="save-btn">
                <i class="fas fa-key"></i> Update Password
            </button>

            @if (session('status') === 'password-updated')
                <div class="saved-message">
                    <i class="fas fa-check-circle"></i> Password updated!
                </div>
            @endif
        </div>
    </form>
</section>

<style>
    /* Same styles as above - already defined in the profile section */
    .profile-section {
        background: var(--dark-gray);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .section-header {
        margin-bottom: 25px;
    }
    
    .section-header h2 {
        color: var(--yellow);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .section-header p {
        color: var(--text-gray);
        font-size: 14px;
        margin-bottom: 12px;
    }
    
    .header-line {
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }
    
    .form-group label {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .input-wrapper i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-gray);
        font-size: 16px;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 12px;
        color: var(--white);
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: var(--yellow);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
    }
    
    .error-message {
        color: #f44336;
        font-size: 12px;
        margin-top: 5px;
    }
    
    .form-actions {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 10px;
    }
    
    .save-btn {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .save-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .saved-message {
        color: #4CAF50;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        animation: fadeInOut 2s ease;
    }
    
    @keyframes fadeInOut {
        0% { opacity: 0; }
        20% { opacity: 1; }
        80% { opacity: 1; }
        100% { opacity: 0; }
    }
    
    @media (max-width: 768px) {
        .profile-section {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>