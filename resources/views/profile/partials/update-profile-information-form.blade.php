<section class="profile-section">
    <header class="section-header">
        <h2>Profile Information</h2>
        <p>Update your account's profile information and email address.</p>
        <div class="header-line"></div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name">Full Name</label>
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input id="name" name="name" type="text" class="form-input" 
                       value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            </div>
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input id="email" name="email" type="email" class="form-input" 
                       value="{{ old('email', $user->email) }}" required autocomplete="username">
            </div>
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verification-box">
                    <p>
                        Your email address is unverified.
                        <button form="send-verification" class="verify-btn">
                            Click here to re-send the verification email.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="success-message">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="save-btn">
                <i class="fas fa-save"></i> Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <div class="saved-message">
                    <i class="fas fa-check-circle"></i> Saved successfully!
                </div>
            @endif
        </div>
    </form>
</section>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
        --error: #f44336;
        --success: #4CAF50;
    }
    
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
    
    /* Form Styles */
    .profile-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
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
        color: var(--error);
        font-size: 12px;
        margin-top: 5px;
    }
    
    /* Verification Box */
    .verification-box {
        background: rgba(255, 215, 0, 0.05);
        border: 1px solid rgba(255, 215, 0, 0.2);
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
    }
    
    .verification-box p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .verify-btn {
        background: none;
        border: none;
        color: var(--yellow);
        text-decoration: underline;
        cursor: pointer;
        font-size: 13px;
        padding: 0;
        margin-left: 5px;
    }
    
    .verify-btn:hover {
        opacity: 0.8;
    }
    
    .success-message {
        color: var(--success);
        font-size: 13px;
        margin-top: 10px !important;
    }
    
    /* Form Actions */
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
        color: var(--success);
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-section {
            padding: 20px;
        }
        
        .section-header h2 {
            font-size: 20px;
        }
        
        .form-actions {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<script>
    // Auto-hide saved message
    setTimeout(function() {
        const savedMessage = document.querySelector('.saved-message');
        if (savedMessage) {
            setTimeout(() => {
                savedMessage.style.display = 'none';
            }, 2000);
        }
    }, 500);
</script>