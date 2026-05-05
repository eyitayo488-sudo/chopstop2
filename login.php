<?php
// =============================================
// FILE: login.php
// PURPOSE: Customer login page
// Users enter email/password, sent to api/auth.php for verification
// If correct, redirected to home.php; if wrong, shows error
// =============================================

session_start();

// If user is already logged in, send them to home page
if(isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Chopstop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        /* Reset */
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff8f4;
            min-height: 100vh;
            display: flex;
        }

        /* ========== LEFT COLUMN - EDITORIAL IMAGE ========== */
        .hero-section {
            flex: 1;
            position: relative;
            background: linear-gradient(135deg, #1f1b16 0%, #35302a 100%);
            display: none;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .hero-section { display: block; }
        }

        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.85;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(31,27,22,0.9) 0%, rgba(31,27,22,0.2) 100%);
        }

        .hero-content {
            position: absolute;
            bottom: 60px;
            left: 60px;
            right: 60px;
            z-index: 2;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #fff8f4 0%, #ffb59c 50%, #fff8f4 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 16px;
            line-height: 1.1;
        }

        .hero-subtitle {
            font-size: 18px;
            color: rgba(255,255,255,0.85);
            max-width: 450px;
            line-height: 1.6;
        }

        /* ========== RIGHT COLUMN - LOGIN FORM ========== */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: white;
        }

        .form-container {
            max-width: 440px;
            width: 100%;
        }

        /* Premium Gradient Logo */
        .logo {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 48px;
            transition: transform 0.3s ease;
        }

        .logo:hover { transform: scale(1.02); }

        .form-title {
            font-size: 40px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #1f1b16;
            margin-bottom: 12px;
        }

        .form-subtitle {
            font-size: 16px;
            color: #59413a;
            margin-bottom: 32px;
        }

        .form-group { margin-bottom: 24px; }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #59413a;
            margin-bottom: 8px;
        }

        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8d7168;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid #e1bfb5;
            border-radius: 20px;
            font-size: 16px;
            font-family: inherit;
            background: white;
            transition: all 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #872900;
            box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
        }

        .forgot-link {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 24px;
        }
        .forgot-link a {
            font-size: 14px;
            color: #872900;
            text-decoration: none;
        }
        .forgot-link a:hover { text-decoration: underline; }

        .btn-primary {
            width: 100%;
            background: #872900;
            color: white;
            border: none;
            padding: 16px 24px;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: #ff6b35;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,107,53,0.3);
        }

        .divider {
            text-align: center;
            margin: 28px 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e1bfb5;
        }
        .divider span {
            background: white;
            padding: 0 16px;
            position: relative;
            color: #8d7168;
            font-size: 14px;
        }

        .social-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
        }
        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #e1bfb5;
            border-radius: 40px;
            background: white;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
            color: #4a3b32;
        }
        .social-btn:hover {
            background: #fcf2e9;
            border-color: #872900;
            transform: translateY(-2px);
        }

        .signup-link {
            text-align: center;
            font-size: 15px;
            color: #59413a;
        }
        .signup-link a {
            color: #872900;
            text-decoration: none;
            font-weight: 600;
        }
        .signup-link a:hover { text-decoration: underline; }

        .error-message {
            background: #ffdad6;
            color: #ba1a1a;
            padding: 12px 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Left Column - Editorial Image -->
    <div class="hero-section">
        <img class="hero-image" src="uploads/login.jpg" alt="Nigerian Food">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Chopstop</h1>
            <p class="hero-subtitle">Experience the rich flavors of West Africa, reimagined through contemporary luxury and intentional craft. <span class="hero-brand">Chopstop</span> brings authentic Nigerian cuisine to your doorstep — fresh, fast, and full of soul.</p>
        </div>
    </div>

    <!-- Right Column - Login Form -->
    <div class="form-section">
        <div class="form-container">
            <a href="index.php" class="logo">Chopstop</a>
            
            <h1 class="form-title">Welcome Back</h1>
            <p class="form-subtitle">Sign in to manage your orders and profile.</p>

            <?php if(isset($_GET['error'])): ?>
            <div class="error-message">
                Invalid email or password. Please try again.
            </div>
            <?php endif; ?>

            <!-- Login form - sends to api/auth.php -->
            <form method="POST" action="api/auth.php?action=login">
                <div class="form-group">
                    <label>EMAIL ADDRESS</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">mail</span>
                        <input type="email" name="email" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>PASSWORD</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">lock</span>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="forgot-link">
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-primary">
                    Log In
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </form>

            <div class="divider">
                <span>Or continue with</span>
            </div>

            <div class="social-buttons">
                <a href="#" class="social-btn" onclick="alert('Google login coming soon')">
                    <img src="https://img.icons8.com/color/24/google-logo.png" alt="Google" style="width: 20px; height: 20px;">
                    Google
                </a>
                <a href="#" class="social-btn" onclick="alert('Facebook login coming soon')">
                    <img src="https://img.icons8.com/ios-filled/50/872900/facebook-new.png" alt="Facebook" style="width: 20px; height: 20px;">
                    Facebook
                </a>
                <a href="#" class="social-btn" onclick="alert('Instagram login coming soon')">
                    <img src="https://img.icons8.com/ios-filled/50/872900/instagram-new.png" alt="Instagram" style="width: 20px; height: 20px;">
                    Instagram
                </a>
            </div>

            <p class="signup-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </p>
        </div>
    </div>

</body>
</html>