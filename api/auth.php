<?php
// =============================================
// FILE: api/auth.php
// PURPOSE: Authentication API - handles login and signup requests
// - Signup: Creates new user account (hashes password, stores in users table)
// - Login: Verifies email/password, creates session, redirects based on role
// Both customer and admin login go through this file
// =============================================

session_start();
include '../includes/db.php';

// =============================================
// SIGNUP ACTION - Creates new customer account
// =============================================
if($_GET['action'] == 'signup') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    // Check if passwords match
    if($password !== $confirm) {
        header('Location: ../signup.php?error=password_mismatch');
        exit;
    }
    
    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0) {
        header('Location: ../signup.php?error=email_exists');
        exit;
    }
    
    // Insert new user (role defaults to 'customer')
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
    $stmt->bind_param("ssss", $fullname, $email, $phone, $hashed_password);
    
    if($stmt->execute()) {
        // Auto-login after signup
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['role'] = 'customer';
        header('Location: ../home.php');
    } else {
        header('Location: ../signup.php?error=signup_failed');
    }
    exit;
    
// =============================================
// LOGIN ACTION - Verifies credentials
// =============================================
} elseif($_GET['action'] == 'login') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $login_from = $_POST['login_from'] ?? 'customer';
    
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if(password_verify($password, $user['password'])) {
            // Check if customer trying to login through admin portal
            if($login_from == 'admin' && $user['role'] != 'admin') {
                header('Location: ../admin/login.php?error=not_admin');
                exit;
            }
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect based on role
            if($user['role'] == 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../home.php');
            }
            exit;
        } else {
            // Wrong password
            if($login_from == 'admin') {
                header('Location: ../admin/login.php?error=invalid');
            } else {
                header('Location: ../login.php?error=invalid');
            }
            exit;
        }
    } else {
        // User not found
        if($login_from == 'admin') {
            header('Location: ../admin/login.php?error=invalid');
        } else {
            header('Location: ../login.php?error=invalid');
        }
        exit;
    }
}
?>