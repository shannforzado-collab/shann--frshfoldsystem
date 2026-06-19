<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO laundry_services (service_name, description, price_per_kg, is_active) VALUES (?, ?, ?, 1)");
        $stmt->bind_param("ssd", $_POST['service_name'], $_POST['description'], $_POST['price_per_kg']);
        if ($stmt->execute()) {
            $message = "Service added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
    elseif ($action === 'edit') {
        $stmt = $conn->prepare("UPDATE laundry_services SET service_name=?, description=?, price_per_kg=?, is_active=? WHERE id=?");
        $is_active = isset($_POST['is_active']) ? $_POST['is_active'] : 1;
        $stmt->bind_param("ssdii", $_POST['service_name'], $_POST['description'], $_POST['price_per_kg'], $is_active, $_POST['id']);
        if ($stmt->execute()) {
            $message = "Service updated successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
    elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM laundry_services WHERE id = ?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            $message = "Service deleted successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search != '') {
    $searchParam = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM laundry_services WHERE service_name LIKE ? OR description LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $services = $stmt->get_result();
} else {
    $services = $conn->query("SELECT * FROM laundry_services ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - FreshFold Laundry</title>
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
            <a href="services.php" class="nav-item active"><i class="fas fa-box"></i><span>Services</span></a>
            <a href="orders.php" class="nav-item"><i class="fas fa-receipt"></i><span>Orders</span></a>
            <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Laundry Services</h1>
                <p>Manage your service offerings and pricing</p>
            </div>
            <div class="user-menu">
                <div class="user-avatar"><?php echo isset($_SESSION['fullname']) ? strtoupper(substr($_SESSION['fullname'], 0, 1)) : 'A'; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-search"></i> Search Services</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="search-bar">
                    <input type="text" name="search" placeholder="Search by service name..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search != ''): ?><a href="services.php" class="btn" style="background:rgba(255,255,255,0.1); color:white;">Reset</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Add New Service</h3>
                <button class="btn btn-primary" onclick="openAddModal()"><i class="fas fa-plus"></i> Add Service</button>
            </div>
        </div>

        <?php if ($message != ''): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><h3><i class="fas fa-list"></i> Services List</h3></div>
            <div style="overflow-x: auto;">
                <table>
                    <thead><tr><th>ID</th><th>Service Name</th><th>Description</th><th>Price/Kg</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if ($services && $services->num_rows > 0): ?>
                            <?php while($row = $services->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                                <td><?php echo htmlspecialchars(substr(isset($row['description']) ? $row['description'] : '', 0, 50)); ?></td>
                                <td>₱<?php echo number_format($row['price_per_kg'], 2); ?></td>
                                <td><span class="badge <?php echo $row['is_active'] ? 'badge-success' : 'badge-danger'; ?>"><?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick='editService(<?php echo json_encode($row); ?>)'><i class="fas fa-edit"></i> Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteService(<?php echo $row['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center;">No services found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add Service</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" id="serviceForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="serviceId">
                    <div class="form-group"><label>Service Name *</label><input type="text" name="service_name" id="serviceName" class="form-control" required></div>
                    <div class="form-group"><label>Description</label><textarea name="description" id="description" class="form-control" rows="3"></textarea></div>
                    <div class="form-group"><label>Price per Kg (₱) *</label><input type="number" name="price_per_kg" id="pricePerKg" class="form-control" step="0.01" required></div>
                    <div class="form-group"><label>Status</label><select name="is_active" id="isActive" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background:rgba(255,255,255,0.1);" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Service</button>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" id="deleteForm"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" id="deleteId"></form>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = 'Add Service';
            document.getElementById('formAction').value = 'add';
            document.getElementById('serviceId').value = '';
            document.getElementById('serviceName').value = '';
            document.getElementById('description').value = '';
            document.getElementById('pricePerKg').value = '';
            document.getElementById('isActive').value = '1';
            document.getElementById('serviceModal').style.display = 'flex';
        }
        function editService(service) {
            document.getElementById('modalTitle').innerHTML = 'Edit Service';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('serviceId').value = service.id;
            document.getElementById('serviceName').value = service.service_name;
            document.getElementById('description').value = service.description ? service.description : '';
            document.getElementById('pricePerKg').value = service.price_per_kg;
            document.getElementById('isActive').value = service.is_active;
            document.getElementById('serviceModal').style.display = 'flex';
        }
        function deleteService(id) { if(confirm('Delete this service?')) { document.getElementById('deleteId').value = id; document.getElementById('deleteForm').submit(); } }
        function closeModal() { document.getElementById('serviceModal').style.display = 'none'; }
        window.onclick = function(e) { if(e.target == document.getElementById('serviceModal')) closeModal(); }
    </script>
</body>
</html>