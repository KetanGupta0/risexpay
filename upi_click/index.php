<?php

require 'config.php';

function generate_hash(array $data, string $key_id, string $key_secret): string
{
    $values = flatten_and_sort($data);
    $values[] = $key_id;
    $payload = implode("|", $values);

    $digest = hash_hmac(
        'sha256',
        $payload,
        $key_secret
    );

    return $digest;
}

function flatten_and_sort(array $data): array
{
    $result = [];

    $flatten_recursive = function ($value) use (&$result, &$flatten_recursive) {
        if ($value === null) {
            return;
        }
        if (is_array($value)) {
            // Check if it's an associative array (dict) or a numerically indexed array (list)
            if (array_keys($value) !== range(0, count($value) - 1)) { // Associative array
                ksort($value); // Sort by key
                foreach ($value as $k => $v) {
                    $flatten_recursive($v);
                }
            } else { // Numerically indexed array (list)
                foreach ($value as $item) {
                    $flatten_recursive($item);
                }
            }
        } else {
            $result[] = (string)$value;
        }
    };

    ksort($data);
    foreach ($data as $key => $value) {
        $flatten_recursive($value);
    }

    return $result;
}


$order_id = 'ORD' . time();

$payload = [
    "client_request_id"=> $order_id,
    "client_customer_id"=> "Rahul_12345",
    "payment_system"=> "PAYTM",
    "amount"=> 1,
    "currency"=> "INR",
    "redirect_success_url"=> "https://google.com",
    "redirect_return_url"=> "https://google.com",
        "notes" => [
            "purpose"=> "monthly subscription",
            "invoice_id"=>"INV-2023-05-001",
            
         ]
    ];
    

$signature = generate_hash($payload, API_KEY, SECRET_KEY);

$payload = json_encode($payload, JSON_UNESCAPED_SLASHES);

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.upeeqst.com/api/v1/payment/requests",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-key-id: " . API_KEY,
        "x-signature: " . $signature
    ],
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Curl Error: ' . curl_error($ch);
} else {
    echo $response;
}

curl_close($ch);