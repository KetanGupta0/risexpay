<?php
session_start();
include 'connection.php'; // DB connection

function saveLog($title, $data)
{
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $logFile = $logDir . '/payment.log';

    $log  = "\n=============================\n";
    $log .= date("Y-m-d H:i:s") . "\n";
    $log .= $title . "\n";
    $log .= print_r($data, true);
    $log .= "=============================\n";

    file_put_contents($logFile, $log, FILE_APPEND);
}

$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);


saveLog("RAW INPUT", $rawInput);
saveLog("DECODED JSON", $jsonData);


$status = $jsonData['status'] ?? '';
$amount = $jsonData['amount_paid'] ?? 0;
$client_request_id = $jsonData['client_request_id'] ?? '';
$customer_id = $jsonData['client_customer_id'] ?? '';
$service_request_id = $jsonData['service_request_id'] ?? '';

$data = mysqli_query($conn, "SELECT * FROM orders WHERE order_id ='$client_request_id'");
$order = mysqli_fetch_assoc($data);

if ($order) {
    
    mysqli_query($conn, "UPDATE orders SET w_response ='$rawInput',transaction_id='$service_request_id' WHERE order_id='$client_request_id'");
    $user_id = $order['user_id'];
    $amount = $order['amount'];
    
    if($status != 'PAID'){
        echo "Transaction failed";
        mysqli_query($conn, "UPDATE orders SET status='FAILED' WHERE order_id='$client_request_id'");
        exit;
    }

    if ($order['status'] != 'PENDING') {
        echo "Duplicate Transaction";
        exit;
    }

    mysqli_query($conn, "UPDATE orders SET status='SUCCESS' WHERE order_id='$client_request_id'");

    mysqli_query($conn, "UPDATE newusr SET wallet = wallet + $amount WHERE id='$user_id'");

    echo "SUCCESS";
}else{
    echo "Transaction Not Found";
}
