<?php
// Get the raw POST data
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Extract Aadhar number from the request
$aadhar = $data['aadhar'];

// cURL request for OTP generation
$api_url = "https://api.quickekyc.com/api/v1/aadhaar-v2/generate-otp";

$request_data = array(
    "key" => "08600b6d-e1aa-4b63-b851-47be84653774",
    "id_number" => $aadhar,
);

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen(json_encode($request_data))
));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(array("error" => curl_error($ch)));
    curl_close($ch);
    exit;
}

curl_close($ch);
$response_data = json_decode($response, true);

// Return the response to the frontend
echo json_encode($response_data);
?>
