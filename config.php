<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'freshfold_laundry';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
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

// Create tables if they don't exist
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(50),
    role ENUM('admin', 'staff') DEFAULT 'staff',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS customers (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS laundry_services (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(150) NOT NULL,
    description TEXT,
    price_per_kg DECIMAL(10,2) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    customer_id INT(11) NOT NULL,
    service_type INT(11) NOT NULL,
    laundry_type VARCHAR(100) NOT NULL,
    weight_kg DECIMAL(10,2) NOT NULL,
    quantity INT(11) DEFAULT 1,
    pickup_date DATETIME NOT NULL,
    delivery_date DATETIME,
    total_price DECIMAL(10,2) NOT NULL,
    payment_status ENUM('Paid', 'Unpaid', 'Partially Paid') DEFAULT 'Unpaid',
    order_status ENUM('Scheduled', 'Picked Up', 'In Process', 'Ready for Delivery', 'Delivered') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (service_type) REFERENCES laundry_services(id)
)";
$conn->query($sql);

// Insert default admin if not exists (using MD5 for compatibility)
$checkAdmin = "SELECT id FROM users WHERE username = 'admin'";
$result = $conn->query($checkAdmin);
if ($result->num_rows == 0) {
    $hashed_password = md5('admin123');
    $insertAdmin = "INSERT INTO users (username, password, email, first_name, last_name, role, is_active) 
                    VALUES ('admin', '$hashed_password', 'admin@freshfold.com', 'Admin', 'User', 'admin', 1)";
    $conn->query($insertAdmin);
}

// Insert sample services if none exist
$checkServices = "SELECT id FROM laundry_services LIMIT 1";
$result = $conn->query($checkServices);
if ($result->num_rows == 0) {
    $insertServices = "INSERT INTO laundry_services (service_name, description, price_per_kg, is_active) VALUES
        ('Regular Wash', 'Standard washing service with quality detergent', 50.00, 1),
        ('Premium Wash', 'Premium washing with fabric softener and perfume', 75.00, 1),
        ('Dry Cleaning', 'Professional dry cleaning for delicate fabrics', 100.00, 1),
        ('Iron Only', 'Professional ironing and folding service', 30.00, 1),
        ('Express Service', 'Same day service (additional fee applies)', 120.00, 1)";
    $conn->query($insertServices);
}

date_default_timezone_set('Asia/Manila');
?>