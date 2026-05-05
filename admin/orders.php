<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') header('Location: login.php');
include '../includes/db.php';

if(isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
    header('Location: orders.php');
}

$orders = $conn->query("SELECT o.*, u.fullname FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders - Chopstop Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #fff8f4;
        }
        
        /* SIDEBAR - Matching customer navbar colors */
        .sidebar { 
            width: 280px; 
            background: #ffffff;
            color: #4a3b32; 
            position: fixed; 
            height: 100%; 
            padding: 32px 20px;
            box-shadow: 2px 0 20px rgba(135,41,0,0.05);
            border-right: 1px solid #f0ece8;
        }
        
        .sidebar h2 { 
            font-size: 28px; 
            font-weight: 800;
            margin-bottom: 48px;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .sidebar a { 
            display: flex;
            align-items: center;
            gap: 12px;
            color: #4a3b32; 
            text-decoration: none; 
            padding: 12px 16px; 
            margin: 6px 0; 
            border-radius: 16px; 
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        .sidebar a .material-symbols-outlined {
            font-size: 24px;
            color: #8d7168;
        }
        
        .sidebar a:hover, .sidebar a.active { 
            background: #fcf2e9;
            color: #872900;
        }
        
        .sidebar a:hover .material-symbols-outlined,
        .sidebar a.active .material-symbols-outlined {
            color: #872900;
        }
        
        /* MAIN CONTENT */
        .main { 
            margin-left: 280px; 
            padding: 32px 40px;
        }
        
        /* HEADER */
        .page-header {
            margin-bottom: 32px;
        }
        
        .page-header h1 {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #872900 0%, #ff6b35 50%, #872900 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }
        
        .header-accent {
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #872900, #ff6b35);
            border-radius: 4px;
            margin: 12px 0 20px 0;
        }
        
        /* ORDER CARDS */
        .order-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            border: 1px solid #f0ece8;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        .order-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 35px -12px rgba(135,41,0,0.15);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f0ece8;
        }
        
        .order-number {
            font-size: 1.1rem;
            font-weight: 800;
            color: #872900;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .order-number .material-symbols-outlined {
            font-size: 22px;
        }
        
        .customer-name {
            color: #59413a;
            font-size: 14px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .customer-name .material-symbols-outlined {
            font-size: 16px;
            color: #8d7168;
        }
        
        .order-total {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1f1b16;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .order-total .material-symbols-outlined {
            font-size: 20px;
            color: #872900;
        }
        
        .order-date {
            color: #8d7168;
            font-size: 12px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .order-date .material-symbols-outlined {
            font-size: 14px;
        }
        
        /* STATUS BADGES */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }
        
        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-out_for_delivery {
            background: #ede9fe;
            color: #6d28d9;
        }
        
        .status-delivered {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }
        
        .status-badge .material-symbols-outlined {
            font-size: 14px;
        }
        
        /* FORM CONTROLS */
        .order-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f0ece8;
        }
        
        select {
            padding: 12px 20px;
            border-radius: 40px;
            border: 1px solid #e1bfb5;
            background: white;
            font-family: inherit;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        select:focus {
            outline: none;
            border-color: #872900;
            box-shadow: 0 0 0 3px rgba(135,41,0,0.1);
        }
        
        .btn {
            background: #872900;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .btn:hover {
            background: #ff6b35;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(255,107,53,0.3);
        }
        
        .btn .material-symbols-outlined {
            font-size: 18px;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 24px;
            border: 1px solid #f0ece8;
        }
        
        .empty-state .material-symbols-outlined {
            font-size: 64px;
            color: #e1bfb5;
            margin-bottom: 16px;
        }
        
        .empty-state p {
            color: #59413a;
            font-size: 16px;
        }
        
        /* Responsive */
        @media (max-width: 900px) {
            .sidebar { width: 80px; padding: 32px 12px; }
            .sidebar h2 { display: none; }
            .sidebar a span:not(.material-symbols-outlined) { display: none; }
            .sidebar a { justify-content: center; padding: 14px; }
            .main { margin-left: 80px; padding: 24px; }
        }
        
        @media (max-width: 600px) {
            .order-header {
                flex-direction: column;
                gap: 12px;
            }
            .order-actions {
                flex-direction: column;
                align-items: stretch;
            }
            select, .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Chopstop</h2>
        <a href="dashboard.php">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="foods.php">
            <span class="material-symbols-outlined">restaurant_menu</span>
            <span>Manage Foods</span>
        </a>
        <a href="orders.php" class="active">
            <span class="material-symbols-outlined">receipt</span>
            <span>Manage Orders</span>
        </a>
        <a href="logout.php">
            <span class="material-symbols-outlined">logout</span>
            <span>Logout</span>
        </a>
    </div>
    
    <div class="main">
        <div class="page-header">
            <h1>Order Management</h1>
            <div class="header-accent"></div>
        </div>
        
        <?php if($orders->num_rows > 0): ?>
            <?php while($order = $orders->fetch_assoc()): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-number">
                            <span class="material-symbols-outlined">receipt_long</span>
                            #<?php echo $order['order_number']; ?>
                        </div>
                        <div class="customer-name">
                            <span class="material-symbols-outlined">person</span>
                            <?php echo htmlspecialchars($order['fullname']); ?>
                        </div>
                    </div>
                    <div>
                        <div class="order-total">
                            <span class="material-symbols-outlined">payments</span>
                            ₦<?php echo number_format($order['grand_total']); ?>
                        </div>
                        <div class="order-date">
                            <span class="material-symbols-outlined">schedule</span>
                            <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?>
                        </div>
                    </div>
                </div>
                
                <div style="margin: 12px 0;">
                    <span class="status-badge status-<?php echo $order['status']; ?>">
                        <?php if($order['status'] == 'pending'): ?>
                            <span class="material-symbols-outlined">pending</span>
                        <?php elseif($order['status'] == 'processing'): ?>
                            <span class="material-symbols-outlined">settings</span>
                        <?php elseif($order['status'] == 'out_for_delivery'): ?>
                            <span class="material-symbols-outlined">delivery</span>
                        <?php elseif($order['status'] == 'delivered'): ?>
                            <span class="material-symbols-outlined">check_circle</span>
                        <?php elseif($order['status'] == 'cancelled'): ?>
                            <span class="material-symbols-outlined">cancel</span>
                        <?php endif; ?>
                        <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                    </span>
                </div>
                
                <form method="POST" class="order-actions">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <select name="status">
                        <option value="pending" <?php echo $order['status']=='pending'?'selected':''; ?>>Pending</option>
                        <option value="processing" <?php echo $order['status']=='processing'?'selected':''; ?>>Processing</option>
                        <option value="out_for_delivery" <?php echo $order['status']=='out_for_delivery'?'selected':''; ?>>Out for Delivery</option>
                        <option value="delivered" <?php echo $order['status']=='delivered'?'selected':''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $order['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn">
                        <span class="material-symbols-outlined">refresh</span>
                        Update Status
                    </button>
                </form>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <span class="material-symbols-outlined">receipt_long</span>
                <p>No orders found</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>