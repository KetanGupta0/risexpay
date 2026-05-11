<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['pan'])) {
    echo json_encode(["error" => "PAN number missing"]);
    exit;
}

$pan = strtoupper(trim($input['pan']));

$api_url = "https://api.quickekyc.com/api/v1/pan/pan";

$request_data = [
    "key" => "08600b6d-e1aa-4b63-b851-47be84653774",
    "id_number" => $pan
];

$ch = curl_init($api_url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($request_data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json']
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    curl_close($ch);
    exit;
}
curl_close($ch);

// decode & return API response
$response_data = json_decode($response, true);
echo json_encode($response_data);
