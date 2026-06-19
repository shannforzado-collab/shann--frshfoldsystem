<?php
session_start();
require_once 'config.php';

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

// Include PHPMailer
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($contact_number)) $errors[] = "Contact number is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($username)) $errors[] = "Username is required";
    if (strlen($username) < 3) $errors[] = "Username must be at least 3 characters";
    if (empty($password)) $errors[] = "Password is required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";
    
    // Check if username or email exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM customers WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $errors[] = "Username or email already exists";
        }
        $stmt->close();
    }
    
    // Create account
    if (empty($errors)) {
        $hashed_password = md5($password);
        $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, contact_number, address, username, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $contact_number, $address, $username, $hashed_password);
        
        if ($stmt->execute()) {
            // Send welcome email
            $mail = new PHPMailer(true);
            
            try {
                // Server settings
                $mail->SMTPDebug = 0;
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'shajanamaetaoy376@gmail.com';
                $mail->Password = 'pqip vxwl cckx cecj';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
                
                // Recipients
                $mail->setFrom('shajanamaetaoy376@gmail.com', 'FreshFold Laundry');
                $mail->addAddress($email, $first_name . ' ' . $last_name);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Welcome to FreshFold Laundry Services';
                $mail->Body = "
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                        .credentials { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea; }
                        .button { display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; border-radius: 5px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>🧺 Welcome to FreshFold Laundry!</h2>
                        </div>
                        <div class='content'>
                            <p>Dear <strong>$first_name $last_name</strong>,</p>
                            <p>Thank you for registering with FreshFold Laundry Services. Your account has been successfully created.</p>
                            <div class='credentials'>
                                <h3>Your Login Credentials:</h3>
                                <p><strong>Username:</strong> $username</p>
                                <p><strong>Password:</strong> $password</p>
                                <p><strong>Email:</strong> $email</p>
                            </div>
                            <div style='text-align: center; margin: 30px 0;'>
                                <a href='http://localhost/freshfold_laundry/login.php' class='button'>Login to Your Account</a>
                            </div>
                            <p>Best regards,<br><strong>FreshFold Laundry Team</strong></p>
                        </div>
                    </div>
                </body>
                </html>";
                
                $mail->send();
                $success = "Registration successful! Please check your email for your login credentials.";
            } catch (Exception $e) {
                $success = "Registration successful! Your username: $username, Password: $password (Email not sent - Please contact administrator)";
            }
        } else {
            $errors[] = "Registration failed: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FreshFold Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #f5f3ff 0%, #e9d5ff 30%, #f8fafc 100%);
            padding: 40px 20px;
        }
        .register-container {
            max-width: 550px;
            margin: 0 auto;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 48px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .register-header i { font-size: 48px; margin-bottom: 10px; }
        .register-header h1 { font-size: 28px; }
        .register-body { padding: 30px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .input-group { margin-bottom: 15px; position: relative; }
        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .input-group input, .input-group textarea {
            width: 100%;
            padding: 12px 16px 12px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .input-group textarea { padding-top: 12px; resize: vertical; }
        .input-group input:focus, .input-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(102,126,234,0.4); }
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .switch-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .switch-link a { color: #667eea; text-decoration: none; font-weight: 600; }
        @media (max-width: 550px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <i class="fas fa-user-plus"></i>
            <h1>Create Account</h1>
            <p>Join FreshFold Laundry Services</p>
        </div>
        <div class="register-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="margin-left: 20px;"><?php foreach ($errors as $error) echo "<li>$error</li>"; ?></ul>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <br><br>
                    <a href="login.php" style="color:#155724; font-weight:600;">Click here to Login</a>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-row">
                    <div class="input-group"><i class="fas fa-user"></i><input type="text" name="first_name" placeholder="First Name" required></div>
                    <div class="input-group"><i class="fas fa-user"></i><input type="text" name="last_name" placeholder="Last Name" required></div>
                </div>
                <div class="input-group"><i class="fas fa-map-marker-alt"></i><textarea name="address" rows="2" placeholder="Complete Address" required></textarea></div>
                <div class="input-group"><i class="fas fa-phone"></i><input type="tel" name="contact_number" placeholder="Contact Number" required></div>
                <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email Address" required></div>
                <div class="input-group"><i class="fas fa-user-tag"></i><input type="text" name="username" placeholder="Username" required></div>
                <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" id="password" placeholder="Password" required></div>
                <div class="input-group"><i class="fas fa-check-circle"></i><input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required></div>
                <button type="submit" class="btn">Register</button>
            </form>
            <div class="switch-link">Already have an account? <a href="login.php">Login here</a></div>
        </div>
    </div>
</body>
</html>