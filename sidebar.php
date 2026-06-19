<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<nav class="sidebar bg-light border-end">
    <div class="sidebar-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['users.php']) ? 'active' : ''; ?>" href="users.php">
                    <i class="bi bi-people me-2"></i>
                    Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['customers.php']) ? 'active' : ''; ?>" href="customers.php">
                    <i class="bi bi-person-circle me-2"></i>
                    Customers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['laundry_services.php']) ? 'active' : ''; ?>" href="laundry_services.php">
                    <i class="bi bi-box-seam me-2"></i>
                    Services
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['orders.php']) ? 'active' : ''; ?>" href="orders.php">
                    <i class="bi bi-receipt me-2"></i>
                    Orders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['order_items.php']) ? 'active' : ''; ?>" href="order_items.php">
                    <i class="bi bi-list-task me-2"></i>
                    Order Items
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['payments.php']) ? 'active' : ''; ?>" href="payments.php">
                    <i class="bi bi-cash me-2"></i>
                    Payments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['deliveries.php']) ? 'active' : ''; ?>" href="deliveries.php">
                    <i class="bi bi-truck me-2"></i>
                    Deliveries
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['notifications.php']) ? 'active' : ''; ?>" href="notifications.php">
                    <i class="bi bi-bell me-2"></i>
                    Notifications
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo in_array(basename($_SERVER['PHP_SELF']), ['activity_logs.php']) ? 'active' : ''; ?>" href="activity_logs.php">
                    <i class="bi bi-journal-text me-2"></i>
                    Activity Logs
                </a>
            </li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item mt-3 pt-3 border-top">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-2 mb-1 text-muted">
                    <span>Admin</span>
                    <a class="link-secondary" href="#" aria-label="Add a new report">
                        <i class="bi bi-plus-circle"></i>
                    </a>
                </h6>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link" href="#">System Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Backup Database</a>
                    </li>
                </ul>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>