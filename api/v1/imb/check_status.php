<?php
/**
 * IMB Check Order Status API
 * Endpoint: POST /api/v1/imb/check_status.php
 * 
 * Checks the status of a payment order from IMB gateway
 * Used for polling when webhooks are delayed or missed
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
if (empty($data['mid']) || empty($data['apikey']) || empty($data['order_id'])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Missing required fields: mid, apikey, order_id"
    ]);
    exit;
}

$mid = $data['mid'];
$apikey = $data['apikey'];
$order_id = $data['order_id'];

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

// Get order from database
$order_query = "SELECT * FROM imb_orders WHERE usr_id = ? AND order_id = ?";
$order_stmt = $conn->prepare($order_query);

if (!$order_stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database error"
    ]);
    exit;
}

$order_stmt->bind_param("is", $usr_id, $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => false,
        "message" => "Order not found",
        "order_id" => $order_id
    ]);
    $order_stmt->close();
    exit;
}

$order = $order_result->fetch_assoc();
$order_stmt->close();

// Prepare IMB API request to check status
$imb_check_data = [
    "user_token" => IMB_USER_TOKEN,
    "order_id" => $order_id
];

// Make cURL request to IMB API
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => IMB_CHECK_STATUS_URL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => IMB_API_TIMEOUT,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($imb_check_data),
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
        "message" => "API connection error: $curl_error",
        "order_id" => $order_id,
        "current_status" => $order['status']
    ]);
    exit;
}

// Parse IMB response
$imb_response = json_decode($api_response, true);

if (!$imb_response) {
    http_response_code(502);
    echo json_encode([
        "status" => false,
        "message" => "Invalid response from IMB gateway",
        "order_id" => $order_id,
        "current_status" => $order['status']
    ]);
    exit;
}

// Extract status from IMB response
$imb_status = $imb_response['status'] ?? null;
$result_data = $imb_response['result'] ?? [];
$txn_status = $result_data['txnStatus'] ?? $result_data['status'] ?? null;
$utr = $result_data['utr'] ?? null;

// Map IMB status to our status
$new_status = 'PENDING';
if ($txn_status === 'COMPLETED' || $txn_status === 'SUCCESS') {
    $new_status = 'COMPLETED';
} elseif ($txn_status === 'FAILED') {
    $new_status = 'FAILED';
}

// Update order status in database
if ($new_status !== $order['status']) {
    $update_query = "
        UPDATE imb_orders 
        SET status = ?, txn_id = ?, utr = ?, api_response = ?, updated_at = NOW()
        WHERE id = ?
    ";
    
    $update_stmt = $conn->prepare($update_query);
    $api_response_json = $api_response;
    $order_id_db = $order['id'];
    
    $update_stmt->bind_param("ssssi", $new_status, $txn_status, $utr, $api_response_json, $order_id_db);
    $update_stmt->execute();
    $update_stmt->close();
    
    // Log to activity
    $activity_query = "
        INSERT INTO imb_activity_log (usr_id, order_id, action, ip_address, details)
        VALUES (?, ?, 'status_checked', ?, ?)
    ";
    
    $activity_stmt = $conn->prepare($activity_query);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $details = "Status updated from {$order['status']} to $new_status via polling";
    
    $activity_stmt->bind_param("isss", $usr_id, $order_id, $ip, $details);
    $activity_stmt->execute();
    $activity_stmt->close();
}

// Return status response
http_response_code(200);
echo json_encode([
    "status" => true,
    "message" => "Status fetched successfully",
    "data" => [
        "order_id" => $order_id,
        "current_status" => $new_status,
        "amount" => floatval($order['amount']),
        "customer_mobile" => $order['customer_mobile'],
        "utr" => $utr,
        "transaction_time" => $result_data['date'] ?? null,
        "previous_status" => $order['status'],
        "status_changed" => ($new_status !== $order['status']),
        "fetched_at" => date('Y-m-d H:i:s')
    ]
]);

$conn->close();
?>
