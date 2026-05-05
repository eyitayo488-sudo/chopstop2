<?php
session_start();

// If already logged in as admin, go to dashboard
if(isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header('Location: dashboard.php');
    exit;
}

// If there's a session but not admin, destroy it
if(isset($_SESSION['user_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')) {
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Chopstop</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fff8f4, #f0e6dd);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 32px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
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
            text-align: center;
            margin-bottom: 32px;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.02);
        }
        
        h1 {
            font-size: 32px;
            font-weight: 800;
            color: #1f1b16;
            margin-bottom: 8px;
            text-align: center;
            letter-spacing: -0.01em;
        }
        
        .subtitle {
            color: #59413a;
            text-align: center;
            margin-bottom: 32px;
            font-size: 15px;
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #59413a;
            margin-bottom: 8px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8d7168;
            font-size: 20px;
        }
        
        input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid #e1bfb5;
            border-radius: 24px;
            font-size: 16px;
            font-family: inherit;
            background: white;
            transition: all 0.2s ease;
        }
        
        input:focus {
            outline: none;
            border-color: #872900;
            box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
            transform: translateY(-1px);
        }
        
        button {
            width: 100%;
            background: #872900;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        button:hover {
            background: #ff6b35;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(255,107,53,0.3);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .error { 
            color: #ba1a1a; 
            margin-bottom: 20px; 
            text-align: center; 
            background: #ffdad6;
            padding: 14px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Back to site link */
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        
        .back-link a {
            color: #8d7168;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .back-link a:hover {
            color: #872900;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            .logo {
                font-size: 28px;
            }
            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">Chopstop Admin</div>
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to manage your restaurant portal</p>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="error">
                <?php 
                if($_GET['error'] == 'invalid') {
                    echo "❌ Invalid email or password. Please try again.";
                } elseif($_GET['error'] == 'not_admin') {
                    echo "⚠️ You do not have admin access. Please use customer login.";
                }
                ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="../api/auth.php?action=login">
            <input type="hidden" name="login_from" value="admin">
            
            <div class="input-group">
                <label>EMAIL ADDRESS</label>
                <div class="input-wrapper">
                    <span class="material-symbols-outlined input-icon">mail</span>
                    <input type="email" name="email" placeholder="admin@chopstop.com" required>
                </div>
            </div>
            
            <div class="input-group">
                <label>PASSWORD</label>
                <div class="input-wrapper">
                    <span class="material-symbols-outlined input-icon">lock</span>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
            
            <button type="submit">
                Log In
                <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
            </button>
        </form>
        
        <div class="back-link">
            <a href="../index.php">
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_back</span>
                Back to Chopstop
            </a>
        </div>
    </div>
</body>
</html>