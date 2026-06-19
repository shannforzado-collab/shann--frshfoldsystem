<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get statistics
$total_customers_result = $conn->query("SELECT COUNT(*) as count FROM customers WHERE status = 'active'");
$total_customers = $total_customers_result ? $total_customers_result->fetch_assoc()['count'] : 0;

$total_orders_result = $conn->query("SELECT COUNT(*) as count FROM orders");
$total_orders = $total_orders_result ? $total_orders_result->fetch_assoc()['count'] : 0;

$pending_orders_result = $conn->query("SELECT COUNT(*) as count FROM orders WHERE order_status IN ('Scheduled', 'Picked Up', 'In Process')");
$pending_orders = $pending_orders_result ? $pending_orders_result->fetch_assoc()['count'] : 0;

$total_revenue_result = $conn->query("SELECT COALESCE(SUM(total_price), 0) as total FROM orders");
$total_revenue = $total_revenue_result ? $total_revenue_result->fetch_assoc()['total'] : 0;

// Get recent orders
$recentOrders = $conn->query("
    SELECT o.*, c.first_name, c.last_name, s.service_name 
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.id
    LEFT JOIN laundry_services s ON o.service_type = s.id
    ORDER BY o.created_at DESC LIMIT 10
");

// Get recent customers
$recentCustomers = $conn->query("SELECT * FROM customers ORDER BY registration_date DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFold Laundry | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f0f1a;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(100, 108, 255, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 100, 200, 0.1) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* Floating Bubbles */
        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(100, 108, 255, 0.1);
            backdrop-filter: blur(10px);
            pointer-events: none;
            z-index: -1;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(10px); }
            75% { transform: translateY(20px) translateX(-10px); }
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: rgba(18, 18, 35, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 100;
        }

        .sidebar-header {
            padding: 30px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #646cff, #b76eff);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(100, 108, 255, 0.3);
        }

        .logo-text h2 {
            color: white;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo-text p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 24px 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            margin: 4px 0;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 14px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 14px;
        }

        .nav-item i {
            width: 22px;
            font-size: 18px;
        }

        .nav-item:hover {
            background: rgba(100, 108, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(100, 108, 255, 0.2), rgba(183, 110, 255, 0.1));
            color: #646cff;
            border-left: 3px solid #646cff;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px 40px;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .page-title h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .page-title p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            margin-top: 5px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #646cff, #b76eff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            cursor: pointer;
            transition: transform 0.3s;
            box-shadow: 0 4px 15px rgba(100, 108, 255, 0.3);
        }

        .user-avatar:hover {
            transform: scale(1.05);
        }

        .user-info {
            text-align: right;
        }

        .user-info .name {
            color: white;
            font-weight: 600;
        }

        .user-info .role {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(100, 108, 255, 0.3);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-header span {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            font-weight: 500;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: rgba(100, 108, 255, 0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #646cff;
        }

        .stat-value {
            color: white;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-change {
            color: #10b981;
            font-size: 12px;
            margin-top: 8px;
        }

        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 35px;
        }

        .chart-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .chart-card h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* Tables */
        .table-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 30px;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        .table-header a {
            color: #646cff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px 20px;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
            font-size: 13px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        td {
            padding: 16px 20px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .badge-info {
            background: rgba(100, 108, 255, 0.2);
            color: #646cff;
        }

        /* Logout Button */
        .logout-btn {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444 !important;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .charts-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation"></div>
    <div class="bubble" style="width: 300px; height: 300px; top: -100px; right: -100px; animation-duration: 25s;"></div>
    <div class="bubble" style="width: 200px; height: 200px; bottom: 50px; left: -50px; animation-duration: 30s;"></div>
    <div class="bubble" style="width: 150px; height: 150px; bottom: 30%; right: 10%; animation-duration: 20s;"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="logo-text">
                    <h2>FreshFold</h2>
                    <p>LAUNDRY MANAGEMENT</p>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="nav-item active">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="customers.php" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
            <a href="services.php" class="nav-item">
                <i class="fas fa-box"></i>
                <span>Services</span>
            </a>
            <a href="orders.php" class="nav-item">
                <i class="fas fa-receipt"></i>
                <span>Orders</span>
            </a>
            <a href="logout.php" class="nav-item logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Welcome back, <?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'Admin'; ?>!</h1>
                <p>Here's what's happening with your laundry business today.</p>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="name"><?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'Admin User'; ?></div>
                    <div class="role"><?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Administrator'; ?></div>
                </div>
                <div class="user-avatar">
                    <?php echo isset($_SESSION['fullname']) ? strtoupper(substr($_SESSION['fullname'], 0, 1)) : 'A'; ?>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span>Total Customers</span>
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="stat-value"><?php echo $total_customers; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> +12% this month</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span>Total Orders</span>
                    <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                </div>
                <div class="stat-value"><?php echo $total_orders; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> +8% this month</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span>Pending Orders</span>
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                </div>
                <div class="stat-value"><?php echo $pending_orders; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-down"></i> -3% this week</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span>Total Revenue</span>
                    <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                </div>
                <div class="stat-value">₱<?php echo number_format($total_revenue, 2); ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> +23% this month</div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="charts-row">
            <div class="chart-card">
                <h3><i class="fas fa-chart-line" style="margin-right: 10px;"></i> Weekly Orders Trend</h3>
                <canvas id="weeklyChart" height="200"></canvas>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie" style="margin-right: 10px;"></i> Service Distribution</h3>
                <canvas id="serviceChart" height="200"></canvas>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-receipt" style="margin-right: 10px;"></i> Recent Orders</h3>
                <a href="orders.php">View All →</a>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentOrders && $recentOrders->num_rows > 0): ?>
                            <?php while($order = $recentOrders->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo isset($order['order_number']) ? $order['order_number'] : 'N/A'; ?></td>
                                <td><?php echo (isset($order['first_name']) ? $order['first_name'] : '') . ' ' . (isset($order['last_name']) ? $order['last_name'] : ''); ?></td>
                                <td><?php echo isset($order['service_name']) ? $order['service_name'] : 'N/A'; ?></td>
                                <td>₱<?php echo isset($order['total_price']) ? number_format($order['total_price'], 2) : '0.00'; ?></td>
                                <td><span class="badge <?php echo (isset($order['order_status']) && $order['order_status'] == 'Delivered') ? 'badge-success' : 'badge-warning'; ?>"><?php echo isset($order['order_status']) ? $order['order_status'] : 'Pending'; ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center;">No orders found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Customers Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-user-plus" style="margin-right: 10px;"></i> New Customers</h3>
                <a href="customers.php">View All →</a>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentCustomers && $recentCustomers->num_rows > 0): ?>
                            <?php while($customer = $recentCustomers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo isset($customer['first_name']) ? $customer['first_name'] . ' ' . $customer['last_name'] : ''; ?></td>
                                <td><?php echo isset($customer['email']) ? $customer['email'] : ''; ?></td>
                                <td><?php echo isset($customer['contact_number']) ? $customer['contact_number'] : ''; ?></td>
                                <td><?php echo isset($customer['registration_date']) ? date('M d, Y', strtotime($customer['registration_date'])) : ''; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center;">No customers found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Weekly Orders Chart
        const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Orders',
                    data: [12, 19, 15, 17, 22, 25, 18],
                    borderColor: '#646cff',
                    backgroundColor: 'rgba(100, 108, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#b76eff',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: { color: 'rgba(255,255,255,0.7)' }
                    }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.7)' }
                    },
                    x: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.7)' }
                    }
                }
            }
        });

        // Service Distribution Chart
        const serviceCtx = document.getElementById('serviceChart').getContext('2d');
        new Chart(serviceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Regular Wash', 'Premium Wash', 'Dry Cleaning', 'Iron Only', 'Express'],
                datasets: [{
                    data: [35, 25, 20, 12, 8],
                    backgroundColor: ['#646cff', '#b76eff', '#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'rgba(255,255,255,0.7)', padding: 15 }
                    }
                }
            }
        });
    </script>
</body>
</html>