<?php

require 'config.php';

$input = file_get_contents("php://input");
$data = json_decode($input, true);

file_put_contents('webhook_log.txt', $input . PHP_EOL, FILE_APPEND);

$order_id = $data['order_id'] ?? '';
$status = strtolower($data['status'] ?? '');
$txn_id = $data['transaction_id'] ?? '';
$amount = $data['amount'] ?? 0;

if ($status == 'success') {

} elseif ($status == 'failed') {

    // mark failed

} else {

    // pending

}

// Always respond OK
echo json_encode(["status" => "ok"]);