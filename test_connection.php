<?php
// test_connection.php
require_once 'config.php';

echo "<h1>Database Connection Test</h1>";
echo "<p>Folder: " . __DIR__ . "</p>";

try {
    // Test connection
    $stmt = $pdo->query("SELECT DATABASE() as current_db");
    $result = $stmt->fetch();
    echo "<p style='color: green;'>✅ Connected to database: " . $result['current_db'] . "</p>";
    
    // Test users table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch()['count'];
    echo "<p>📊 Users table: " . $count . " records</p>";
    
    // Test customers table  
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM customers");
    $count = $stmt->fetch()['count'];
    echo "<p>📊 Customers table: " . $count . " records</p>";
    
    // Test laundry_services table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM laundry_services");
    $count = $stmt->fetch()['count'];
    echo "<p>📊 Laundry Services: " . $count . " records</p>";
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>✅ Database connection is working properly!</p>";
    echo "<a href='login.php' style='display: inline-block; padding: 10px 20px; background: blue; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure your database name in config.php is: <strong>freshfold_laundry</strong></p>";
}
?>