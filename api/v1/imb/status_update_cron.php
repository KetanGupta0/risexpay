<?php
/**
 * IMB Cron Status Update
 * Recommended Cron Frequency: Every 2-5 minutes
 */

// Since this runs via CLI/Cron, we don't need JSON headers for browsers 
// but it helps for manual testing.
header('Content-Type: text/plain'); 

include '../connection.php'; // Adjust path if needed
include '../imb_config.php';

// 1. Fetch all pending orders (e.g., from the last 24 hours to save resources)
$query = "SELECT * FROM imb_orders WHERE status = 'PENDING' AND created_at > NOW() - INTERVAL 1 DAY";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "No pending transactions to check.\n";
    exit;
}

echo "Found " . $result->num_rows . " pending transactions. Starting update...\n";

while ($order = $result->fetch_assoc()) {
    $order_id = $order['order_id'];
    $usr_id = $order['usr_id'];

    echo "Checking Order ID: $order_id... ";

    // 2. Prepare IMB API request
    $imb_check_data = [
        "user_token" => IMB_USER_TOKEN,
        "order_id" => $order_id
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => IMB_CHECK_STATUS_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($imb_check_data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 10
    ]);

    $api_response = curl_exec($curl);
    curl_close($curl);

    $imb_response = json_decode($api_response, true);
    
    if ($imb_response && isset($imb_response['result'])) {
        $result_data = $imb_response['result'];
        $txn_status = $result_data['txnStatus'] ?? $result_data['status'] ?? null;
        $utr = $result_data['utr'] ?? null;

        // Map Status
        $new_status = 'PENDING';
        if (in_array($txn_status, ['COMPLETED', 'SUCCESS'])) {
            $new_status = 'COMPLETED';
        } elseif ($txn_status === 'FAILED') {
            $new_status = 'FAILED';
        }

        // 3. Update if status changed
        if ($new_status !== 'PENDING') {
            $update_query = "UPDATE imb_orders SET status = ?, utr = ?, updated_at = NOW() WHERE id = ?";
            $upd_stmt = $conn->prepare($update_query);
            $upd_stmt->bind_param("ssi", $new_status, $utr, $order['id']);
            $upd_stmt->execute();
            
            echo "Updated to $new_status.\n";
            
            // Optional: Log to activity table here as you did in your original script
        } else {
            echo "Still Pending.\n";
        }
    } else {
        echo "API Error/No Response.\n";
    }
    
    // Short sleep to avoid hitting API rate limits
    usleep(500000); // 0.5 seconds
}

$conn->close();
echo "Cron job finished.\n";
