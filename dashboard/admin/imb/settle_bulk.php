<?php
/**
 * Settle Multiple Transactions API
 * Endpoint: POST /dashboard/admin/imb/settle_bulk.php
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

if (empty($data['transaction_ids']) || !is_array($data['transaction_ids'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid transaction IDs']);
    exit;
}

$transaction_ids = array_map('intval', $data['transaction_ids']);
$settled_count = 0;
$failed_count = 0;

foreach ($transaction_ids as $tx_id) {
    // Get transaction details
    $select_query = "SELECT * FROM imb_orders WHERE id = ?";
    $select_stmt = $con->prepare($select_query);
    
    if (!$select_stmt) continue;
    
    $select_stmt->bind_param("i", $tx_id);
    $select_stmt->execute();
    $select_result = $select_stmt->get_result();
    
    if ($select_result->num_rows === 0) {
        $select_stmt->close();
        continue;
    }
    
    $transaction = $select_result->fetch_assoc();
    $select_stmt->close();
    
    // Skip if already settled
    if ($transaction['settled'] == 1) {
        continue;
    }
    
    // Update transaction to settled
    $update_query = "
        UPDATE imb_orders
        SET settled = 1, settled_at = NOW(), updated_at = NOW()
        WHERE id = ?
    ";
    
    $update_stmt = $con->prepare($update_query);
    
    if (!$update_stmt) {
        $failed_count++;
        continue;
    }
    
    $update_stmt->bind_param("i", $tx_id);
    
    if ($update_stmt->execute()) {
        $settled_count++;
        
        // Log the settlement action
        $log_query = "
            INSERT INTO imb_activity_log (usr_id, order_id, action, ip_address, details)
            VALUES (?, ?, 'admin_settled_bulk', ?, ?)
        ";
        
        $log_stmt = $con->prepare($log_query);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $details = "Bulk settlement - Amount: ₹" . floatval($transaction['amount']);
        $order_id = $transaction['order_id'];
        $usr_id = intval($transaction['usr_id']);
        
        $log_stmt->bind_param("isss", $usr_id, $order_id, $ip, $details);
        $log_stmt->execute();
        $log_stmt->close();
    } else {
        $failed_count++;
    }
    
    $update_stmt->close();
}

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Bulk settlement completed',
    'settled_count' => $settled_count,
    'failed_count' => $failed_count
]);

$con->close();
?>
