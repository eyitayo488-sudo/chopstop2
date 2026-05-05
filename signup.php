<?php
// =============================================
// FILE: signup.php
// PURPOSE: Customer registration page
// New users enter their details, sent to api/auth.php for account creation
// Passwords are hashed before storing in database
// =============================================

session_start();

// If already logged in, send to home page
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
    <title>Sign Up - Chopstop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff8f4;
            min-height: 100vh;
            display: flex;
        }

        /* Left Column - Editorial Image */
        .hero-section {
            flex: 1;
            position: relative;
            background: linear-gradient(135deg, #1f1b16 0%, #35302a 100%);
            display: none;
            overflow: hidden;
        }

        @media (min-width: 1024px) { .hero-section { display: block; } }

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

        /* Right Column - Signup Form */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: white;
        }

        .form-container {
            max-width: 480px;
            width: 100%;
        }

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
            margin-bottom: 32px;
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

        .form-group { margin-bottom: 20px; }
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

        .name-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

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
            margin-top: 12px;
        }

        .btn-primary:hover {
            background: #ff6b35;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,107,53,0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 28px;
            font-size: 15px;
            color: #59413a;
        }
        .login-link a {
            color: #872900;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover { text-decoration: underline; }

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
            <p class="hero-subtitle">Contemporary luxury meets authentic West African culinary traditions. <span class="hero-brand">Chopstop</span> brings the heart of Lagos to your table — one delicious meal at a time.</p>
        </div>
    </div>

    <!-- Right Column - Signup Form -->
    <div class="form-section">
        <div class="form-container">
            <a href="index.php" class="logo">Chopstop</a>
            
            <h1 class="form-title">Create Account</h1>
            <p class="form-subtitle">Join Chopstop to begin your culinary journey.</p>

            <?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
            <div class="error-message">
                Email already registered. Please login or use a different email.
            </div>
            <?php endif; ?>

            <!-- Signup form - sends to api/auth.php -->
            <form method="POST" action="api/auth.php?action=signup">
                <div class="form-group">
                    <label>FULL NAME</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">person</span>
                        <input type="text" name="fullname" placeholder="Enter your full name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>EMAIL ADDRESS</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">mail</span>
                        <input type="email" name="email" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>PHONE NUMBER</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">call</span>
                        <input type="tel" name="phone" placeholder="+234 800 000 0000">
                    </div>
                </div>

                <div class="name-row">
                    <div class="form-group">
                        <label>PASSWORD</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>CONFIRM</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input type="password" name="confirm_password" placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    Create Account
                </button>
            </form>

            <p class="login-link">
                Already have an account? <a href="login.php">Log in</a>
            </p>
        </div>
    </div>

    <script>
        // Password confirmation check (runs before submitting form)
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirm = document.querySelector('input[name="confirm_password"]').value;
            if(password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });
    </script>

</body>
</html>