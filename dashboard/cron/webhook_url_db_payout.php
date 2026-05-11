<?php
include 'connection.php';

// Fetch all MID from webhook_url_payout
$mid_query = "SELECT DISTINCT usr_id,mid, url FROM webhook_url_payout";
$mid_result = mysqli_query($conn, $mid_query);

if ($mid_result && mysqli_num_rows($mid_result) > 0) {
    while ($webhook_data = mysqli_fetch_assoc($mid_result)) {
        $mid = $webhook_data['mid'];
        $usr_id = $webhook_data['usr_id'];
        $webhook_url = $webhook_data['url'];


        
         // Fetch records from pay_out table
        $pay_out_query_tpipay = "SELECT txn_id, addedAt as cur_datetime, amt, utr, status
                         FROM tpipay 
                         WHERE usr_id = '$usr_id' AND webhook_sent = 0 ";
        $pay_out_result_tpipay = mysqli_query($conn, $pay_out_query_tpipay);
        
        
         // Fetch records from pay_out table
        $pay_out_query_anv_payout = "SELECT txn_id, addedAt as cur_datetime, amt, utr, status
                         FROM anv_payout 
                         WHERE usr_id = '$usr_id' AND webhook_sent = 0 ";
        $pay_out_result_anv_payout = mysqli_query($conn, $pay_out_query_anv_payout);
        
        

        $data_to_send = [];

        
            // Consolidate data from tpipay
        if ($pay_out_result_tpipay && mysqli_num_rows($pay_out_result_tpipay) > 0) {
            while ($row = mysqli_fetch_assoc($pay_out_result_tpipay)) {
                $data_to_send[] = [
                    'Txn_ID' => $row['txn_id'],
                    'TXN_date' => $row['cur_datetime'],
                    'TXN_amount' => $row['amt'],
                    'UTR' => $row['utr'],
                    'TXN_Status' => $row['status']
                ];

                // Mark the record as sent in api_payout_details table
                $update_query = "UPDATE tpipay SET webhook_sent = 1 WHERE txn_id = '{$row['txn_id']}'";
                mysqli_query($conn, $update_query);
            }
        }
        
        
              // Consolidate data from anv_payout
        if ($pay_out_result_anv_payout && mysqli_num_rows($pay_out_result_anv_payout) > 0) {
            while ($row = mysqli_fetch_assoc($pay_out_result_anv_payout)) {
                $data_to_send[] = [
                    'Txn_ID' => $row['txn_id'],
                    'TXN_date' => $row['cur_datetime'],
                    'TXN_amount' => $row['amt'],
                    'UTR' => $row['utr'],
                    'TXN_Status' => $row['status']
                ];

                // Mark the record as sent in api_payout_details table
                $update_query = "UPDATE anv_payout SET webhook_sent = 1 WHERE txn_id = '{$row['txn_id']}'";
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
                echo "Data sent";
            } else {
                echo "Failed";
            }
        } else {
            echo "No data to send";
        }
    }
} else {
    echo "No MID records found";
}

mysqli_close($conn);
?>
