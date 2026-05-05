<?php
// =============================================
// FILE: order_success.php
// PURPOSE: Order confirmation page shown after successful checkout
// Displays order ID and estimated delivery time
// Users can track order or continue shopping
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
?>

<style>
/* ========== ORDER SUCCESS PAGE STYLES ========== */

.btn-track {
    background: #872900;
    color: white;
    border: none;
    padding: 14px 32px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-track:hover {
    background: #ff6b35;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

.btn-continue-shopping {
    background: transparent;
    color: #872900;
    border: 1.5px solid #872900;
    padding: 14px 32px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}
.btn-continue-shopping:hover {
    background: #872900;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(135,41,0,0.2);
}

.success-icon { animation: bounce 0.5s ease; }
@keyframes bounce {
    0% { transform: scale(0.5); opacity: 0; }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); opacity: 1; }
}
</style>

<div class="container" style="text-align: center; padding: 80px 24px; max-width: 600px; margin: 0 auto;">
    <div class="success-icon">
        <span class="material-symbols-outlined" style="font-size: 80px; color: #10b981;">check_circle</span>
    </div>
    <h1 class="headline-xl" style="margin: 24px 0 16px;">Order Placed Successfully!</h1>
    <p class="body-lg" style="color: #59413a;">Thank you for your order. Your delicious Nigerian flavors are being prepared with love.</p>
    
    <?php if($order_id): ?>
    <p style="margin: 20px 0; font-size: 18px;">
        Order ID: <strong style="color: #872900;">#<?php echo htmlspecialchars($order_id); ?></strong>
    </p>
    <?php endif; ?>
    
    <p style="margin-bottom: 32px; color: #59413a;">Estimated delivery: <strong>30-45 minutes</strong></p>
    
    <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
        <button onclick="location.href='orders.php'" class="btn-track">
            <span class="material-symbols-outlined" style="font-size: 18px; vertical-align: middle;">delivery</span>
            Track Order
        </button>
        <button onclick="location.href='menu.php'" class="btn-continue-shopping">
            <span class="material-symbols-outlined" style="font-size: 18px; vertical-align: middle;">restaurant_menu</span>
            Continue Shopping
        </button>
    </div>
</div>

<?php include 'includes/footer.php'; ?>