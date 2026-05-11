<?php
// Check if the 'upi_id' parameter exists in the POST request
if (isset($_POST['upi_id'])) {
    // Retrieve the UPI ID from the POST request
    $upi_id = trim($_POST['upi_id']);
    
    // Function to generate a 5-digit transaction ID
    function generateTxnId() {
        return str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
    }
    
    // Example usage
    $txn_id = generateTxnId();

    // Sanitize the UPI ID
    $upi_id = htmlspecialchars($upi_id, ENT_QUOTES, 'UTF-8');

    // API URL and parameters
    $apiUrl = "https://dashboard.goterpay.com/api/v3/verification/upivalidate";
    $apiParams = [
        'mid' => 'G166442946',
        'mkey' => 'BABU142241',
        'subwallet' => 'GQ6VS2GV8XZKBVTYP4T6H',
        'txnid' => $txn_id,
        'vpa' => $upi_id
    ];

    // Initialize cURL
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $apiUrl . '?' . http_build_query($apiParams));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, false); // Use GET method for this request

    // Execute cURL request and get the response
    $response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        echo "cURL error: " . curl_error($ch);
    } else {
        // Return the API response
        echo $response;
    }

    // Close cURL session
    curl_close($ch);

} else {
    // Return an error message if the UPI ID is not set
    echo "UPI ID not provided.";
}
?>
