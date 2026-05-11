<?php
include 'connection.php'; // Ensure this file contains the database connection setup
include 'sabpaisa/Authentication.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the raw POST data
    $postData = file_get_contents("php://input");

    // Decode the JSON data
    $data = json_decode($postData, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        // Handle JSON parsing error
        http_response_code(400);
        echo json_encode(array("status" => "error", "msg" => "Invalid JSON"));
        exit;
    }

    // Extract individual data elements "apikey" => $apikey,
    
    $mid = isset($data['mid']) ? $data['mid'] : null;
    $apikey = isset($data['apikey']) ? $data['apikey'] : null;
    $route = isset($data['route']) ? $data['route'] : null;
    $client_txn_id = isset($data['client_txn_id']) ? $data['client_txn_id'] : null;
    $amount = isset($data['amount']) ? $data['amount'] : null;
    // $p_info = isset($data['p_info']) ? $data['p_info'] : null;
    // $customerName = isset($data['customer_name']) ? $data['customer_name'] : null;
    // $customerEmail = isset($data['customer_email']) ? $data['customer_email'] : null;
    $customer_mobile = isset($data['customer_mobile']) ? $data['customer_mobile'] : null;
    // $redirect_url = isset($data['redirect_url']) ? $data['redirect_url'] : null;
    
    // List required fields
    $required_fields = [
        'mid' => $mid,
        'apikey' => $apikey,
        'route' => $route,
        'client_txn_id' => $client_txn_id,
        'amount' => $amount,
        'customer_mobile' => $customer_mobile
    ];
    
    // Check for missing or empty parameters
    foreach ($required_fields as $key => $value) {
        if (empty($value)) {
            http_response_code(403); // Forbidden
            echo json_encode([
                "status" => "error",
                "msg" => "Invalid parameter: '$key' is missing or empty"
            ]);
            exit;
        }
    }
        
    
    
    // Validate: must be alphanumeric AND not purely numeric
       if (ctype_digit($client_txn_id)) {
        http_response_code(403); // Forbidden
        echo json_encode([
            "status" => "error",
            "msg" => "Invalid client_txn_id — only numbers are not allowed"
        ]);
        exit;
    }

    // Check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if the $client_txn_id exists in the 'bharatpayments' table
    $query = "SELECT 'bharatpayments' AS table_name FROM bharatpayments WHERE orderId = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $client_txn_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // If the order ID exists, return an error response
        http_response_code(403); // Forbidden
        echo json_encode(array("status" => "error", "msg" => "Order ID exists, use a different Order ID"));
        exit;
    }

    
     // Check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // for MID
    if ($result->num_rows === 0) {
        // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode(array("status" => "error", "msg" => "Wrong Merchant Id, check your ID "));
        exit;
    }
    
   
    
     // Check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE api_key = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $apikey);
    $stmt->execute();
    $result = $stmt->get_result();

    // for API
    if ($result->num_rows === 0) {
        // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode(array("status" => "error", "msg" => "Wrong Merchant API KEY, check your API KEY "));
        exit;
    }
    
    
    // Prepare the query to check if the $mid exists in the newusr database
    $query = "SELECT  payin_status FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $payin_status = $row['payin_status'];
    
    // Check if the payout_status is 'deactivate'
    if ($payin_status === 'deactivate') {
        // Return an error message in JSON format
        echo json_encode(array("status" => "error", "msg" => "Payin Suspended for your account. Contact admin."));
        exit;
    }
    
        // Ensure $client_txn_id is treated as a string
       // Remove leading and trailing dots from $client_txn_id
    if (is_string($client_txn_id)) {
        $client_txn_id = trim($client_txn_id, '.');
    } elseif (is_array($client_txn_id)) {
        // Handle case where $client_txn_id is incorrectly parsed as an array
        $client_txn_id = implode('', $client_txn_id); // Concatenate elements if it's an array
        $client_txn_id = trim($client_txn_id, '.');
    }
    
    
    $row = $result->fetch_assoc();
    $amt = $amount;
    
    if (strlen($client_txn_id) > 30) {
    // Length of client_txn_id is greater than 10
    http_response_code(400); // Bad Request
    echo json_encode(array("status" => "error", "msg" => "Txn ID must be under 30 characters"));
    exit;
    }
    
     if ($amount < 100) {

    // The amount is less than the minimum allowed
    http_response_code(403); // Forbidden
    echo json_encode(array(
        "status" => "error", 
        "msg" => "Amount should be at least greater than 100."
    ));
    exit;
    }
    
    // Prepare the query to check if the $mid exists in the newusr database
    $query = "SELECT id FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $usr_id = $row['id'];
    



    if ($route == 1) {
        
        
    
    
    
    $query = "SELECT token FROM paytm_token WHERE status = 'Active'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $stmt->bind_result($token);
    $stmt->fetch();
    $stmt->close();
        
        
       // Set the API endpoint URL
    $api_url = 'https://brainviewitpayin.site/api/create-order';
    
 
    
    $responseData = array(
            'customer_mobile' => $customer_mobile,
            'user_token' => $token,
            'amount' => $amt,
            'order_id' => $client_txn_id,
            'redirect_url' => 'https://api.rockypayz.shop/api/payment/route/v1/success.php?order_id=' . urlencode($client_txn_id),
            'remark1' => 'Thank using Rockypayz',
            'remark2' => '',
        );
        

    // // Initialize cURL session
    $ch = curl_init();
    
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($responseData)); 


    // Execute the cURL request
    $api_response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($api_response === false) {
        // Handle cURL error
        http_response_code(500);
        echo json_encode(array("status" => false, "msg" => "cURL error: " . $curl_error));
        exit;
    }

    // Decode API response
    $responseArray = json_decode($api_response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        // Handle JSON parsing error
        http_response_code(500);
        echo json_encode(array("status" => false, "msg" => "Invalid JSON response from API"));
        exit;
    }
    
    
    
    $query = mysqli_query($conn, "SELECT * FROM newusr WHERE id='$usr_id'");
    $row = mysqli_fetch_array($query);
    $payin_comm = $row['payin_comm'];


    $payin_comm = isset($payin_comm) ? $payin_comm : 0.0062; // Set default value if not already defined
    // Calculate 18% GST
    $payin_comm_gst = $payin_comm * 0.18;
    // (Optional) If you want total including GST
    $payin_comm_total = $payin_comm + $payin_comm_gst;
    
    $camt = $amount - ($amount * $payin_comm_total);
    $camt = floor($camt * 100) / 100;
    
    // Prepare data for insertion into bharatpayments database
    $insert_query_bharatpayments = "INSERT INTO bharatpayments (usr_id,mid, orderId, amount,commission, pay_bal,gst,paylink) VALUES (?, ?, ?,?,?,?,?,?)";
    $stmt = $conn->prepare($insert_query_bharatpayments);
    $stmt->bind_param("ssssssss", $usr_id, $mid, $client_txn_id,$camt,$payin_comm, $amount,$payin_comm_gst,$responseArray['result']['payment_url']);
    $stmt->execute();
    
    // ✅ Generate secure token for hidden payment link
    $secure_token = bin2hex(random_bytes(16));
    
    // Save session data with expiry (4 minutes)
    $insert_session = "INSERT INTO payment_sessions_v1 
       (usr_id, mid, orderId, amount, commission, pay_bal, paylink, token, expiry, created_at) 
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, 
              DATE_ADD(CONVERT_TZ(NOW(), '+00:00', '+05:30'), INTERVAL 4 MINUTE), CONVERT_TZ(NOW(), '+00:00', '+05:30'))";
    
    $stmt = $conn->prepare($insert_session);
    $stmt->bind_param(
        "ssssssss",
        $usr_id,
        $mid,
        $client_txn_id,
        $camt,
        $payin_comm,
        $amount,
        $responseArray['result']['payment_url'],
        $secure_token
    );
    $stmt->execute();
    
        // Extract required fields from the response
         // ✅ Return clean response
        $result = array(
            'status' => 'True',
            'validity' => "Warning: Every Payment Link will be valid for 4 minutes only",
            'msg' => 'Order created successfully',
            'client_txn_id' => $client_txn_id,
            'payment_url' => 'https://api.rockypayz.shop/api/payment/route/v1/pay.php?token=' . urlencode($secure_token)
        );
    

    // Set content type to JSON
    header('Content-Type: application/json');

    // Send the extracted data as a formatted JSON
    echo json_encode($result, JSON_PRETTY_PRINT);

    
    
    
    }
    
       else if ($route == 2) {
        
        echo json_encode(array("status" => "success", "msg" => "route2 Under Maintainace try after sometime!"));
        
        
    }
    
    

    
     else if ($route == 3) {
  // sabpaisa............
  
      echo json_encode(array("status" => "success", "msg" => "Route 3 Under maintenance! Contact to admin"));
   
    
    }
    
     
     else if ($route == 4) {
        
    echo json_encode(array("status" => "success", "msg" => "Route 4 Under maintenance! Contact to admin"));

    
        }
    
    
    else if ($route == 5) {
        
    // echo json_encode(array("status" => "success", "msg" => "Route 5"));
    
    echo json_encode(array("status" => "success", "msg" => "Route 5 Under maintenance! It will be resume soon"));
    
    
    
    }
    
        else if ($route == 6) {
            
            // freecharge...........
        
         echo json_encode(array("status" => "success", "msg" => "route6 Under Maintainace try after sometime!"));
        
     
         
    
    }
    
    

        
        
        
    }


else {
    // If the request is not POST, return an error response
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(array("status" => false, "msg" => "Method not allowed"));
}




?>
