<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/smtp_test.log');

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "=== PHPMailer SMTP Test ===\n";
echo "PHP Version: " . phpversion() . "\n";
echo "PHPMailer loaded: OK\n\n";

$mail = new PHPMailer(true);

try {
    echo "[1] Configuring SMTP...\n";
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'shajanamaettaoy376@gmail.com';
    $mail->Password   = 'pqipvxwlcckxcecj';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        )
    );
    $mail->SMTPDebug  = 2;
    $mail->Debugoutput = function($str, $level) {
        echo "[DEBUG L$level] $str\n";
    };

    echo "[2] Setting From and To...\n";
    $mail->setFrom('shajanamaettaoy376@gmail.com', 'FreshFold Laundry');
    $mail->addAddress('shajanamaettaoy376@gmail.com', 'Test Recipient');
    $mail->isHTML(false);
    $mail->Subject = 'SMTP Test - FreshFold Laundry';
    $mail->Body    = "This is a test email.\n\nIf you receive this, SMTP is working.";

    echo "[3] Sending...\n";
    $mail->send();
    echo "[4] SUCCESS - Email sent!\n";
} catch (Exception $e) {
    echo "[ERROR] PHPMailer Exception:\n";
    echo "  Message : " . $mail->ErrorInfo . "\n";
    $smtp = $mail->getSMTPInstance();
    $err  = $smtp instanceof SMTP ? $smtp->getError() : array();
    if (!empty($err['error'])) {
        echo "  SMTP code: " . $err['error'] . "\n";
        echo "  SMTP msg : " . $err['detail'] . "\n";
    }
} catch (Exception $t) {
    echo "[ERROR] Throwable: " . $t->getMessage() . "\n";
    echo "  File  : " . $t->getFile() . ":" . $t->getLine() . "\n";
}
