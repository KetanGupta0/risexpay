<?php
/**
 * IMB Payment Status Polling Cron Job
 * Purpose: Check status of pending orders to catch missed webhooks
 * 
 * Setup: Add to crontab to run every 5 minutes
 * */5 * * * * /usr/bin/php /var/www/html/risexpay/cron/imb_polling_cron.php
 */

include '../api/v1/connection.php';
include '../api/v1/imb_config.php';

// Log file for cron execution
$log_file = '/var/www/html/risexpay/logs/imb_polling_' . date('Y-m-d') . '.log';
$log = fopen($log_file, 'a');

function log_message($msg) {
    global $log;
    $timestamp = date('Y-m-d H:i:s');
    fwrite($log, "[$timestamp] $msg\n");
}

if (IMB_POLLING_ENABLED) {
    log_message('=== IMB Polling Cron Started ===');
    
    // Get pending orders that haven't received webhooks yet
    $query = "
        SELECT 
            id, usr_id, order_id, amount, created_at, webhook_received
        FROM imb_orders
        WHERE status = 'PENDING' 
            AND webhook_received = 0
            AND created_at > DATE_SUB(NOW(), INTERVAL " . IMB_POLLING_MAX_AGE . " SECOND)
        ORDER BY created_at DESC
        LIMIT 100
    ";
    
    $result = $conn->query($query);
    
    if (!$result) {
        log_message('Database error: ' . $conn->error);
    } else {
        $checked_count = 0;
        $updated_count = 0;
        
        while ($order = $result->fetch_assoc()) {
            $checked_count++;
            $order_id = $order['order_id'];
            $usr_id = intval($order['usr_id']);
            
            // Call IMB check status API
            $curl = curl_init();
            
            curl_setopt_array($curl, [
                CURLOPT_URL => IMB_CHECK_STATUS_URL,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => IMB_API_TIMEOUT,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    "user_token" => IMB_USER_TOKEN,
                    "order_id" => $order_id
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                ],
            ]);
            
            $api_response = curl_exec($curl);
            $curl_error = curl_error($curl);
            curl_close($curl);
            
            if ($curl_error) {
                log_message("Error checking order $order_id: $curl_error");
                continue;
            }
            
            // Parse response
            $imb_response = json_decode($api_response, true);
            
            if (!$imb_response || !isset($imb_response['result'])) {
                log_message("Invalid response for order $order_id");
                continue;
            }
            
            $result_data = $imb_response['result'];
            $txn_status = $result_data['txnStatus'] ?? $result_data['status'] ?? null;
            $utr = $result_data['utr'] ?? null;
            
            // Map IMB status to our status
            $new_status = 'PENDING';
            if ($txn_status === 'COMPLETED' || $txn_status === 'SUCCESS') {
                $new_status = 'COMPLETED';
            } elseif ($txn_status === 'FAILED') {
                $new_status = 'FAILED';
            }
            
            // Update order in database
            $update_query = "
                UPDATE imb_orders
                SET status = ?, txn_id = ?, utr = ?, api_response = ?, updated_at = NOW()
                WHERE id = ?
            ";
            
            $stmt = $conn->prepare($update_query);
            
            if ($stmt) {
                $order_id_db = intval($order['id']);
                $api_response_json = $api_response;
                
                $stmt->bind_param("ssssi", $new_status, $txn_status, $utr, $api_response_json, $order_id_db);
                
                if ($stmt->execute()) {
                    $updated_count++;
                    log_message("Updated order $order_id: $new_status");
                    
                    // Log activity
                    $activity_query = "
                        INSERT INTO imb_activity_log (usr_id, order_id, action, details)
                        VALUES (?, ?, 'polling_status_check', ?)
                    ";
                    
                    $activity_stmt = $conn->prepare($activity_query);
                    $details = "Status updated via polling: $new_status";
                    
                    $activity_stmt->bind_param("iss", $usr_id, $order_id, $details);
                    $activity_stmt->execute();
                    $activity_stmt->close();
                } else {
                    log_message("Failed to update order $order_id: " . $stmt->error);
                }
                
                $stmt->close();
            } else {
                log_message("Prepare error: " . $conn->error);
            }
        }
        
        log_message("Polling complete. Checked: $checked_count, Updated: $updated_count");
    }
    
    // Clean up expired orders (older than 24 hours in PENDING status)
    $cleanup_query = "
        UPDATE imb_orders
        SET status = 'EXPIRED'
        WHERE status = 'PENDING'
            AND created_at < DATE_SUB(NOW(), INTERVAL 1 DAY)
            AND webhook_received = 0
    ";
    
    if ($conn->query($cleanup_query)) {
        $affected = $conn->affected_rows;
        if ($affected > 0) {
            log_message("Expired $affected old pending orders");
        }
    }
} else {
    log_message('Polling is disabled in IMB config');
}

log_message('=== Polling Cron Completed ===\n');

fclose($log);
$conn->close();

?>
