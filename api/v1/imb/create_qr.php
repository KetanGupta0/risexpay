<?php
/**
 * IMB QR Code Generator API
 * Endpoint: POST /api/v1/imb/create_qr.php
 * 
 * Generates QR code from UPI/BHIM links
 * Desktop users get QR image, mobile users get direct payment app links
 */

include '../connection.php';
include '../imb_config.php';

header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Only POST requests are allowed"
    ]);
    exit;
}

// Get POST data
$postData = file_get_contents("php://input");
$data = json_decode($postData, true);

if ($data === null && !empty($_POST)) {
    $data = $_POST;
}

// Validate required fields
if (empty($data['mid']) || empty($data['apikey']) || empty($data['upi_link'])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields: mid, apikey, upi_link"
    ]);
    exit;
}

$mid = $data['mid'];
$apikey = $data['apikey'];
$upi_link = $data['upi_link'];
$device_type = $data['device_type'] ?? 'desktop'; // desktop or mobile

// Validate merchant credentials
$query = "SELECT id, payin_status FROM newusr WHERE mid = ? AND api_key = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database error: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("ss", $mid, $apikey);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo json_encode([
        "status" => false,
        "message" => "Invalid merchant ID or API key"
    ]);
    $stmt->close();
    exit;
}

$checkUser = $result->fetch_assoc();
$payin_status = $checkUser['payin_status'];
$stmt->close();

if($payin_status != "active"){
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Payin service is not active. Please contact admin."
    ]);
    exit;
}

// For mobile devices, return the direct payment links
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$is_mobile = (bool) preg_match('/android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i', $user_agent);

if ($is_mobile || $device_type === 'mobile') {
    // Return payment app links directly
    http_response_code(200);
    echo json_encode([
        "status" => true,
        "message" => "Mobile device detected - use payment apps directly",
        "device_type" => "mobile",
        "data" => [
            "upi_link" => $upi_link,
            "googleplay_upi" => $upi_link, // Google Pay
            "phonepe_upi" => str_replace('upi://', 'upi://', $upi_link), // PhonePe
            "paytm_link" => str_replace('upi://', 'paytmmp://', $upi_link), // Paytm
            "bhim_link" => $upi_link, // BHIM
            "apps_available" => ['Google Pay', 'PhonePe', 'Paytm', 'BHIM']
        ]
    ]);
    exit;
}

// For desktop, generate QR code
if ($device_type === 'desktop' || !$is_mobile) {
    // Prepare IMB API request for QR code generation
    $imb_qr_request = [
        "bhim" => $upi_link
    ];

    // Make cURL request to IMB API
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => IMB_CREATE_QR_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => IMB_API_TIMEOUT,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($imb_qr_request),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
        ],
    ]);

    $api_response = curl_exec($curl);
    $curl_error = curl_error($curl);
    curl_close($curl);

    // Handle cURL errors
    if ($curl_error) {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "message" => "QR generation failed: $curl_error",
            "fallback_upi_link" => $upi_link
        ]);
        exit;
    }

    // Parse IMB response
    $imb_response = json_decode($api_response, true);

    if (!$imb_response || !isset($imb_response['status'])) {
        http_response_code(502);
        echo json_encode([
            "status" => false,
            "message" => "Invalid response from IMB QR API",
            "fallback_upi_link" => $upi_link
        ]);
        exit;
    }

    if ($imb_response['status'] !== true) {
        http_response_code(400);
        echo json_encode([
            "status" => false,
            "message" => $imb_response['message'] ?? "QR generation failed",
            "fallback_upi_link" => $upi_link
        ]);
        exit;
    }

    $qr_link = $imb_response['qr_link'] ?? null;

    if (!$qr_link) {
        http_response_code(502);
        echo json_encode([
            "status" => false,
            "message" => "No QR link in response",
            "fallback_upi_link" => $upi_link
        ]);
        exit;
    }

    http_response_code(200);
    echo json_encode([
        "status" => true,
        "message" => "QR code generated successfully",
        "device_type" => "desktop",
        "data" => [
            "qr_link" => $qr_link,
            "qr_image_url" => $qr_link,
            "upi_link" => $upi_link,
            "generated_at" => date('Y-m-d H:i:s')
        ]
    ]);
    exit;
}

$conn->close();
?>
