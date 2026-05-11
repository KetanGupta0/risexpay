<?php

// Set content type for the response
header('Content-Type: application/json');

// Include the database connection file
require 'connection.php'; // Assumes connection.php contains $conn for the database connection

// Read the raw POST data from the request
$rawData = file_get_contents('php://input');


// Decode JSON data into a PHP array
$data = json_decode($rawData, true);

// Convert the array into a string format for saving to the file
$formattedData = print_r($data, true);

// Save the formatted data to the file
file_put_contents('rawdata.txt', $formattedData);

if ($data && is_array($data)) {
    foreach ($data as $transaction) {
        // Extract specific fields from the transaction
        $amount = $transaction['TXN_amount'] ?? null;
        $date_at = $transaction['TXN_date'] ?? null;
        $orderId = $transaction['Txn_ID'] ?? null;
        $status = $transaction['TXN_Status'] ?? null;
        $utr = $transaction['UTR'] ?? null;

        // Validate required fields
        if ($orderId && $amount && $date_at && $status) {
            // Check for duplicate orderId in the database
            $query = "SELECT COUNT(*) AS count FROM webhook_test_payin WHERE orderId = ?";
            $stmt = $conn->prepare($query);

            if (!$stmt) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database error: Failed to prepare the statement.'
                ]);
                exit;
            }

            $stmt->bind_param("s", $orderId);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row['count'] > 0) {
                // Respond if the orderId already exists
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Order ID has already been processed.',
                    'orderId' => $orderId
                ]);
            } else {
                // Insert the new transaction into the database
                $insertQuery = "INSERT INTO webhook_test_payin (amount, date_at, orderId, utr, status) VALUES (?, ?, ?, ?, ?)";
                $insertStmt = $conn->prepare($insertQuery);

                if (!$insertStmt) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Database error: Failed to prepare the insertion statement.'
                    ]);
                    exit;
                }

                $insertStmt->bind_param("sssss", $amount, $date_at, $orderId, $utr, $status);

                if ($insertStmt->execute()) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data inserted successfully.',
                        'received_data' => [
                            'amount' => $amount,
                            'date_at' => $date_at,
                            'orderId' => $orderId,
                            'utr' => $utr,
                            'status' => $status
                        ]
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Failed to insert data into the database.'
                    ]);
                }
            }
        } else {
            // Handle missing required fields
            echo json_encode([
                'status' => 'error',
                'message' => 'Missing required fields in the transaction payload.',
                'received_data' => $transaction
            ]);
        }
    }
} else {
    // Handle invalid or empty JSON payload
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid or empty payload received.'
    ]);
}
?>

