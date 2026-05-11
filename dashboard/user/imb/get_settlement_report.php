<?php
/**
 * Get IMB Settlement Report API
 * Endpoint: POST /dashboard/user/imb/get_settlement_report.php
 */

include '../connection.php';

header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Only POST requests allowed']);
    exit;
}

// Get POST data
$postData = file_get_contents("php://input");
$data = json_decode($postData, true);

if ($data === null && !empty($_POST)) {
    $data = $_POST;
}

// Validate credentials
if (empty($data['mid']) || empty($data['apikey'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Missing credentials']);
    exit;
}

$mid = $data['mid'];
$apikey = $data['apikey'];

// Get user ID from credentials
$query = "SELECT id FROM newusr WHERE mid = ? AND api_key = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$stmt->bind_param("ss", $mid, $apikey);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo json_encode(['status' => false, 'message' => 'Invalid credentials']);
    $stmt->close();
    exit;
}

$user = $result->fetch_assoc();
$usr_id = $user['id'];
$stmt->close();

// Fetch settled transactions
$settled_query = "
    SELECT 
        id, usr_id, order_id, imb_order_id, amount, customer_mobile, 
        status, txn_id, utr, settled, created_at, settled_at
    FROM imb_orders
    WHERE usr_id = ? AND settled = 1 AND status = 'COMPLETED'
    ORDER BY settled_at DESC
    LIMIT 500
";

$settled_stmt = $conn->prepare($settled_query);

if (!$settled_stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$settled_stmt->bind_param("i", $usr_id);
$settled_stmt->execute();
$settled_result = $settled_stmt->get_result();

$settled = [];
while ($row = $settled_result->fetch_assoc()) {
    $settled[] = [
        'id' => intval($row['id']),
        'order_id' => $row['order_id'],
        'amount' => floatval($row['amount']),
        'customer_mobile' => $row['customer_mobile'],
        'status' => $row['status'],
        'utr' => $row['utr'],
        'created_at' => $row['created_at'],
        'settled_at' => $row['settled_at']
    ];
}

$settled_stmt->close();

// Fetch pending transactions
$pending_query = "
    SELECT 
        id, usr_id, order_id, imb_order_id, amount, customer_mobile, 
        status, txn_id, utr, settled, created_at
    FROM imb_orders
    WHERE usr_id = ? AND settled = 0 AND status = 'COMPLETED'
    ORDER BY created_at DESC
    LIMIT 500
";

$pending_stmt = $conn->prepare($pending_query);

if (!$pending_stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$pending_stmt->bind_param("i", $usr_id);
$pending_stmt->execute();
$pending_result = $pending_stmt->get_result();

$pending = [];
while ($row = $pending_result->fetch_assoc()) {
    $pending[] = [
        'id' => intval($row['id']),
        'order_id' => $row['order_id'],
        'amount' => floatval($row['amount']),
        'customer_mobile' => $row['customer_mobile'],
        'status' => $row['status'],
        'created_at' => $row['created_at'],
        'settled' => 0
    ];
}

$pending_stmt->close();

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Settlement report fetched successfully',
    'data' => [
        'settled' => $settled,
        'pending' => $pending,
        'summary' => [
            'total_settled_amount' => array_sum(array_map(fn($x) => $x['amount'], $settled)),
            'total_pending_amount' => array_sum(array_map(fn($x) => $x['amount'], $pending)),
            'settled_count' => count($settled),
            'pending_count' => count($pending)
        ]
    ]
]);

$conn->close();
?>
