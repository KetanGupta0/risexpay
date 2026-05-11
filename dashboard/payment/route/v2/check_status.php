<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the order_id from POST data
    $client_txn_id = $_POST['order_id'];

// API endpoint URL for Bharat Payments
$bharatUrl = "https://bharatpayments.online/api/check-order-status";

// POST data for Bharat Payments
$bharatPostData = array(
    "user_token" => "3b5a65c28184fb285ab2751307c8908c",
    "order_id" => $client_txn_id
);

// Initialize cURL session for Bharat Payments
$ch = curl_init($bharatUrl);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($bharatPostData));

// Execute cURL session and get the response
$bharatResponse = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo json_encode([
        "status" => "error",
        "message" => "cURL Error: " . curl_error($ch)
    ]);
    exit;
}

// Close cURL session
curl_close($ch);

// Decode the JSON response
$bharatResponseData = json_decode($bharatResponse, true);

// Initialize response
$responseMsg = [
    "status" => "error",
    "message" => "Invalid response from API"
];

// Check Bharat Payments API response
if (!empty($bharatResponseData) && isset($bharatResponseData['message'])) {
    if ($bharatResponseData['message'] === "Transaction Pending") {
        // Check FreeCharge
        $txnrefnote = $client_txn_id;
        $freeChargeUrl = "https://www.freecharge.in/thv/listv3?fcAppType=MSITE";

        $freeChargePayload = json_encode([
            "isAndroid" => false,
            "fromDate" => null,
            "toDate" => null,
            "paymentStatus" => "",
            "paymentDirection" => "",
        ]);

        $freeChargeHeaders = [
            "Content-Type: application/json",
            "Cookie: app_fc=uE7hVQspD47b02A-fZuobDV0_7DXudvVjx3KRVZr84rq5XrpzVv9fRw2pyBU46ESnO-hi2Af8GPbJX0mkE3SHCLtGzebRG668HygCjhQu_MKQzVnLRQbpTe-Orwi5EDL",
            "Content-Length: " . strlen($freeChargePayload),
        ];

        $ch = curl_init($freeChargeUrl);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $freeChargePayload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $freeChargeHeaders);

        $freeChargeResponse = curl_exec($ch);
        if (curl_errno($ch)) {
            echo json_encode([
                "status" => "error",
                "message" => "Request Error: " . curl_error($ch)
            ]);
            exit;
        }

        curl_close($ch);

        $freeChargeResponseData = json_decode($freeChargeResponse, true);

        if (!empty($freeChargeResponseData["data"]["globalTransactions"])) {
            $transactions = $freeChargeResponseData["data"]["globalTransactions"];
            $found = false;

            foreach ($transactions as $transaction) {
                if ($transaction["txnType"] == "PAYMENT" && $transaction["isUPI"] == true && $transaction["txnDetails"]["status"] == "SUCCESS" && $transaction["txnDetails"]["paymentDirection"] == "CREDIT") {
                    foreach ($transaction["billerInfo"]["billerMetaData"] as $metaData) {
                        if ($metaData["sectionHeading"] == "Payment Information") {
                            foreach ($metaData["sectionDetails"] as $detail) {
                                if ($detail["name"] == "Comments" && $detail["value"] == $txnrefnote) {
                                    $found = true;
                                    break 3;
                                }
                            }
                        }
                    }
                }
            }

            if ($found) {
                $responseMsg = [
                    "status" => true,
                    "message" => "Transaction found in FreeCharge"
                ];
            } else {
                $responseMsg = [
                    "status" => false,
                    "message" => "Transaction not found or not successful in FreeCharge"
                ];
            }
        } else {
            $responseMsg = [
                "status" => false,
                "message" => "No transactions found in FreeCharge"
            ];
        }

        // Check if both conditions are met
        if ($responseMsg['message'] === "Transaction not found or not successful in FreeCharge" && $bharatResponseData['message'] === "Transaction Pending") {
            $responseMsg = [
                "status" => false,
                "message" => "Transaction not done yet"
            ];
        }
    } else {
        $responseMsg = [
            "status" => false,
            "message" => "Transaction not done yet in Bharat Payments"
        ];
    }
}

// Return response
echo json_encode($responseMsg);
exit;
}
?>
