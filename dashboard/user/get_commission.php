<?php
include 'connection.php';
session_start();

$user_id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$data = json_decode(file_get_contents("php://input"), true);
$amt = floatval($data['amount']);

/* --- Check payout status --- */
$psql = "SELECT payout_status FROM newusr WHERE id = ? LIMIT 1";
$pstmt = $conn->prepare($psql);
$pstmt->bind_param("i", $user_id);
$pstmt->execute();
$pout = $pstmt->get_result()->fetch_assoc();

if ($pout && strtolower($pout['payout_status']) === 'deactivate') {
    echo json_encode([
        "status" => "failed",
        "message" => "PAYOUT_DEACTIVATED"
    ]);
    exit;
}

/* --- Normal commission logic --- */
$sql = "SELECT * FROM user_commission_rules 
        WHERE usr_id = ? 
        AND min_amt <= ? 
        AND (max_amt IS NULL OR max_amt >= ?) 
        ORDER BY min_amt DESC 
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("idd", $user_id, $amt, $amt);
$stmt->execute();
$rule = $stmt->get_result()->fetch_assoc();

if (!$rule) {
    echo json_encode(["status" => "ok", "commission" => 0]);
    exit;
}

if ($rule['type'] === 'flat') {
    $charges = $rule['value'];
} else {
    $charges = $amt * ($rule['value'] / 100);
}

$gst = $charges * ($rule['gst_percent'] / 100);
$charges = round($charges + $gst, 2);

echo json_encode([
    "status" => "ok",
    "commission" => $charges
]);
