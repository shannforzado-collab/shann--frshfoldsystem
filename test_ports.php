<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$configs = [
    '587-STARTTLS' => function($m) {
        $m->isSMTP(); $m->Host='smtp.gmail.com'; $m->Port=587;
        $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    },
    '465-SMTPS' => function($m) {
        $m->isSMTP(); $m->Host='smtp.gmail.com'; $m->Port=465;
        $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    },
    '25-plain' => function($m) {
        $m->isSMTP(); $m->Host='smtp.gmail.com'; $m->Port=25;
    },
];

echo "=== Port / Auth Strategy Tests ===\n\n";

foreach ($configs as $label => $setup) {
    $mail = new PHPMailer(true);
    $mail->SMTPAuth = true;
    $mail->Username = 'shajanamaettaoy376@gmail.com';
    $mail->Password = 'pqipvxwlcckxcecj';
    $mail->SMTPOptions = ['ssl'=>['verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true]];
    $mail->SMTPDebug = 0;
    $mail->Debugoutput = function(){};

    $setup($mail);

    echo "[$label] Port {$mail->Port}, Auth={$mail->SMTPSecure} ... ";
    try {
        $mail->setFrom('shajanamaettaoy376@gmail.com','Tester');
        $mail->addAddress('shajanamaettaoy376@gmail.com','Self');
        $mail->Subject='SMTP Port Test';
        $mail->Body='test';
        $mail->send();
        echo "SUCCESS\n";
    } catch(Exception $e) {
        echo "FAILED — " . $mail->ErrorInfo . "\n";
    }
}
echo "\nDone.\n";
