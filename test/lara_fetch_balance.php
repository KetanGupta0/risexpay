<?php

$url      = 'https://nxtbanking.ai/api/v1/payout/balance';
$uriPath  = '/api/v1/payout/balance'; 
$method   = 'GET';

$clientId  = "client_4c885e0f15641d40acb490e9779b769a89cc9cee747efc94";
$secretKey = "sk_1dc0e3e406bc0ab3ad894960a32905b6205ee3db7c9784df2db09d267e9b8943";

$timestamp = time();
$requestId = 'req_' . time() . '_' . bin2hex(random_bytes(8));

// GET request → body = empty string
$body = "";

// Correct signing format
$stringToSign = "$method|$uriPath|$timestamp|$body";
$signature    = hash_hmac('sha256', $stringToSign, $secretKey);

// cURL Setup
$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "X-Client-ID: $clientId",
        "X-Signature: $signature",
        "X-Timestamp: $timestamp",
        "X-Request-ID: $requestId",
    ],
]);

$api_response = curl_exec($curl);

// cURL error handling
if ($api_response === false) {
    echo json_encode([
        "status" => false,
        "msg"    => "cURL Error: " . curl_error($curl)
    ]);
    curl_close($curl);
    exit;
}

curl_close($curl);

// JSON decode
$responseArray = json_decode($api_response, true);

// JSON decode error handling
if ($responseArray === null && json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "status" => false,
        "msg"    => "JSON decode failed: " . json_last_error_msg(),
        "raw"    => $api_response
    ]);
    exit;
}

// SUCCESS
echo json_encode($responseArray);
?>
