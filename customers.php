<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// MD5 compatibility for older PHP versions
if (!function_exists('password_hash')) {
    function password_hash($password) {
        return md5($password);
    }
}
if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {
        return md5($password) === $hash;
    }
}

$message = '';
$messageType = '';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add') {
        $random_password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        $hashed_password = md5($random_password);
        
        $stmt = $conn->prepare("INSERT INTO customers (username, password, email, first_name, last_name, contact_number, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("ssssss", $_POST['username'], $hashed_password, $_POST['email'], $_POST['first_name'], $_POST['last_name'], $_POST['contact_number']);
        if ($stmt->execute()) {
            $message = "Customer added successfully! Temporary password: " . $random_password;
            $messageType = 'success';
        } else {
            $message = "Error: " . $conn->error;
            $messageType = 'error';
        }
        $stmt->close();
    }
    elseif ($action === 'edit') {
        $stmt = $conn->prepare("UPDATE customers SET username=?, email=?, first_name=?, last_name=?, contact_number=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssi", $_POST['username'], $_POST['email'], $_POST['first_name'], $_POST['last_name'], $_POST['contact_number'], $_POST['status'], $_POST['id']);
        if ($stmt->execute()) {
            $message = "Customer updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error: " . $conn->error;
            $messageType = 'error';
        }
        $stmt->close();
    }
    elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            $message = "Customer deleted successfully!";
            $messageType = 'success';
        } else {
            $message = "Error: " . $conn->error;
            $messageType = 'error';
        }
        $stmt->close();
    }
}

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search != '') {
    $searchParam = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM customers WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR username LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ssss", $searchParam, $searchParam, $searchParam, $searchParam);
    $stmt->execute();
    $customers = $stmt->get_result();
} else {
    $customers = $conn->query("SELECT * FROM customers ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - FreshFold Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f0f1a;
            overflow-x: hidden;
        }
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
        .logout-btn:hover { background: rgba(239,68,68,0.15); color: #ef4444; }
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
            margin-bottom: 24px; overflow: hidden;
        }
        .card-header {
            padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; justify-content: space-between; align-items: center;
        }
        .card-header h3 { color: white; font-size: 18px; font-weight: 600; }
        .card-body { padding: 24px; }
        .btn {
            padding: 10px 20px; border: none; border-radius: 12px; cursor: pointer;
            font-weight: 600; transition: all 0.3s; font-size: 14px;
        }
        .btn-primary { background: linear-gradient(135deg, #646cff, #b76eff); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(100,108,255,0.4); }
        .btn-danger { background: rgba(239,68,68,0.8); color: white; }
        .btn-warning { background: rgba(245,158,11,0.8); color: white; }
        .btn-sm { padding: 6px 14px; font-size: 12px; }
        .search-bar { display: flex; gap: 12px; margin-bottom: 20px; }
        .search-bar input {
            flex: 1; padding: 12px 16px; background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
            color: white; font-size: 14px;
        }
        .search-bar input:focus { outline: none; border-color: #646cff; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 500; }
        .form-control {
            width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
            color: white; font-size: 14px;
        }
        .form-control:focus { outline: none; border-color: #646cff; }
        select.form-control { color: white; }
        select.form-control option { background: #1a1a2e; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 16px; color: rgba(255,255,255,0.5); font-weight: 500; font-size: 13px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        td { padding: 16px; color: rgba(255,255,255,0.9); font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        tr:hover td { background: rgba(255,255,255,0.03); }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-success { background: rgba(16,185,129,0.2); color: #10b981; }
        .badge-danger { background: rgba(239,68,68,0.2); color: #ef4444; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; }
        .alert-success { background: rgba(16,185,129,0.15); color: #10b981; border-left: 3px solid #10b981; }
        .alert-error { background: rgba(239,68,68,0.15); color: #ef4444; border-left: 3px solid #ef4444; }
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7); z-index: 2000; justify-content: center; align-items: center;
        }
        .modal-content { background: #1a1a2e; border-radius: 24px; width: 500px; max-width: 90%; border: 1px solid rgba(255,255,255,0.1); }
        .modal-header { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; }
        .modal-header h3 { color: white; }
        .modal-body { padding: 24px; }
        .modal-footer { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: flex-end; gap: 12px; }
        .close-modal { cursor: pointer; font-size: 24px; color: rgba(255,255,255,0.5); }
        .text-muted { color: rgba(255,255,255,0.4); font-size: 12px; }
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
            <a href="customers.php" class="nav-item active"><i class="fas fa-users"></i><span>Customers</span></a>
            <a href="services.php" class="nav-item"><i class="fas fa-box"></i><span>Services</span></a>
            <a href="orders.php" class="nav-item"><i class="fas fa-receipt"></i><span>Orders</span></a>
            <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Customers Management</h1>
                <p>Manage your customer list, add new clients, and update customer details</p>
            </div>
            <div class="user-menu">
                <div class="user-avatar"><?php echo isset($_SESSION['fullname']) ? strtoupper(substr($_SESSION['fullname'], 0, 1)) : 'A'; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-search"></i> Search Customers</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="search-bar">
                    <input type="text" name="search" placeholder="Search by name, email or username..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search != ''): ?><a href="customers.php" class="btn" style="background:rgba(255,255,255,0.1); color:white;">Reset</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user-plus"></i> Add New Customer</h3>
                <button class="btn btn-primary" onclick="openAddModal()"><i class="fas fa-plus"></i> Add Customer</button>
            </div>
        </div>

        <?php if ($message != ''): ?>
            <div class="alert alert-<?php echo $messageType == 'success' ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><h3><i class="fas fa-list"></i> Customer List</h3></div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Username</th><th>Name</th><th>Email</th><th>Contact</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($customers && $customers->num_rows > 0): ?>
                            <?php while($row = $customers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                                <td><span class="badge <?php echo $row['status'] == 'active' ? 'badge-success' : 'badge-danger'; ?>"><?php echo $row['status']; ?></span></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick='editCustomer(<?php echo json_encode($row); ?>)'><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteCustomer(<?php echo $row['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align:center;">No customers found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="customerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add Customer</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" id="customerForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="customerId">
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" id="firstName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" id="lastName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Number *</label>
                        <input type="text" name="contact_number" id="contactNumber" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group" style="background:rgba(255,255,255,0.05); padding:12px; border-radius:12px;">
                        <small class="text-muted"><i class="fas fa-info-circle"></i> Password is auto-generated and will be shown after adding</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background:rgba(255,255,255,0.1);" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Customer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form -->
    <form method="POST" id="deleteForm"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" id="deleteId"></form>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = 'Add Customer';
            document.getElementById('formAction').value = 'add';
            document.getElementById('customerId').value = '';
            document.getElementById('username').value = '';
            document.getElementById('email').value = '';
            document.getElementById('firstName').value = '';
            document.getElementById('lastName').value = '';
            document.getElementById('contactNumber').value = '';
            document.getElementById('status').value = 'active';
            document.getElementById('customerModal').style.display = 'flex';
        }
        function editCustomer(customer) {
            document.getElementById('modalTitle').innerHTML = 'Edit Customer';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('customerId').value = customer.id;
            document.getElementById('username').value = customer.username;
            document.getElementById('email').value = customer.email;
            document.getElementById('firstName').value = customer.first_name;
            document.getElementById('lastName').value = customer.last_name;
            document.getElementById('contactNumber').value = customer.contact_number;
            document.getElementById('status').value = customer.status;
            document.getElementById('customerModal').style.display = 'flex';
        }
        function deleteCustomer(id) {
            if(confirm('Are you sure you want to delete this customer?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
        function closeModal() {
            document.getElementById('customerModal').style.display = 'none';
        }
        window.onclick = function(e) {
            if(e.target == document.getElementById('customerModal')) closeModal();
        }
    </script>
</body>
</html>