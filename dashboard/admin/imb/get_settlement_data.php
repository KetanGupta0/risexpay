<?php
/**
 * Get IMB Settlement Data for Admin
 * Endpoint: GET /dashboard/admin/imb/get_settlement_data.php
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

// Get pending settlements
$pending_query = "
    SELECT 
        io.id, io.usr_id, io.order_id, io.amount, io.customer_mobile,
        io.status, io.created_at, io.settled,
        nu.uname as usr_name, nu.email
    FROM imb_orders io
    LEFT JOIN newusr nu ON io.usr_id = nu.id
    WHERE io.status = 'COMPLETED' AND io.settled = 0
    ORDER BY io.created_at ASC
";

$pending_result = $con->query($pending_query);
$pending = [];

if ($pending_result) {
    while ($row = $pending_result->fetch_assoc()) {
        $pending[] = [
            'id' => intval($row['id']),
            'usr_id' => intval($row['usr_id']),
            'order_id' => $row['order_id'],
            'usr_name' => $row['usr_name'],
            'amount' => floatval($row['amount']),
            'customer_mobile' => $row['customer_mobile'],
            'status' => $row['status'],
            'created_at' => $row['created_at']
        ];
    }
}

// Get settled today
$today_query = "
    SELECT 
        io.id, io.usr_id, io.order_id, io.amount,
        io.settled_at, nu.uname as usr_name
    FROM imb_orders io
    LEFT JOIN newusr nu ON io.usr_id = nu.id
    WHERE io.settled = 1 AND DATE(io.settled_at) = CURDATE()
    ORDER BY io.settled_at DESC
    LIMIT 50
";

$today_result = $con->query($today_query);
$settled_today = [];

if ($today_result) {
    while ($row = $today_result->fetch_assoc()) {
        $settled_today[] = [
            'id' => intval($row['id']),
            'usr_id' => intval($row['usr_id']),
            'order_id' => $row['order_id'],
            'usr_name' => $row['usr_name'],
            'amount' => floatval($row['amount']),
            'settled_at' => $row['settled_at']
        ];
    }
}

// Get all settled
$settled_query = "
    SELECT 
        COUNT(*) as count,
        SUM(amount) as total
    FROM imb_orders
    WHERE settled = 1 AND status = 'COMPLETED'
";

$settled_result = $con->query($settled_query);
$settled = ['count' => 0, 'total' => 0];

if ($settled_result) {
    $settled_row = $settled_result->fetch_assoc();
    $settled['count'] = intval($settled_row['count']);
    $settled['total'] = floatval($settled_row['total']);
}

// Get failed
$failed_query = "
    SELECT COUNT(*) as count
    FROM imb_orders
    WHERE status = 'FAILED'
";

$failed_result = $con->query($failed_query);
$failed = ['count' => 0];

if ($failed_result) {
    $failed_row = $failed_result->fetch_assoc();
    $failed['count'] = intval($failed_row['count']);
}

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Settlement data fetched successfully',
    'data' => [
        'pending' => $pending,
        'settled_today' => $settled_today,
        'settled' => $settled,
        'failed' => $failed
    ]
]);

$con->close();
?>
