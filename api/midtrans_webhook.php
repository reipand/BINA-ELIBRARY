<?php
// Midtrans payment notification handler
// Configure your webhook URL in Midtrans dashboard to point to this script

header('Content-Type: application/json');

$serverKey = getenv('MIDTRANS_SERVER_KEY');
if (!$serverKey) {
    $cfgPath = __DIR__ . '/../secure/midtrans_config.php';
    if (file_exists($cfgPath)) {
        $cfg = include $cfgPath; // returns array
        $serverKey = $cfg['server_key'] ?? '';
    }
}

$rawBody = file_get_contents('php://input');
$headers = getallheaders();
$signature = $headers['X-Signature'] ?? ($headers['X-Signature-Id'] ?? ($headers['X-Midtrans-Signature'] ?? ''));

// Newer Midtrans signature for HTTP notifications uses x-signature (sha512 of body + server key)
$validSignature = hash_equals(hash('sha512', $rawBody . $serverKey), $signature);

// Log helper
$logDir = __DIR__ . '/../storage/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0775, true);
}
$logFile = $logDir . '/midtrans_' . date('Y-m-d') . '.log';

file_put_contents($logFile, date('c') . " RAW: " . $rawBody . "\n", FILE_APPEND);

if (!$validSignature) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

$notif = json_decode($rawBody, true);
if (!is_array($notif)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid payload']);
    exit;
}

// TODO: Map order_id to local records and update status accordingly
// Example statuses: capture, settlement, pending, deny, expire, cancel
$orderId = $notif['order_id'] ?? '';
$transactionStatus = $notif['transaction_status'] ?? '';
$fraudStatus = $notif['fraud_status'] ?? '';

file_put_contents($logFile, date('c') . " order_id=$orderId status=$transactionStatus fraud=$fraudStatus\n", FILE_APPEND);

echo json_encode(['ok' => true]);
?>


