
<?php

include'connection.php';

// Capture the order ID from the redirect URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if ($order_id) {
    // API URL and request data
    // $api_url = 'https://bharatpayments.online/api/check-order-status';
    // 3b5a65c28184fb285ab2751307c8908c
    
    $api_url = 'https://bharat4pay.online/api/check-order-status';
    $responseData = array(
       "user_token" => "4d76ca730939b1d78ed881936ee3fa37",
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
            $url = "https://merchant.bharatupi.online/api/cron/webhook_url_db_payin.php";
        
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
        echo "API Response Error: " . json_encode($response);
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
    <!-- Include SweetAlert2 and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include QRCode.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
    <title>Payment Conformation</title>
    <style>
        body {
            background: #667eea;
            background: -webkit-linear-gradient(to right, #AFEEF1, #667eea);
            background: linear-gradient(to right, #AFEEF1, #667eea);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        
        
        .qr-container {
            background: #f7faf7;
            padding: 0px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 330px;
            border-radius: 8px;
        }
        
        
        .header {
            background-color: #0A76E9;
            color: white;
            padding: 20px 10px; /* Increase padding: 20px top/bottom, 10px left/right */
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top-left-radius: 8px; /* Rounded corners on the top left */
            border-top-right-radius: 8px; /* Rounded corners on the top right */
            border-bottom-left-radius: 0; /* No rounded corners on the bottom left */
            border-bottom-right-radius: 0; /* No rounded corners on the bottom right */
        }
        .header img {
            height: 30px; /* Adjust the size of the logo */
            margin-right: 10px;
        }
        .cancel {
            font-size: 24px; /* Size of the cancel symbol */
            cursor: pointer;
        }
    .qr-box {
      background-color: #fafafa;
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px; /* Add some space between method box and QR box */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add shadow */
      margin-left: 15px;
      margin-right: 15px;
    }

    .qr-header {
      background-color: darkblue;
      color: white;
      padding: 10px 0; /* Adjust padding to make the header full width */
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      margin-bottom: 20px; /* Add some space between header and box */
    }

    </style>
</head>
<body>
    

    <div class="qr-wrapper">
        <div class="qr-container">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <img src="logo.png" alt="Logo"> 
                    <span>Bharat4u Technologies</span><!-- Replace your Name -->
                </div>
                <!--<div class="cancel">&times;</div>-->
            </div>
            
           <div class="qr-box">
    <div class="qr-header">Payment Conformation</div>
    <img src="sussess.gif" alt="Description of image" width="150" height="150">
    <br> <!-- Line break to ensure "Payment Done" is on a new line -->
    <span style="color: green; font-family: Impact; font-size: 24px;" class="blink">Payment Done</span>
</div>

<div style="padding:10px">

 <small>Now close this window</small> </div>

</body>
</html>