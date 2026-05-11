<?php
include 'connection.php';

$log_file = __DIR__ . "/webhook_log.txt";
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status   = $data['status'] ?? '';
    $order_id = $data['order_id'] ?? '';
   
    $remark1  = $data['result']['remark1'] ?? '';
    $mobile   = $data['result']['customer_mobile'] ?? '';
    $amount   = $data['result']['amount'] ?? '';
    
    
    $data = mysqli_query($conn, "SELECT * FROM orders WHERE order_id ='$order_id'");
    $order = mysqli_fetch_assoc($data);
    $user_id = $order['user_id'];

    file_put_contents($log_file, "\n\n==== " . date("Y-m-d H:i:s") . " ====\n", FILE_APPEND);
    file_put_contents($log_file, print_r($data, true), FILE_APPEND);

    if ($order_id) {

        if ($status === "SUCCESS") {
            $conn->query("UPDATE orders SET status='SUCCESS' WHERE order_id='$order_id'");
            mysqli_query($conn, "UPDATE newusr SET wallet = wallet + $amount WHERE id='$user_id'");
            file_put_contents($log_file, "UPDATED: SUCCESS\n", FILE_APPEND);

        } elseif ($status === "FAILED") {

            $conn->query("UPDATE orders SET status='FAILED' WHERE order_id='$order_id'");
            file_put_contents($log_file, "UPDATED: FAILED\n", FILE_APPEND);

        } else {

            file_put_contents($log_file, "UNKNOWN STATUS: $status\n", FILE_APPEND);
        }

    } else {
        file_put_contents($log_file, "ERROR: ORDER ID MISSING\n", FILE_APPEND);
    }

    http_response_code(200);
    echo "OK";

} else {
    http_response_code(405);
    echo "Invalid request method";
}