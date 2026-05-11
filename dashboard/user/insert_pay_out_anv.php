<?php
declare(strict_types=1);
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');

require_once 'connection.php';

// -------- Helpers --------
function respond($status, $message, $extra = []) {
    echo json_encode(array_merge(['status' => $status, 'message' => $message], $extra));
    exit;
}
function only_digits($v) { return preg_match('/^\d+$/', $v); }
function valid_ifsc($v)   { return preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', strtoupper($v)); }
function processName($name) {
    $nameNoSpaces = str_replace(' ', '', trim($name));
    return strtolower(substr($nameNoSpaces, 0, 8));
}

// -------- Read / validate input --------
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) respond('Error', 'Invalid JSON');

$required = ['amount','bene_name','ref_no','account','ifsc','user_id','mode','Remark','mobile_number'];
foreach ($required as $k) {
    if (!isset($data[$k])) respond('Error', "Missing field: {$k}");
}

$user_id   = (int) $data['user_id'];
$ref_no    = trim((string)$data['ref_no']);
$bene_name = trim((string)$data['bene_name']);
$account   = trim((string)$data['account']);
$ifsc      = strtoupper(trim((string)$data['ifsc']));
$mode      = strtoupper(trim((string)$data['mode']));
$remark    = trim((string)$data['Remark']);
$amount    = (float) $data['amount'];
$mobile_number   = trim((string)$data['mobile_number']);

if ($amount < 100) respond('Error','Amount must be greater than 100');

if (!only_digits($account)) respond('Error','Account number must be numeric');
if (!valid_ifsc($ifsc)) respond('Error','Invalid IFSC format');
if (!in_array($mode, ['IMPS','NEFT','RTGS','UPI'], true)) respond('Error','Invalid mode');

// -------- Load user --------
$user_stmt = $conn->prepare("SELECT id, mid, email, uname, payout_status FROM newusr WHERE id = ?");
$user_stmt->bind_param('i', $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

$mid = $user['mid'];

if (!$user) respond('Error','User not found');
if ($user['payout_status'] === 'deactivate') {
    respond('Error','Your account is blocked. Payout suspended. Contact admin.');
}
$uname = $user['uname'];

// -------- Commission rule --------
$rule_stmt = $conn->prepare("
    SELECT type, value, gst_percent
    FROM user_commission_rules
    WHERE usr_id = ?
      AND min_amt <= ?
      AND (max_amt IS NULL OR max_amt >= ?)
    ORDER BY min_amt DESC
    LIMIT 1
");
$rule_stmt->bind_param('idd', $user_id, $amount, $amount);
$rule_stmt->execute();
$rule = $rule_stmt->get_result()->fetch_assoc();
$rule_stmt->close();

if (!$rule) respond('Error','Schema is not set for you.');

if ($rule['type'] === 'flat') {
    $charge = (float)$rule['value'];
} else {
    // percentage
    $charge = round($amount * ((float)$rule['value'] / 100), 2);
}
$gst = round($charge * ((float)$rule['gst_percent'] / 100), 2);
$charge_total = round($charge + $gst, 2);

// -------- Wallet balance check --------
$bal_sql = "
    SELECT (
        COALESCE(am.total_amt,0) + COALESCE(sp.amt,0) + COALESCE(aat.amt,0) +
        COALESCE(bp.amount,0) + COALESCE(lw.amount,0)
    ) - (
        COALESCE(dm.total_amt,0) + COALESCE(ms.amount,0) +
        COALESCE(tp.amt,0) + COALESCE(vf.amt,0) + 
        COALESCE(anv.amt,0)
    ) AS final_amount
    FROM newusr
    LEFT JOIN (SELECT usr_id,SUM(total_amt) total_amt FROM add_money GROUP BY usr_id) am ON newusr.id=am.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) amt FROM sabpaisa WHERE claim=1 AND status='SUCCESS' GROUP BY usr_id) sp ON newusr.id=sp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) amt FROM admin_account_txn WHERE status='SUCCESS' GROUP BY usr_id) aat ON newusr.id=aat.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) amount FROM bharatpayments WHERE status='SUCCESS' AND settlement=1 GROUP BY usr_id) bp ON newusr.id=bp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(total_amt) total_amt FROM deduct_money GROUP BY usr_id) dm ON newusr.id=dm.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) amount FROM manual_settle_acn_txn WHERE status IN ('SUCCESS','Processing') GROUP BY usr_id) ms ON newusr.id=ms.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) amt FROM tpipay WHERE status='success' GROUP BY usr_id) tp ON newusr.id=tp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM anv_payout WHERE status='success' GROUP BY usr_id) anv ON newusr.id = anv.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) amt FROM verification GROUP BY usr_id) vf ON newusr.id=vf.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) amount FROM load_wallet WHERE status='SUCCESS' GROUP BY usr_id) lw ON newusr.id=lw.usr_id
    WHERE newusr.id = ?
    LIMIT 1
