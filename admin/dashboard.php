<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

// Stats
$totalOrders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$totalRevenue = $conn->query("SELECT SUM(grand_total) as r FROM orders")->fetch_assoc()['r'];
$pendingOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='pending'")->fetch_assoc()['c'];
$totalCustomers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='customer'")->fetch_assoc()['c'];

// Recent orders
$recentOrders = $conn->query("SELECT o.*, u.fullname FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Chopstop</title>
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
            margin: 12px 0 16px 0;
        }
        
        .page-header p {
            color: #59413a;
            font-size: 16px;
        }
        
        /* STATS CARDS - Matching customer card style */
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); 
            gap: 24px; 
            margin-bottom: 40px; 
        }
        
        .stat-card { 
            background: white; 
            border-radius: 24px; 
            padding: 24px; 
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid #f0ece8;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -12px rgba(135,41,0,0.15);
        }
        
        .stat-info h3 { 
            font-size: 13px; 
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #59413a; 
            margin-bottom: 8px; 
        }
        
        .stat-info .number { 
            font-size: 32px; 
            font-weight: 800; 
            color: #872900; 
        }
        
        .stat-icon {
            background: #fff8f4;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #872900;
        }
        
        .stat-icon .material-symbols-outlined {
            font-size: 28px;
        }
        
        .stat-card:hover .stat-icon {
            background: #fff0e8;
            color: #ff6b35;
        }
        
        /* RECENT ORDERS TABLE - Matching customer card style */
        .recent-orders { 
            background: white; 
            border-radius: 28px; 
            padding: 28px;
            border: 1px solid #f0ece8;
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        }
        
        .recent-orders h2 {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 24px;
            color: #1f1b16;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .recent-orders h2 .material-symbols-outlined {
            color: #872900;
            font-size: 28px;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        
        th { 
            text-align: left; 
            padding: 14px 12px;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #59413a;
            border-bottom: 1px solid #f0ece8;
        }
        
        td { 
            padding: 14px 12px; 
            border-bottom: 1px solid #f0ece8;
            color: #1f1b16;
            font-size: 14px;
        }
        
        tr:hover td {
            background: #fcf9f7;
        }
        
        .status { 
            padding: 5px 12px; 
            border-radius: 30px; 
            font-size: 12px; 
            font-weight: 700;
            display: inline-block;
        }
        
        .status-pending { background: #fef3c7; color: #b45309; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-out_for_delivery { background: #ede9fe; color: #6d28d9; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #b91c1c; }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #8d7168;
        }
        
        .empty-state .material-symbols-outlined {
            font-size: 64px;
            margin-bottom: 16px;
            color: #e1bfb5;
        }
        
        /* Responsive */
        @media (max-width: 900px) {
            .sidebar { width: 80px; padding: 32px 12px; }
            .sidebar h2 { display: none; }
            .sidebar a span:not(.material-symbols-outlined) { display: none; }
            .sidebar a { justify-content: center; padding: 14px; }
            .main { margin-left: 80px; padding: 24px; }
            .stats { grid-template-columns: 1fr; }
        }
        
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr { display: block; }
            thead { display: none; }
            tr { margin-bottom: 16px; border: 1px solid #f0ece8; border-radius: 16px; padding: 12px; background: white; }
            td { display: flex; justify-content: space-between; align-items: center; padding: 10px; border: none; border-bottom: 1px solid #f0ece8; }
            td:last-child { border-bottom: none; }
            td:before { content: attr(data-label); font-weight: 700; color: #59413a; }
            .recent-orders { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Chopstop</h2>
        <a href="dashboard.php" class="active">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="foods.php">
            <span class="material-symbols-outlined">restaurant_menu</span>
            <span>Manage Foods</span>
        </a>
        <a href="orders.php">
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
            <h1>Dashboard</h1>
            <div class="header-accent"></div>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['fullname']); ?> </p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <div class="number"><?php echo $totalOrders; ?></div>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">receipt_long</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <div class="number">₦<?php echo number_format($totalRevenue); ?></div>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">payments</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Pending Orders</h3>
                    <div class="number"><?php echo $pendingOrders; ?></div>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">pending</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Customers</h3>
                    <div class="number"><?php echo $totalCustomers; ?></div>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">people</span>
                </div>
            </div>
        </div>
        
        <div class="recent-orders">
            <h2>
                <span class="material-symbols-outlined">history</span>
                Recent Orders
            </h2>
            <?php if($recentOrders->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $recentOrders->fetch_assoc()): ?>
                    <tr>
                        <td data-label="Order #"><?php echo $order['order_number']; ?></td>
                        <td data-label="Customer"><?php echo $order['fullname']; ?></td>
                        <td data-label="Total">₦<?php echo number_format($order['grand_total']); ?></td>
                        <td data-label="Status"><span class="status status-<?php echo $order['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?></span></td>
                        <td data-label="Date"><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <span class="material-symbols-outlined">receipt_long</span>
                <p>No orders yet</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>