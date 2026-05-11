<?php
session_start();
require 'config.php';
$name = $_SESSION['uname'];
$user_id = $_SESSION['id'];
$data = json_decode(file_get_contents("php://input"), true);
$amount = $data['amount'] ?? 1;

function generate_hash(array $data, string $key_id, string $key_secret): string
{
    $values = flatten_and_sort($data);
    $values[] = $key_id;
    $payload = implode("|", $values);

    return hash_hmac('sha256', $payload, $key_secret);
}

function flatten_and_sort(array $data): array
{
    $result = [];

    $flatten_recursive = function ($value) use (&$result, &$flatten_recursive) {
        if ($value === null) return;

        if (is_array($value)) {
            if (array_keys($value) !== range(0, count($value) - 1)) {
                ksort($value);
                foreach ($value as $v) {
                    $flatten_recursive($v);
                }
            } else {
                foreach ($value as $item) {
                    $flatten_recursive($item);
                }
            }
        } else {
            $result[] = (string)$value;
        }
    };

    ksort($data);
    foreach ($data as $value) {
        $flatten_recursive($value);
    }

    return $result;
}

$order_id = 'ORD' . time();

$payload = [
    "client_request_id"=> $order_id,
    "client_customer_id"=> $name. '_' . time(),
    "payment_system"=> "PAYTM",
    "amount"=> (int)$amount,
    "currency"=> "INR",
    "redirect_success_url"=> "https://risexpay.in/success_payment.php",
    "redirect_return_url"=> "https://risexpay.in/success_payment.php",
    "webhook_url" => "https://risexpay.in/paymentliniwebhook.php",
    "notes" => [
        "purpose"=> "monthly subscription",
        "invoice_id"=>"INV-2023-05-001",
    ]
];

$signature = generate_hash($payload, API_KEY, SECRET_KEY);

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.upeeqst.com/api/v1/payment/requests",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-key-id: " . API_KEY,
        "x-signature: " . $signature
    ],
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);


$payment_link = $result['data']['payment_link'] ?? $result['payment_link'] ?? '';
$status = $result['status'] ?? 'pending';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$stmt = $conn->prepare("INSERT INTO orders 
(user_id, order_id, amount, payload, response, status) 
VALUES (?, ?, ?, ?, ?, ?)");

$request_json = json_encode($payload);
$response_json = json_encode($result);

$stmt->bind_param(
    "ssdsss", 
    $user_id,
    $order_id,
    $amount,
    $request_json,
    $response_json,
    $status
);

$stmt->execute();
$stmt->close();
$conn->close();

if (!$result) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid API response",
        "raw" => $response
    ]);
    exit;
}
if (isset($result['error']) || (isset($result['code']) && $result['code'] != 200)) {
    echo json_encode([
        "status" => false,
        "error_code" => $result['code'] ?? '',
        "error" => $result['error'] ?? 'API Error',
        "message" => $result['message'] ?? 'Something went wrong'
    ]);
    exit;
}

echo json_encode([
        "status" => true,
        "payment_link" => $result['data']['payment_link'] ?? $result['payment_link'] ?? ''
]);