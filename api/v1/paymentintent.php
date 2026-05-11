<?php

include 'connection.php'; // Ensure this file contains the database connection setup
require 'config.php';
// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
     header('Content-Type: application/json');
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

    $mid = isset($data['mid']) ? $data['mid'] : null;
    $apikey = isset($data['apikey']) ? $data['apikey'] : null;
    $ref_no = isset($data['ref_no']) ? $data['ref_no'] : null;
    $amount = isset($data['amount']) ? intval($data['amount']) : null;
    $customerName = isset($data['customer_name']) ? $data['customer_name'] : null;
    $redirect_url = isset($data['redirect_url']) ? $data['redirect_url'] : null;
    
     
        // List required fields
    $required_fields = [
        'mid' => $mid,
        'apikey' => $apikey,
        'ref_no' => $ref_no,
        'amount' => $amount,
        'customerName' => $customerName,
        'redirect_url' => $redirect_url,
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
    
    
       if (ctype_digit($ref_no)) {
        http_response_code(403); // Forbidden
        echo json_encode([
            "status" => "error",
            "msg" => "Invalid client_txn_id only numbers are not allowed"
        ]);
        exit;
    }
    
    // 1️⃣ CHECK IF MID EXISTS
    $query = "SELECT id, uname, api_key, paymentlink_status,phone,ip_add_required FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // MID NOT FOUND
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "msg"    => "Wrong Merchant ID, please check your MID"
        ]);
        exit;
    }
    
    $merchant = $result->fetch_assoc();   
    if ($merchant["api_key"] !== $apikey) {
    
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "msg"    => "Wrong Merchant API KEY, please check your API KEY"
        ]);
        exit;
    }
    
    $usr_id = $merchant["id"];
    $paymentlink_status = $merchant['paymentlink_status'];
    $phone = isset($merchant['phone']) ? (string)$merchant['phone'] : '';
    $ip_add_required = $merchant['ip_add_required'];
    
    
     // Check if the paymentlink_status is 'deactivate'
    // if ($paymentlink_status === 'deactivate') {
    //     // Return an error message in JSON format
    //     echo json_encode(array("status" => "error", "msg" => "Your Payment Link Service suspended Contact admin."));
    //     exit;
    // }
     
     // Ensure ref_no is treated as a string
    if (is_string($ref_no)) {
        $ref_no = trim($ref_no, '.');
    } elseif (is_array($ref_no)) {
        // Handle case where $ref_no is incorrectly parsed as an array
        $ref_no = implode('', $ref_no); // Concatenate elements if it's an array
        $ref_no = trim($ref_no, '.');
    }
   
    if (strlen($ref_no) > 20) {
    // Length of client_txn_id is greater than 10
    http_response_code(400); // Bad Request
    echo json_encode(array("status" => "error", "msg" => "Txn ID must be under 20 characters"));
    exit;
    }
     
         // Check if IP validation is required
    if ($ip_add_required === "Yes") {
    
        // Get client IP
        $clientIp = $_SERVER['REMOTE_ADDR'];
    
        // Validate IPv4
        
 
        if (!filter_var($clientIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            echo json_encode([
                "status" => "error",
                "message" => "IPv4 required. Use: curl_setopt(\$ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);"
            ]);
            exit;
        }
    
        // Handle IPv4-mapped IPv6 (::ffff:)
        if (filter_var($clientIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            if (strpos($clientIp, '::ffff:') === 0) {
                $clientIp = substr($clientIp, strrpos($clientIp, ':') + 1);
            }
        }
    
  
        // Fetch whitelisted IPs
        $stmt = $conn->prepare("SELECT ip_address FROM ip_whitelisting WHERE usr_id = ?");
        $stmt->bind_param("s", $usr_id);
        $stmt->execute();
        $stmt->store_result();
    
        $ip_add = [];
        $stmt->bind_result($ip_address);
    
        while ($stmt->fetch()) {
            $ip_add[] = $ip_address;
        }
    
        $stmt->close();
    
        // Validate IP
        if (!in_array($clientIp, $ip_add)) {
            http_response_code(403);
            echo json_encode([
                "status" => "error",
                "msg" => "Oops! Your IP: $clientIp isn't whitelisted."
            ]);
            exit;
        }
    
        // ⭐ IP VALID → ALLOW LOGIN
        // (Continue below to main login code)
    }
    
      $amt = $amount;
    
   
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $usr_id = $row['id'];
    $u_name = $row['uname'];
    
    
    
    
    $user_id = $usr_id;
    
    $postData = [
        "customer_mobile" => $phone,
        "user_token" => "e5d63bc27450f86a89942d0264a436fa",
        "amount" => number_format($amount, 2, '.', ''),
        "order_id" => $ref_no,
        "redirect_url" => $redirect_url ?? "https://risexpay.in/imbresponse.php",
        "remark1" => $u_name. '_' . time(),
        "remark2" => "Payment"
    ];
    
   
    
    $ch = curl_init("https://secure-stage.imb.org.in/api/create-order");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    
   
    if (isset($result['status']) && $result['status'] == 1) {

        $payment_url = $result['result']['payment_url'];

        // Save in DB
        $stmt = $conn->prepare("INSERT INTO orders (user_id,order_id, mobile, amount, payload) VALUES (?, ?, ?, ?,?)");
        $stmt->bind_param("sssds",$user_id, $order_id, $mobile, $amount, $payment_url);
        $stmt->execute();
        $stmt->close();

         echo json_encode([
            "status" => 1,
            "result" => [
                "payment_url" => $result['result']['payment_url'] ?? '',
                "paytm_link" => $result['result']['paytm_link'] ?? '',
                "phonepe_link" => $result['result']['phonepe_link'] ?? '',
                "bhim_link" => $result['result']['bhim_link'] ?? ''
            ]
        ]);
        exit;

    } else {
        echo json_encode([
            "status" => 0,
            "message" => $result['message'] ?? "Something went wrong"
        ]);
        exit;
    }
    
}

?>