<?php
// Get the raw POST data
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Extract request_id and OTP from the request
$request_id = $data['request_id'];
$otp = $data['otp'];

// cURL request for OTP verification
$api_url = "https://api.quickekyc.com/api/v1/aadhaar-v2/submit-otp";

$request_data = array(
    "key" => "08600b6d-e1aa-4b63-b851-47be84653774",
    "request_id" => $request_id,
    "otp" => $otp,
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

$profile_image = $response_data['data']['profile_image'];
$name =  $response_data['data']['full_name'];
$father_name = $response_data['data']['care_of'];
$dob = $response_data['data']['dob'];

$address_data = $response_data['data']['address'];
$address = implode(", ", array_filter([
    "Country: " . $address_data['country'],
    "District: " . $address_data['dist'],
    "State: " . $address_data['state'],
    "Post Office: " . $address_data['po'],
    "Location: " . $address_data['loc'],
    "Village/Town/City: " . $address_data['vtc'],
    "Sub-District: " . $address_data['subdist'],
    "Street: " . $address_data['street'],
    "House: " . $address_data['house'],
    "Landmark: " . $address_data['landmark']
]));


// Check if the response indicates success
if ($response_data['status'] === 'success') {
    echo json_encode(array(
        "message" => "Aadhar Verified",
        "profile_image" => $profile_image,
        "name" => $name,
        "father_name" => $father_name,
        "dob" => $dob,
        "address" => $address
    ));
} else {
    echo json_encode(array("message" => "Aadhar Verification Failed", "details" => $response_data));
}

?>
