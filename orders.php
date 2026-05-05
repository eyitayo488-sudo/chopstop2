<?php
// =============================================
// FILE: orders.php
// PURPOSE: Customer order history page
// Displays all past orders for the logged-in user
// Each order shows order number, date, total, status, and delivery address
// Users can reorder items or track active orders
// =============================================

include 'includes/header.php';
if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
include 'includes/db.php';

$user_id = $_SESSION['user_id'];
// Fetch all orders for this user, newest first
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
?>

<style>
/* ========== ORDERS PAGE STYLES ========== */

/* Gradient Header Text - Same as other pages */
.orders-header-title {
    font-size: clamp(36px, 6vw, 52px);
    font-weight: 800;
    background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

/* Header accent line */
.header-accent {
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #872900, #ff6b35);
    border-radius: 4px;
    margin: 16px 0 20px 0;
}

/* Premium Subtitle - Matching Cart Page */
.orders-subtitle-wrapper {
    max-width: 650px;
    margin: 0 0 0 0;
    position: relative;
}

.orders-subtitle-text {
    font-size: 16px;
    line-height: 1.6;
    color: #59413a;
    font-weight: 450;
    letter-spacing: -0.2px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.subtitle-icon {
    color: #872900;
    font-size: 18px;
    vertical-align: middle;
}

/* Order Card Hover Effect */
.order-card {
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    background: white;
    border-radius: 24px;
    overflow: hidden;
    padding: 0;
}
.order-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 35px -12px rgba(135,41,0,0.15);
}

/* Status Badge Styles */
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
}
.status-pending { background: #fef3c7; color: #b45309; }
.status-processing { background: #dbeafe; color: #1e40af; }
.status-out_for_delivery { background: #ede9fe; color: #6d28d9; }
.status-delivered { background: #d1fae5; color: #065f46; }
.status-cancelled { background: #fee2e2; color: #b91c1c; }

/* Button hover effects */
.reorder-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}
.reorder-btn:hover {
    background: #ff6b35 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

.track-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}
.track-btn:hover {
    background: #872900 !important;
    color: white !important;
    transform: translateY(-2px);
}

.browse-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}
.browse-btn:hover {
    background: #ff6b35 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(255,107,53,0.3);
}

/* Responsive grid */
@media (max-width: 768px) {
    .orders-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<main style="margin-top: 90px; min-height: 80vh;">
<div style="max-width: 1580px; margin: 0 auto; padding: 0 24px 60px 24px;">

    <!-- Premium Header -->
    <div style="margin-bottom: 48px;">
        <h1 class="orders-header-title">Order History</h1>
        <div class="header-accent"></div>
        <div class="orders-subtitle-wrapper">
            <p class="orders-subtitle-text">
                <span class="material-symbols-outlined subtitle-icon">receipt_long</span>
                Track recent deliveries and reorder your favorites.
            </p>
        </div>
    </div>

    <div class="orders-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 28px;">
        
        <!-- If no orders exist, show empty state -->
        <?php if($orders->num_rows == 0): ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 28px; border: 1px solid #f0ece8;">
            <span class="material-symbols-outlined" style="font-size: 74px; color: #c4b5a8;">receipt_long</span>
            <h3 style="margin-top: 16px; font-size: 1.5rem; font-weight: 700;">No orders yet</h3>
            <p style="color: #59413a; margin-top: 8px;">Your order history will appear here</p>
            <button class="browse-btn" style="background: #872900; color: white; border: none; padding: 14px 32px; border-radius: 40px; font-weight: 600; margin-top: 28px; cursor: pointer; transition: all 0.2s;" onclick="location.href='menu.php'">Browse Menu →</button>
        </div>
        <?php endif; ?>

        <!-- Loop through each order and display card -->
        <?php while($order = $orders->fetch_assoc()): 
            $status_class = '';
            $status_text = '';
            switch($order['status']) {
                case 'pending': $status_class = 'status-pending'; $status_text = 'Pending'; break;
                case 'processing': $status_class = 'status-processing'; $status_text = 'Processing'; break;
                case 'out_for_delivery': $status_class = 'status-out_for_delivery'; $status_text = 'Out for Delivery'; break;
                case 'delivered': $status_class = 'status-delivered'; $status_text = 'Delivered'; break;
                case 'cancelled': $status_class = 'status-cancelled'; $status_text = 'Cancelled'; break;
                default: $status_class = 'status-pending'; $status_text = $order['status'];
            }
        ?>
        <div class="order-card">
            <!-- Order header: Order number, date, and status -->
            <div style="padding: 20px 24px; background: #fcf9f7; border-bottom: 1px solid #f0ece8; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <span style="font-weight: 800; font-size: 1.1rem; letter-spacing: -0.3px;">Order #<?php echo $order['order_number']; ?></span>
                    <p style="color: #8d7168; font-size: 12px; margin-top: 4px;"><?php echo date('M d, Y • h:i A', strtotime($order['created_at'])); ?></p>
                </div>
                <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
            </div>
            <!-- Order details: Total, payment method, address -->
            <div style="padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; margin-bottom: 16px;">
                    <span style="font-size: 1.5rem; font-weight: 800; color: #872900;">₦<?php echo number_format($order['grand_total']); ?></span>
                    <span style="font-size: 12px; color: #8d7168;"><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                </div>
                <p style="color: #59413a; margin-bottom: 20px; display: flex; align-items: center; gap: 6px;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">location_on</span>
                    <?php echo htmlspecialchars(substr($order['address'], 0, 60)); ?>...
                </p>
                <!-- Action buttons: Track (if out for delivery) and Reorder -->
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <?php if($order['status'] == 'out_for_delivery'): ?>
                    <button class="track-btn" style="background: transparent; border: 1.5px solid #872900; color: #872900; padding: 10px 20px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: all 0.2s;" onclick="alert('🚚 Tracking: Your order is on the way! Estimated delivery in 25-35 min.')">
                        <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">delivery</span>
                        Track Order
                    </button>
                    <?php endif; ?>
                    <button class="reorder-btn" style="background: #872900; color: white; border: none; padding: 10px 24px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 6px;" onclick="location.href='menu.php'">
                        <span class="material-symbols-outlined" style="font-size: 16px;">refresh</span>
                        Reorder
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

</div>
</main>

<?php include 'includes/footer.php'; ?>