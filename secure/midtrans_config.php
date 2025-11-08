<?php
// Example config for Midtrans Sandbox. Prefer setting environment variables instead.
// Copy this file, fill with your keys, and ensure permissions are safe.
return [
    'client_key' => getenv('MIDTRANS_CLIENT_KEY') ?: '',
    'server_key' => getenv('MIDTRANS_SERVER_KEY') ?: '',
    'is_production' => false,
];
?>


