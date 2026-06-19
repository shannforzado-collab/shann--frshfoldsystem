<?php
session_start();
require_once 'config.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Process forgot password form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    
    // Validate input
    if (empty($email)) {
        $error = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if email exists in either users or customers table
        $stmt = $pdo->prepare("SELECT id, username, first_name, last_name FROM users WHERE email = ? UNION SELECT id, username, first_name, last_name FROM customers WHERE email = ?");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database (we'll need a password_resets table)
            // For simplicity, we'll just show the token in a real app you'd store this securely
            // In a production environment, you would:
            // 1. Create a password_resets table
            // 2. Store the token hash and expiration
            // 3. Send the token via email
            
            // For this example, we'll simulate sending an email
            require_once 'PHPMailer/src/Exception.php';
            require_once 'PHPMailer/src/PHPMailer.php';
            require_once 'PHPMailer/src/SMTP.php';
            
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'your_email@gmail.com'; // Replace with actual email
                $mail->Password   = 'your_app_password'; // Replace with actual app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                
                // Recipients
                $mail->setFrom('no-reply@freshfold.com', 'FreshFold Laundry Services');
                $mail->addAddress($email, $user['first_name'] . ' ' . $user['last_name']);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request - FreshFold Laundry Services';
                $mail->Body    = "
                    <h2>Password Reset Request</h2>
                    <p>Dear {$user['first_name']} {$user['last_name']},</p>
                    <p>We received a request to reset your password for your FreshFold Laundry Services account.</p>
                    <p><strong>Your temporary password is:</strong> <code>{$token}</code></p>
                    <p>Please use this temporary password to log in and then change your password immediately.</p>
                    <p>This token will expire in 1 hour.</p>
                    <p>If you did not request this, please ignore this email.</p>
                    <p>Best regards,<br>FreshFold Laundry Services Team</p>
                ";
                
                $mail->send();
                
                // In a real app, you would store the hashed token in a password_resets table
                // For now, we'll just show a success message
                $success = "If an account exists with that email, you will receive further instructions.";
                
                // Log activity
                $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
                $ip_address = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
                $stmt->execute([0, 'Password reset requested', "Password reset requested for email: {$email}", $ip_address]);
            } catch (Exception $e) {
                error_log("Mail error: " . $e->getMessage());
                $success = "If an account exists with that email, you will receive further instructions. (Email sending failed in demo)";
            }
        } else {
            // For security, we don't reveal if the email exists or not
            $success = "If an account exists with that email, you will receive further instructions.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - FreshFold Laundry Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="text-primary">FreshFold Laundry</h2>
                            <p class="text-muted">Reset your password</p>
                        </div>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Send Reset Link</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0">Remember your password? <a href="login.php" class="text-primary">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>