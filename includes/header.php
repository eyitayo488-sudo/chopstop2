<?php
// =============================================
// FILE: includes/header.php
// PURPOSE: Shared header for all pages - contains navbar and session management
// This file is included at the top of every page
// Shows different navigation based on whether user is logged in (customer or guest)
// Cart count is fetched from database API (not localStorage)
// =============================================

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chopstop - Nigerian Flavors</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <!-- External navbar CSS -->
    <link rel="stylesheet" href="assets/css/navbar.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <!-- Logo links to home.php if logged in, otherwise index.php -->
        <a href="<?php echo isset($_SESSION['user_id']) ? 'home.php' : 'index.php'; ?>" class="logo">Chopstop</a>

        <!-- Navigation links - different for logged in vs guest users -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Logged in user navigation -->
            <div class="nav-links">
                <a href="home.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>">Home</a>
                <a href="menu.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>">Menu</a>
                <a href="cart.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : ''; ?>">Cart</a>
                <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">Orders</a>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a>
            </div>
            <!-- Right side icons for logged in users -->
            <div class="nav-icons">
                <button onclick="location.href='cart.php'">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    <span id="cartCount" class="cart-count" style="display: none;">0</span>
                </button>
                <button onclick="location.href='profile.php'">
                    <span class="material-symbols-outlined">account_circle</span>
                </button>
                <button onclick="location.href='logout.php'">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </div>
        <?php else: ?>
            <!-- Guest user navigation (not logged in) -->
            <div class="nav-links">
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
            </div>
            <div class="nav-icons"></div>
        <?php endif; ?>
    </div>
</nav>

<script>
// =============================================
// DATABASE CART ONLY - Fetches cart count from API
// Updates the cart badge in navbar
// =============================================
async function updateCartCount() {
    const badge = document.getElementById('cartCount');
    if (!badge) return;
    
    try {
        const response = await fetch('api/cart.php');
        const data = await response.json();
        if (data.success && data.cart) {
            // Use Number() to ensure numeric addition (not string concatenation)
            const total = data.cart.reduce((sum, item) => sum + Number(item.quantity), 0);
            if (total > 0) {
                badge.innerText = total.toString();
                badge.style.display = 'flex';
            } else {
                badge.innerText = '0';
                badge.style.display = 'none';
            }
        } else {
            badge.style.display = 'none';
        }
    } catch(e) {
        console.error('Error loading cart:', e);
        badge.style.display = 'none';
    }
}

// Run on page load
updateCartCount();

// Refresh cart count every 2 seconds to keep badge in sync across pages
setInterval(updateCartCount, 2000);
</script>

<main style="margin-top: 80px; min-height: 80vh;">