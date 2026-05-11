<?php
header('Content-Type: application/json');
require 'connection.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Read JSON body
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

// Convert the array into a string format for saving to the file
$formattedData = print_r($data, true);

// Save the formatted data to the file
file_put_contents('rawdata_rocky.txt', $formattedData);

if (!$data || !is_array($data)) {
    echo json_encode(['status' => false, 'msg' => 'Invalid JSON']);
    exit;
}

$stmt = $conn->prepare("
    UPDATE tpipay 
    SET utr = ?, status = ?
    WHERE txn_id = ? 
    AND status = 'pending'
");

foreach ($data as $txn) {

    $txn_id     = $txn['Txn_ID'] ?? '';
    $utr        = $txn['UTR'] ?? '';
    $txn_status = strtolower($txn['TXN_Status'] ?? '');

    if (!$txn_id || !$utr || !$txn_status) {
        continue;
    }

    $stmt->bind_param("sss", $utr, $txn_status, $txn_id);
    $stmt->execute();
}

echo json_encode(['status' => true, 'msg' => 'Updated successfully']);

?>
