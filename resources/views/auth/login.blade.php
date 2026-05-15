<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Big Star Classic</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0A0A0A 0%, #1A1A1A 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        /* Login Container - Full Width Fix */
        .login-container {
            width: 100%;
            max-width: 550px;
            margin: 0 auto;
        }
        
        /* Login Card */
        .login-card {
            background: #1A1A1A;
            border-radius: 24px;
            padding: 40px;
            border: 1px solid rgba(255, 215, 0, 0.15);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }
        
        /* Logo Section */
        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.15), rgba(255, 140, 0, 0.08));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .logo-icon i {
            font-size: 35px;
            color: #FFD700;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700, #FF8C00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .logo-subtitle {
            color: #B0B0B0;
            font-size: 14px;
            margin-top: 5px;
        }
        
        /* Form Title */
        .form-title {
            color: #FFFFFF;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .form-subtitle {
            color: #B0B0B0;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-label i {
            margin-right: 8px;
            color: #FFD700;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #B0B0B0;
            font-size: 16px;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            background: #0A0A0A;
            border: 1px solid #333;
            border-radius: 12px;
            color: #FFFFFF;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        }
        
        .form-input.error {
            border-color: #f44336;
        }
        
        /* Error Messages */
        .error-message {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .error-message i {
            font-size: 12px;
        }
        
        /* Session Status */
        .session-status {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4CAF50;
            color: #4CAF50;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #FFD700;
            cursor: pointer;
            margin: 0;
        }
        
        .checkbox-wrapper label {
            color: #B0B0B0;
            font-size: 14px;
            cursor: pointer;
        }
        
        /* Login Button */
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #FFD700, #FF8C00);
            color: #0A0A0A;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .login-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        /* Forgot Password Link */
        .forgot-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .forgot-link a {
            color: #FFD700;
            text-decoration: none;
            font-size: 14px;
            transition: opacity 0.2s;
        }
        
        .forgot-link a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
        
        /* Register Section */
        .register-section {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #333;
        }
        
        .register-section p {
            color: #B0B0B0;
            font-size: 14px;
        }
        
        .register-link {
            color: #FFD700;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: opacity 0.2s;
        }
        
        .register-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                max-width: 100%;
            }
            
            .login-card {
                padding: 25px;
            }
            
            .form-title {
                font-size: 24px;
            }
            
            .logo-icon {
                width: 60px;
                height: 60px;
            }
            
            .logo-icon i {
                font-size: 30px;
            }
            
            .logo-text {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="logo-text">BIG STAR</div>
                <div class="logo-subtitle">Classic Your Store</div>
            </div>
            
            <!-- Session Status -->
            @if(session('status'))
                <div class="session-status">
                    <i class="fas fa-check-circle"></i>
                    {{ session('status') }}
                </div>
            @endif
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <h2 class="form-title">Welcome Back</h2>
                <p class="form-subtitle">Sign in to continue shopping</p>
                
                <!-- Email Address -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" class="form-input @error('email') error @enderror" 
                               value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-input @error('password') error @enderror" required>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Remember Me -->
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember_me">
                    <label for="remember_me">Remember me</label>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
                
                <!-- Forgot Password Link -->
                @if (Route::has('password.request'))
                    <div class="forgot-link">
                        <a href="{{ route('password.request') }}">
                            <i class="fas fa-question-circle"></i> Forgot your password?
                        </a>
                    </div>
                @endif
                
                <!-- Register Link -->
                <div class="register-section">
                    <p>Don't have an account?
                        <a href="{{ route('register') }}" class="register-link">
                            Create Account <i class="fas fa-arrow-right"></i>
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>