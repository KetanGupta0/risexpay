<?php
include 'connection.php';

// Fetch all MID from webhook_url_payin
$mid_query = "SELECT DISTINCT mid, url FROM webhook_url_payin";
$mid_result = mysqli_query($conn, $mid_query);

if ($mid_result && mysqli_num_rows($mid_result) > 0) {
    while ($webhook_data = mysqli_fetch_assoc($mid_result)) {
        $mid = $webhook_data['mid'];
        $webhook_url = $webhook_data['url'];

        // Fetch records from bharatpayments table
        $bharat_query = "SELECT orderId, date_at, amount, utr, status 
                         FROM bharatpayments 
                         WHERE mid = '$mid' AND webhook_sent = 0 AND status != 'Pending' ";
        $bharat_result = mysqli_query($conn, $bharat_query);

       

        $data_to_send = [];

        // Consolidate data from bharatpayments
        if ($bharat_result && mysqli_num_rows($bharat_result) > 0) {
            while ($row = mysqli_fetch_assoc($bharat_result)) {
                $data_to_send[] = [
                    'Txn_ID' => $row['orderId'],
                    'TXN_date' => $row['date_at'],
                    'TXN_amount' => $row['amount'],
                    'UTR' => $row['utr'],
                    'TXN_Status' => $row['status']
                ];
                
                 // Mark the record as sent in bharatpayments table
                $update_query = "UPDATE bharatpayments SET webhook_sent = 1 WHERE orderId = '{$row['orderId']}'";
                mysqli_query($conn, $update_query);
            }
        }
        


        // Send data if there are records to send
        if (!empty($data_to_send)) {
            $payload = json_encode($data_to_send);

            // Send POST request to the webhook URL
            $ch = curl_init($webhook_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            $response = curl_exec($ch);
            curl_close($ch);

            if ($response) {
                // echo "Data sent";
            } else {
                // echo "Failed";
            }
        } else {
            // echo "No data to send";
        }
    }
} else {
    // echo "No MID records found";
}

mysqli_close($conn);
?>
