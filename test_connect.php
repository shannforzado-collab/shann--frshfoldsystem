<?php
// Quick connectivity check — smtp.gmail.com:587
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "=== smtp.gmail.com:587 Connectivity Test ===\n";

$host = 'smtp.gmail.com';
$port = 587;

echo "[1] DNS resolve & TCP connect...\n";
$socket = @fsockopen($host, $port, $errno, $errstr, 10);
if (!$socket) {
    echo "  FAILED: $errstr (code $errno)\n";
} else {
    echo "  OK — connected.\n";
    $line = fgets($socket, 1024);
    echo "  Banner: $line";
    fclose($socket);
}

echo "\n[2] PHP OpenSSL check...\n";
$ok = extension_loaded('openssl') && function_exists('stream_socket_client');
echo "  OpenSSL extension: " . ($ok ? 'LOADED' : 'MISSING') . "\n";

echo "\n[3] STARTTLS via stream_socket_client...\n";
@fsockopen($host, $port, $e1, $e2, 10);
$ctx = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
$sock = @stream_socket_client("ssl://$host:$port", $e3, $e4, 10, STREAM_CLIENT_CONNECT, $ctx);
if ($sock) {
    echo "  OK — TLS on $host:$port works.\n";
    fclose($sock);
} else {
    echo "  FAILED: $e4 (code $e3)\n";
}
echo "\n=== Complete ===\n";
