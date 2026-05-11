<?php

// load secure keys + signing function
include '/home/u799247705/domains/rockypayz.shop/private/lara_key.php';

$url     = 'https://nxtbanking.ai/api/v1/payout/balance';
$uriPath = '/api/v1/payout/balance';
$method  = 'GET';

// build signature + headers using helper
$sign = laraSign($method, $uriPath, "");

// cURL call
$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "X-Client-ID: " . $sign['clientId'],
        "X-Signature: " . $sign['signature'],
        "X-Timestamp: " . $sign['timestamp'],
        "X-Request-ID: " . $sign['requestId'],
    ],
]);

$response = curl_exec($curl);
curl_close($curl);

// decode
$data = json_decode($response, true);

// output only the balance
echo $data['data']['available_balance'] ?? "0.00";

?>
