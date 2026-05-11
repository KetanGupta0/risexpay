<?php
// request_payment.php

include'connection.php';

// Check request method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST data
    $accountName = $_POST['accountName'] ?? '';
    $vpa = $_POST['vpa'] ?? '';
    $txnid = $_POST['txnid'] ?? '';
    $mid = $_POST['mid'] ?? '';
    $amount = $_POST['amount'] ?? '';
    
    // Get current date and time in Asia/Kolkata time zone
    $dateTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    $createdAt = $dateTime->format('Y-m-d H:i:s');

    // Validate input
    if (empty($accountName) || empty($vpa) || empty($txnid) || empty($mid) || empty($amount)) {
        http_response_code(400);
        echo 'All fields are required.';
        exit;
    }

    // Prepare and execute the SQL statement
    $sql = "INSERT INTO request_money (txnid,createdAt, mid, vpa, accountName, amount) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        http_response_code(500);
        echo 'Failed to prepare statement: ' . $conn->error;
        exit;
    }

    $stmt->bind_param('ssssss', $txnid,$createdAt, $mid, $vpa, $accountName, $amount);

    if ($stmt->execute()) {
        echo 'Payment request processed successfully.';
    } else {
        http_response_code(500);
        echo 'Failed to execute statement: ' . $stmt->error;
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo 'Method not allowed.';
}

$conn->close();

?>
