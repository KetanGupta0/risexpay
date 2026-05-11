<?php
/**
 * IMB Create Order API
 * Endpoint: POST /api/v1/imb/create_order.php
 * 
 * Creates a payment order with IMB gateway
 * Returns payment URLs for different payment methods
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

// Handle form data if JSON not provided
if ($data === null && !empty($_POST)) {
    $data = $_POST;
}

// Validate required fields
$required_fields = ['mid', 'apikey', 'amount', 'customer_mobile', 'redirect_url'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (empty($data[$field] ?? null)) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields: " . implode(", ", $missing_fields),
        "required_fields" => $required_fields,
        "payload" => $data
    ]);
    exit;
}

$mid = $data['mid'];
$apikey = $data['apikey'];
$amount = floatval($data['amount']);
$customer_mobile = preg_replace('/\D/', '', $data['customer_mobile']); // Remove non-digits
$redirect_url = $data['redirect_url'];
$remark1 = $data['remark1'] ?? '';
$remark2 = $data['remark2'] ?? '';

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

$user = $result->fetch_assoc();
$usr_id = $user['id'];
$payin_status = $user['payin_status'];
$stmt->close();

if($payin_status != "active"){
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Payin service is not active. Please contact admin."
    ]);
    exit;
}

// Validate amount
if ($amount < IMB_MIN_AMOUNT || $amount > IMB_MAX_AMOUNT) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Invalid amount. Allowed range: ₹" . IMB_MIN_AMOUNT . " to ₹" . IMB_MAX_AMOUNT
    ]);
    exit;
}

// Validate mobile number
if (strlen($customer_mobile) !== 10 || !is_numeric($customer_mobile)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Invalid mobile number. Must be 10 digits"
    ]);
    exit;
}

// Generate unique order ID
$order_id = 'ORD_' . $usr_id . '_' . time() . '_' . rand(1000, 9999);

// Prepare IMB API request
$imb_request_data = [
    'customer_mobile' => $customer_mobile,
    'user_token' => IMB_USER_TOKEN,
    'amount' => (string)$amount,
    'order_id' => $order_id,
    'redirect_url' => $redirect_url,
    'remark1' => $remark1,
    'remark2' => $remark2
];

// Make cURL request to IMB API
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => IMB_CREATE_ORDER_URL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => IMB_API_TIMEOUT,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $imb_request_data,
]);

$api_response = curl_exec($curl);
$curl_error = curl_error($curl);
curl_close($curl);

// Handle cURL errors
if ($curl_error) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "API connection error: $curl_error",
        "order_id" => $order_id
    ]);
    exit;
}

// Parse IMB response
$imb_response = json_decode($api_response, true);

if (!$imb_response || !isset($imb_response['status'])) {
    http_response_code(502);
    echo json_encode([
        "status" => false,
        "message" => "Invalid response from IMB gateway",
        "order_id" => $order_id,
        "raw_response" => substr($api_response, 0, 500)
    ]);
    exit;
}

if ($imb_response['status'] !== true) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => $imb_response['message'] ?? "Order creation failed",
        "order_id" => $order_id
    ]);
    exit;
}

// Extract IMB response data
$result_data = $imb_response['result'] ?? [];
$imb_order_id = $result_data['orderId'] ?? null;
$payment_url = $result_data['payment_url'] ?? null;
$paytm_link = $result_data['paytm_link'] ?? null;
$bhim_link = $result_data['bhim_link'] ?? null;
$check_link = $result_data['check_link'] ?? null;

if (!$imb_order_id || !$payment_url) {
    http_response_code(502);
    echo json_encode([
        "status" => false,
        "message" => "Missing required data in IMB response",
        "order_id" => $order_id
    ]);
    exit;
}

// Store order in database
$insert_query = "
    INSERT INTO imb_orders 
    (usr_id, order_id, imb_order_id, amount, customer_mobile, payment_url, paytm_link, bhim_link, check_link, status, api_request, api_response)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING', ?, ?)
";

$stmt = $conn->prepare($insert_query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database error",
        "order_id" => $order_id,
        "error" => $conn->error
    ]);
    exit;
}

$api_request_json = json_encode($imb_request_data);
$api_response_json = $api_response;

$stmt->bind_param(
    "issdsssssss",
    $usr_id,
    $order_id,
    $imb_order_id,
    $amount,
    $customer_mobile,
    $payment_url,
    $paytm_link,
    $bhim_link,
    $check_link,
    $api_request_json,
    $api_response_json
);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Failed to save order",
        "order_id" => $order_id,
        "error" => $stmt->error
    ]);
    $stmt->close();
    exit;
}

$stmt->close();

// Log to activity
$activity_query = "
    INSERT INTO imb_activity_log (usr_id, order_id, action, ip_address, details)
    VALUES (?, ?, 'order_created', ?, ?)
";

$activity_stmt = $conn->prepare($activity_query);
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$details = "Order created for amount ₹$amount";

$activity_stmt->bind_param("isss", $usr_id, $order_id, $ip, $details);
$activity_stmt->execute();
$activity_stmt->close();

// Return success response
http_response_code(200);
echo json_encode([
    "status" => true,
    "message" => "Order created successfully",
    "data" => [
        "order_id" => $order_id,
        "imb_order_id" => $imb_order_id,
        "amount" => $amount,
        "payment_url" => $payment_url,
        "paytm_link" => $paytm_link,
        "bhim_link" => $bhim_link,
        "check_link" => $check_link,
        "created_at" => date('Y-m-d H:i:s')
    ]
]);

$conn->close();
?>
