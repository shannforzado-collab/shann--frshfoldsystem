<?php
require_once 'config.php';

echo "<h1>Admin Setup</h1>";

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>Admin user found. Updating password...</p>";
        $update = $pdo->prepare("UPDATE users SET password = 'admin123' WHERE username = 'admin'");
        $update->execute();
        echo "<p style='color:green'>✅ Admin password updated to: admin123</p>";
    } else {
        echo "<p>Admin user not found. Creating...</p>";
        $insert = $pdo->prepare("INSERT INTO users (username, password, email, first_name, last_name, role, is_active) VALUES ('admin', 'admin123', 'admin@freshfold.com', 'Admin', 'User', 'admin', 1)");
        $insert->execute();
        echo "<p style='color:green'>✅ Admin user created with password: admin123</p>";
    }
    
    // Show all users
    $stmt = $pdo->query("SELECT id, username, password, role FROM users");
    $users = $stmt->fetchAll();
    
    echo "<h3>Current Users:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Role</th></tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<a href='login.php' style='display:inline-block;padding:10px 20px;background:blue;color:white;text-decoration:none;border-radius:5px;'>Go to Login</a>";
    
} catch (PDOException $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>