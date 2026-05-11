
<?php

include'connection.php';

// Capture the order ID from the redirect URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

$query = "SELECT token FROM paytm_token WHERE status = 'Active'";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($token);
$stmt->fetch();
$stmt->close();

if ($order_id) {
    // API URL and request data
    // $api_url = 'https://bharatpayments.online/api/check-order-status';
    // 3b5a65c28184fb285ab2751307c8908c
    
    $api_url = 'https://brainviewitpayin.site/api/check-order-status';
    $responseData = array(
       "user_token" => $token, //b76bf1184850c91e2435421efcff000d 3595eee53c2aae44b26b8e1ed8b4db39  8ccab5db952deca7ec64168613f486db
        "order_id" => $order_id
    );

    // Initialize cURL session
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($responseData));

    // Execute the cURL request
    $api_response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);


    // Decode the API response
    $response = json_decode($api_response, true);

    if ($response['message'] === 'Transaction Successfully') {
        // Extract necessary data from the API response
        $status = $response['result']['txnStatus'];
        $utr = $response['result']['utr'];
        $msg = $response['message'];
        $date_at = $response['result']['date'];

        // Update the bharatpayments table
        $stmt = $conn->prepare("UPDATE bharatpayments SET date_at= ?, status = ?, utr = ?, message= ? WHERE orderId = ?");
        $stmt->bind_param("sssss",$date_at, $status, $utr,$msg, $order_id);

        if ($stmt->execute()) {
            // echo "Order ID: $order_id successfully updated.";
            
             // Define the URL to hit
            $url = "https://dashboard.rockypayz.shop/cron/webhook_url_db_payin.php";
        
            // Initialize cURL
            $ch = curl_init($url);
        
            // Set cURL options
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); // Do not capture the response
            curl_setopt($ch, CURLOPT_HEADER, false);         // Do not include the headers in the output
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);          // Timeout after 10 seconds
        
            // Execute the request
            curl_exec($ch);
        
            // Check for errors
            if (curl_errno($ch)) {
                error_log("Failed to hit webhook URL: " . curl_error($ch));
            }
        
            // Close cURL
            curl_close($ch);
            
            
        } else {
            // echo "Error updating record: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        // echo "API Response Error: " . json_encode($response);
    }
} else {
    echo "Order ID not found.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="nofollow, noindex">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Confirmation</title>

  <!-- Font Awesome for icons -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-yz5sR0d4DkVOnV1ZPOsZ8jvYPG9gTOSLbTdLbWjUgnywok0rjHbTxN5Gc2p5Z5AG0D3Xh0FhCiqbJr7x1Z+log=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />

  <style>
    body {
      margin: 0;
      height: 100vh;
      background: linear-gradient(135deg, #a8edea, #fed6e3);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Segoe UI", Arial, sans-serif;
    }

    .qr-container {
      width: 340px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    .header {
      background-color: #0A76E9;
      color: white;
      padding: 18px 10px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .header img {
      height: 32px;
      margin-right: 10px;
    }

    .brand {
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .success-icon {
      font-size: 70px;
      color: #28a745;
      margin: 25px 0 10px;
      animation: pulse 1.5s infinite;
    }

    .status-text {
      color: #28a745;
      font-size: 22px;
      font-weight: 600;
    }

    .message {
      color: #555;
      font-size: 14px;
      margin: 10px 0 25px;
    }

    .footer {
      background: #f8f9fa;
      border-top: 1px solid #eee;
      padding: 10px;
      font-size: 12px;
      color: #666;
    }

    .footer i {
      font-size: 13px;
      margin-right: 4px;
      color: #007bff;
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 0.9; }
      50% { transform: scale(1.1); opacity: 1; }
      100% { transform: scale(1); opacity: 0.9; }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="qr-container">
    <div class="header">
      <div style="display: flex; align-items: center;">
        <img src="logo.png" alt="Logo">
        <span class="brand">Rockypayz</span>
      </div>
      <i class="fa-solid fa-shield-halved"></i>
    </div>

    <div class="content">
      <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
      <div class="status-text">Payment Successful</div>
      <div class="message">Your transaction has been securely processed.<br> You can now close this window.</div>
    </div>

    <div class="footer">
      <i class="fa-solid fa-lock"></i>
      <i class="fa-solid fa-key"></i>
      <i class="fa-solid fa-shield"></i>
      Encrypted by <strong>Rockypayz Secure Network</strong>
    </div>
  </div>

</body>
</html>
