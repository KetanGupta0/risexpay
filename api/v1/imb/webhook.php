<?php
/**
 * IMB Webhook Handler
 * Endpoint: POST /api/v1/imb/webhook.php
 * 
 * Receives payment confirmation from IMB gateway
 * Updates order status to COMPLETED
 * Order is held (settled=0) until admin manually settles it
 */

include '../connection.php';
include '../imb_config.php';

header('Content-Type: application/json');

// Log all incoming webhook data
$webhook_data = file_get_contents("php://input");
$data = json_decode($webhook_data, true);

if ($data === null && !empty($_POST)) {
    $data = $_POST;
}

// Get client IP
$client_ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

// If no data received, try to get from GET for testing
if (empty($data) && !empty($_GET)) {
    $data = $_GET;
}

// Log webhook call
$webhook_log = fopen("/var/www/html/risexpay/logs/imb_webhook_" . date('Y-m-d') . ".log", "a");
if ($webhook_log) {
    fwrite($webhook_log, "=== Webhook Received at " . date('Y-m-d H:i:s') . " ===\n");
    fwrite($webhook_log, "IP: $client_ip\n");
    fwrite($webhook_log, "Data: " . json_encode($data) . "\n");
    fwrite($webhook_log, "Raw Input: " . substr($webhook_data, 0, 1000) . "\n\n");
    fclose($webhook_log);
}

// Validate required fields
if (empty($data['order_id']) || empty($data['txnStatus'])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Missing required webhook fields: order_id, txnStatus"
    ]);
    exit;
}

$order_id = trim($data['order_id']);
$txn_status = $data['txnStatus'] ?? $data['status'] ?? null;
$imb_order_id = $data['orderId'] ?? $data['order_id'] ?? null;
$customer_mobile = $data['customer_mobile'] ?? null;
$amount = floatval($data['amount'] ?? 0);
$utr = $data['utr'] ?? '';
$txn_id = $data['txnId'] ?? '';

// Get order from database
$order_query = "SELECT * FROM imb_orders WHERE order_id = ?";
$order_stmt = $conn->prepare($order_query);

if (!$order_stmt) {
    echo json_encode(["status" => false, "message" => "Database error"]);
    exit;
}

$order_stmt->bind_param("s", $order_id);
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

// Prevent duplicate processing
if ($order['webhook_received'] == 1 && $order['status'] === 'COMPLETED') {
    http_response_code(200);
    echo json_encode([
        "status" => true,
        "message" => "Webhook already processed",
        "order_id" => $order_id,
        "duplicate" => true
    ]);
    exit;
}

$usr_id = $order['usr_id'];

// Determine final status
$new_status = 'PENDING';
if ($txn_status === 'COMPLETED' || $txn_status === 'SUCCESS') {
    $new_status = 'COMPLETED';
} elseif ($txn_status === 'FAILED') {
    $new_status = 'FAILED';
}

// Update order with webhook response
$update_query = "
    UPDATE imb_orders 
    SET 
        status = ?,
        webhook_received = 1,
        webhook_response = ?,
        txn_id = ?,
        utr = ?,
        updated_at = NOW()
    WHERE id = ?
";

$update_stmt = $conn->prepare($update_query);

if (!$update_stmt) {
    echo json_encode(["status" => false, "message" => "Database error"]);
    exit;
}

$webhook_response = $webhook_data;
$order_id_db = $order['id'];

$update_stmt->bind_param("ssssi", $new_status, $webhook_response, $txn_id, $utr, $order_id_db);

if (!$update_stmt->execute()) {
    echo json_encode(["status" => false, "message" => "Failed to update order"]);
    $update_stmt->close();
    exit;
}

$update_stmt->close();

// Log webhook activity
$activity_query = "
    INSERT INTO imb_activity_log (usr_id, order_id, action, ip_address, details)
    VALUES (?, ?, 'webhook_received', ?, ?)
";

$activity_stmt = $conn->prepare($activity_query);
$details = "Webhook received - Status: $new_status, Amount: ₹" . floatval($order['amount']) . ", UTR: $utr";

$activity_stmt->bind_param("isss", $usr_id, $order_id, $client_ip, $details);
$activity_stmt->execute();
$activity_stmt->close();

// If payment successful, do NOT immediately add to wallet
// Instead, mark as PENDING settlement (hold status) until admin settles it
if ($new_status === 'COMPLETED') {
    // Order is in "hold" state with settled=0
    // Admin will see this in settlement panel and manually settle it
    // Once settled, it will be added to wallet
    
    // Send notification to admin (optional)
    // You can add email/SMS notification here
}

http_response_code(200);
echo json_encode([
    "status" => true,
    "message" => "Webhook processed successfully",
    "order_id" => $order_id,
    "order_status" => $new_status,
    "settlement_status" => "PENDING_APPROVAL",
    "admin_action_required" => true,
    "processed_at" => date('Y-m-d H:i:s')
]);

$conn->close();
?>
