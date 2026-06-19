<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$orders = array();
$query = "SELECT o.*, c.first_name, c.last_name, s.service_name 
          FROM orders o
          LEFT JOIN customers c ON o.customer_id = c.id
          LEFT JOIN laundry_services s ON o.service_type = s.id
          ORDER BY o.id DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - FreshFold Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f0f1a; overflow-x: hidden; }
        .bg-animation {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2;
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
        }
        .bg-animation::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(100,108,255,0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255,100,200,0.1) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100% { opacity: 0.5; } 50% { opacity: 1; } }
        .bubble {
            position: fixed; border-radius: 50%; background: rgba(100,108,255,0.08);
            backdrop-filter: blur(10px); pointer-events: none; z-index: -1;
            animation: float 20s infinite ease-in-out;
        }
        @keyframes float { 0%,100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(10px); }
            75% { transform: translateY(20px) translateX(-10px); }
        }
        .sidebar {
            position: fixed; left: 0; top: 0; height: 100vh; width: 280px;
            background: rgba(18,18,35,0.95); backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.08); z-index: 100;
        }
        .sidebar-header { padding: 30px 24px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo-icon {
            width: 45px; height: 45px; background: linear-gradient(135deg, #646cff, #b76eff);
            border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 24px; box-shadow: 0 8px 20px rgba(100,108,255,0.3);
        }
        .logo-text h2 { color: white; font-size: 20px; font-weight: 700; }
        .logo-text p { color: rgba(255,255,255,0.5); font-size: 11px; }
        .sidebar-menu { padding: 24px 16px; }
        .nav-item {
            display: flex; align-items: center; gap: 14px; padding: 12px 20px;
            margin: 4px 0; color: rgba(255,255,255,0.7); text-decoration: none;
            border-radius: 14px; transition: all 0.3s ease; font-weight: 500;
        }
        .nav-item i { width: 22px; font-size: 18px; }
        .nav-item:hover { background: rgba(100,108,255,0.15); color: white; transform: translateX(5px); }
        .nav-item.active { background: linear-gradient(135deg, rgba(100,108,255,0.2), rgba(183,110,255,0.1)); color: #646cff; border-left: 3px solid #646cff; }
        .main-content { margin-left: 280px; padding: 30px 40px; }
        .top-bar {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;
            background: rgba(255,255,255,0.03); backdrop-filter: blur(10px);
            padding: 15px 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);
        }
        .page-title h1 { color: white; font-size: 28px; font-weight: 700; letter-spacing: -0.5px; }
        .page-title p { color: rgba(255,255,255,0.5); font-size: 14px; margin-top: 5px; }
        .user-menu { display: flex; align-items: center; gap: 20px; }
        .user-avatar {
            width: 48px; height: 48px; background: linear-gradient(135deg, #646cff, #b76eff);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 600; font-size: 18px; box-shadow: 0 4px 15px rgba(100,108,255,0.3);
        }
        .card {
            background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);
            border-radius: 24px; border: 1px solid rgba(255,255,255,0.08);
            overflow: hidden;
        }
        .card-header { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .card-header h3 { color: white; font-size: 18px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px; color: rgba(255,255,255,0.5); font-weight: 500; font-size: 13px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        td { padding: 16px; color: rgba(255,255,255,0.9); font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        tr:hover td { background: rgba(255,255,255,0.03); }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-success { background: rgba(16,185,129,0.2); color: #10b981; }
        .badge-warning { background: rgba(245,158,11,0.2); color: #f59e0b; }
        .badge-info { background: rgba(100,108,255,0.2); color: #646cff; }
        .badge-secondary { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.7); }
        .alert-info { background: rgba(100,108,255,0.15); color: #646cff; padding: 20px; text-align: center; border-radius: 16px; margin: 20px; }
        @media (max-width: 768px) { .sidebar { left: -280px; } .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <div class="bubble" style="width: 300px; height: 300px; top: -100px; right: -100px;"></div>
    <div class="bubble" style="width: 200px; height: 200px; bottom: 50px; left: -50px;"></div>
    <div class="bubble" style="width: 150px; height: 150px; bottom: 30%; right: 10%;"></div>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon"><i class="fas fa-tshirt"></i></div>
                <div class="logo-text"><h2>FreshFold</h2><p>LAUNDRY MANAGEMENT</p></div>
            </div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="nav-item"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
            <a href="customers.php" class="nav-item"><i class="fas fa-users"></i><span>Customers</span></a>
            <a href="services.php" class="nav-item"><i class="fas fa-box"></i><span>Services</span></a>
            <a href="orders.php" class="nav-item active"><i class="fas fa-receipt"></i><span>Orders</span></a>
            <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Orders Management</h1>
                <p>Track and manage all customer orders</p>
            </div>
            <div class="user-menu">
                <div class="user-avatar"><?php echo isset($_SESSION['fullname']) ? strtoupper(substr($_SESSION['fullname'], 0, 1)) : 'A'; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3><i class="fas fa-receipt"></i> Orders List</h3></div>
            <div style="overflow-x: auto; padding: 0;">
                <?php if (empty($orders)): ?>
                    <div class="alert-info"><i class="fas fa-inbox" style="font-size: 48px; display: block; margin-bottom: 15px;"></i><h4>No Orders Found</h4><p>There are no orders in the system yet.</p></div>
                <?php else: ?>
                    <table style="width: 100%;">
                        <thead><tr><th>Order #</th><th>Customer</th><th>Service</th><th>Weight</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php foreach($orders as $order): ?>
                            <tr>
                                <td><?php echo isset($order['order_number']) ? $order['order_number'] : 'N/A'; ?></td>
                                <td><?php echo (isset($order['first_name']) ? $order['first_name'] : '') . ' ' . (isset($order['last_name']) ? $order['last_name'] : ''); ?></td>
                                <td><?php echo isset($order['service_name']) ? $order['service_name'] : 'N/A'; ?></td>
                                <td><?php echo isset($order['weight_kg']) ? $order['weight_kg'] : '0'; ?> kg</td>
                                <td>₱<?php echo isset($order['total_price']) ? number_format($order['total_price'], 2) : '0.00'; ?></td>
                                <td><span class="badge <?php echo (isset($order['payment_status']) && $order['payment_status'] == 'Paid') ? 'badge-success' : 'badge-warning'; ?>"><?php echo isset($order['payment_status']) ? $order['payment_status'] : 'Unpaid'; ?></span></td>
                                <td><span class="badge <?php $status = isset($order['order_status']) ? $order['order_status'] : 'Scheduled'; echo ($status == 'Delivered') ? 'badge-success' : (($status == 'In Process') ? 'badge-info' : 'badge-secondary'); ?>"><?php echo $status; ?></span></td>
                                <td><?php echo isset($order['created_at']) ? date('M d, Y', strtotime($order['created_at'])) : '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>