";
$bal_stmt = $conn->prepare($bal_sql);
$bal_stmt->bind_param('i', $user_id);
$bal_stmt->execute();
$bal_res = $bal_stmt->get_result()->fetch_assoc();
$bal_stmt->close();

$wallet_balance = isset($bal_res['final_amount']) ? (float)$bal_res['final_amount'] : 0.0;

$total_debit = round($amount + $charge_total, 2);
if ($total_debit > $wallet_balance) {
    respond('Error', "Insufficient balance. Available: " . number_format($wallet_balance,2));
}

// -------- Prepare API payload --------
$sender_name = processName($uname);
$payee_name  = processName($bene_name);
$bank_code   = substr($ifsc, 0, 4);

$apiPayload = [
    'amount'        => round($amount, 2),
    'bene_name'     => $bene_name,
    'ref_no' => $ref_no,
    'account_number'  => $account,
    'mobile_number'     => $mobile_number,
    'ifsc_code'   => $ifsc
];

$apiUrl = 'https://api.anvineo.in/api/payout';
// NOTE: put secrets in env/config, not in code.
$headers = [
     'mid: AP10187',
     'mkey: 7751095390405127',
     'authorizations: 229571281e004788ea7b46cba974c93a8b690f630c1e97c17ae628b2b006ae43',
     'Content-Type: application/json'
];

// -------- Call API --------

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiPayload));
$response = curl_exec($ch);
$curl_err = curl_error($ch);
curl_close($ch);

if ($curl_err) {
    respond('Failed', 'Gateway error: ' . $curl_err);
}

$api = json_decode($response, true);
if (!is_array($api)) {
    respond('Failed', 'Gateway responded with invalid JSON');
}



// Use mock response
// $response = '{
//     "status":1,
//     "message":"Transfer Success",
//     "data":{
//         "initiateAuthGenericFundTransferAPIResp":{
//             "metaData":{
//                 "status":"SUCCESS",
//                 "message":"fundTransfer successfully processed",
//                 "version":"v1",
//                 "time":"2025-11-16T04:26:48.487Z"
//             },
//             "resourceData":{
//                 "status":"ACPT",
//                 "transactionID":"6194699565",
//                 "transactionReferenceNo":"532009611410",
//                 "beneficiaryName":"PRATYUSA KUMAR DWIBEDY"
//             }
//         },
//         "Ref_No":"6194699565"
//     }
// }';

// $api = json_decode($response, true);



// SUCCESS CHECK
$isSuccess = (
    isset($api['status']) &&
    (int)$api['status'] === 1 &&
    isset($api['message']) &&
    strtolower($api['message']) === "transfer success"
);

if ($isSuccess) {

    // Extract UTR
    $utr = $api['data']['initiateAuthGenericFundTransferAPIResp']['resourceData']['transactionReferenceNo'] ?? null;

    $status = 'success';
    $reason = 'bulk_payout';
    $debited_amount = $total_debit;

    $stmt = $conn->prepare("
        INSERT INTO anv_payout
        (addedAt, usr_id, mid, txn_id, account_no, ifcs, utr, beni_name, sender_name, amt, commsion, reason, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $addedAt = date('Y-m-d H:i:s');
    $commission = $charge_total;

    $stmt->bind_param(
        'sssssssssssss',
        $addedAt, $user_id, $mid, $ref_no, $account, $ifsc, $utr, $bene_name, $uname,
        $debited_amount, $commission, $reason, $status
    );

    if ($stmt->execute()) {
        respond('Success', 'Transaction recorded', [
            'utr' => $utr,
            'debited' => $debited_amount,
            'commission' => $commission
        ]);
    } else {
        respond('Error', 'Database error: ' . $stmt->error);
    }

} else {
    $msg = $api['message'] ?? "Failed";
    respond('Failed', $msg);
}

?>
