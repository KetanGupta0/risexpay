<?php
/**
 * Get IMB Transactions API
 * Endpoint: POST /dashboard/user/imb/get_transactions.php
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

// Fetch transactions
$trans_query = "
    SELECT 
        id, usr_id, order_id, imb_order_id, amount, customer_mobile, 
        status, txn_id, utr, settled, remark1, remark2, 
        created_at, updated_at, settled_at
    FROM imb_orders
    WHERE usr_id = ?
    ORDER BY created_at DESC
    LIMIT 500
";

$trans_stmt = $conn->prepare($trans_query);

if (!$trans_stmt) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Database error']);
    exit;
}

$trans_stmt->bind_param("i", $usr_id);
$trans_stmt->execute();
$trans_result = $trans_stmt->get_result();

$transactions = [];
while ($row = $trans_result->fetch_assoc()) {
    $transactions[] = [
        'id' => intval($row['id']),
        'order_id' => $row['order_id'],
        'imb_order_id' => $row['imb_order_id'],
        'amount' => floatval($row['amount']),
        'customer_mobile' => $row['customer_mobile'],
        'status' => $row['status'],
        'txn_id' => $row['txn_id'],
        'utr' => $row['utr'],
        'settled' => intval($row['settled']),
        'remark1' => $row['remark1'],
        'remark2' => $row['remark2'],
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at'],
        'settled_at' => $row['settled_at']
    ];
}

$trans_stmt->close();

http_response_code(200);
echo json_encode([
    'status' => true,
    'message' => 'Transactions fetched successfully',
    'count' => count($transactions),
    'data' => $transactions
]);

$conn->close();
?>
