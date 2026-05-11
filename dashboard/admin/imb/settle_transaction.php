<?php
/**
 * Settle Single Transaction API
 * Endpoint: POST /dashboard/admin/imb/settle_transaction.php
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
    http_response_code(403);
    echo json_encode(['status' => false, 'message' => 'Unauthorized']);
    exit;
}

include '../connection.php';

header('Content-Type: application/json');

// Get POST data
$postData = file_get_contents("php://input");
$data = json_decode($postData, true);

if (empty($data['transaction_id'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Missing transaction ID']);
    exit;
}

$tx_id = intval($data['transaction_id']);

// Get transaction details
$select_query = "SELECT * FROM imb_orders WHERE id = ?";
$select_stmt = $con->prepare($select_query);

if (!$select_stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$select_stmt->bind_param("i", $tx_id);
$select_stmt->execute();
$select_result = $select_stmt->get_result();

if ($select_result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['status' => false, 'message' => 'Transaction not found']);
    $select_stmt->close();
    exit;
}

$transaction = $select_result->fetch_assoc();
$select_stmt->close();

// Check if already settled
if ($transaction['settled'] == 1) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Transaction already settled']);
    exit;
}

// Update transaction to settled
$update_query = "
    UPDATE imb_orders
    SET settled = 1, settled_at = NOW(), updated_at = NOW()
    WHERE id = ?
";

$update_stmt = $con->prepare($update_query);

if (!$update_stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$update_stmt->bind_param("i", $tx_id);

if (!$update_stmt->execute()) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Failed to update transaction']);
    $update_stmt->close();
    exit;
}

$update_stmt->close();

// Log the settlement action
$log_query = "
    INSERT INTO imb_activity_log (usr_id, order_id, action, ip_address, details)
    VALUES (?, ?, 'admin_settled', ?, ?)
";

$log_stmt = $con->prepare($log_query);
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$details = "Admin settled transaction - Amount: ₹" . floatval($transaction['amount']);
$order_id = $transaction['order_id'];
$usr_id = intval($transaction['usr_id']);

$log_stmt->bind_param("isss", $usr_id, $order_id, $ip, $details);
$log_stmt->execute();
$log_stmt->close();

// Notify user (optional - you can add email/SMS here)

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Transaction settled successfully',
    'data' => [
        'transaction_id' => $tx_id,
        'settled_at' => date('Y-m-d H:i:s'),
        'amount' => floatval($transaction['amount']),
        'user_id' => $usr_id
    ]
]);

$con->close();
?>
