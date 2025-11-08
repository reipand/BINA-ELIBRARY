<?php
// Endpoint: POST -> returns Snap transaction token
header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';

// Load Midtrans credentials
$serverKey = getenv('MIDTRANS_SERVER_KEY');
$isProd = false; // sandbox
if (!$serverKey) {
    $cfgPath = __DIR__ . '/../secure/midtrans_config.php';
    if (file_exists($cfgPath)) {
        $cfg = include $cfgPath; // returns array
        $serverKey = $cfg['server_key'] ?? '';
        $isProd = (bool)($cfg['is_production'] ?? false);
    }
}

if (empty($serverKey)) {
    http_response_code(500);
    echo json_encode(['error' => 'Midtrans server key not configured']);
    exit;
}

// Validate input
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$orderId = $input['order_id'] ?? ('PERPUS-' . time());
$grossAmount = (int)($input['gross_amount'] ?? 0);
$customerName = trim($input['customer_name'] ?? '');
$customerEmail = trim($input['customer_email'] ?? '');

if ($grossAmount <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'gross_amount must be > 0']);
    exit;
}

// Build request to Midtrans Snap
$payload = [
    'transaction_details' => [
        'order_id' => $orderId,
        'gross_amount' => $grossAmount
    ],
    'customer_details' => [
        'first_name' => $customerName ?: 'Guest',
        'email' => $customerEmail ?: 'guest@example.com'
    ]
];

$url = ($isProd ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com') . '/snap/v1/transactions';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode($serverKey . ':')
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($response === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to connect to Midtrans']);
    exit;
}
curl_close($ch);

http_response_code($httpCode);
echo $response;
?>


