<?php

$txnrefnote = $_POST['PAYID'];  // PAYID == txn ref
$amount = $_POST['amount'];
$url = 'https://www.freecharge.in/thv/listv3?fcAppType=MSITE';

$payload = json_encode([
    "isAndroid" => false,
    "fromDate" => null,
    "toDate" => null,
    "paymentStatus" => "",
    "paymentDirection" => ""
]);

// 'Cookie: app_fc=uE7hVQspD47b02A-fZuobDV0_7DXudvVjx3KRVZr84rq5XrpzVv9fRw2pyBU46ESnO-hi2Af8GPbJX0mkE3SHCLtGzebRG668HygCjhQu_MKQzVnLRQbpTe-Orwi5EDL',

$headers = [
    'Content-Type: application/json',
   'Cookie: app_fc=uE7hVQspD47b02A-fZuobDV0_7DXudvVjx3KRVZr84rq5XrpzVv9fRw2pyBU46ESnO-hi2Af8GPbJX0mkE3SHCLtGzebRG668HygCjhQu_MKQzVnLRQbpTe-Orwi5EDL',
    'Content-Length: ' . strlen($payload)
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Request Error:' . curl_error($ch);
} else {
    $responseData = json_decode($response, true);

    if (isset($responseData['data']['globalTransactions'])) {
        $transactions = $responseData['data']['globalTransactions'];
        $found = false;
        $matchedTransaction = null;
        
        
        foreach ($transactions as $transaction) {
            if (
                $transaction['txnType'] == "PAYMENT" &&
                $transaction['isUPI'] == true &&
                $transaction['txnDetails']['status'] == "SUCCESS" &&
                $transaction['txnDetails']['paymentDirection'] == "CREDIT"
            ) {
                if (isset($transaction['billerInfo']['billerMetaData'])) {
                    foreach ($transaction['billerInfo']['billerMetaData'] as $metaData) {
                        if ($metaData['sectionHeading'] == "Payment Information") {
                            foreach ($metaData['sectionDetails'] as $detail) {
                                if (
                                    $detail['name'] == "Comments" &&
                                    $detail['value'] == $txnrefnote
                                ) {
                                    $found = true;
                                    $matchedTransaction = $transaction;
                                    break 3;
                                }
                            }
                        }
                    }
                }
            }
        }

        if ($found) {
                date_default_timezone_set('Asia/Kolkata');
                
                // Prepare values for the update query
                $timestamp = date("Y-m-d H:i:s", $matchedTransaction['txnDetails']['timestamp'] / 1000);
                $utr = $matchedTransaction['billerInfo']['billerMetaData'][1]['sectionDetails'][1]['value'];
                $status = $matchedTransaction['txnDetails']['status'];
            
                // Send the data in JSON format
                $response = array(
                    'orderId' => $txnrefnote,
                    'timestamp' => $timestamp,
                    'status' => $status,
                    'utr' => $utr,
                    'result' => 'success'
                );
                
                // Set Content-Type header to ensure JSON output
                header('Content-Type: application/json');
                
                echo json_encode($response);
                exit;  // Make sure to stop further execution after sending JSON
            }

             else {
                echo 'PENDING';
        }
    } else {
        echo 'No transactions found';
    }
}

curl_close($ch);
