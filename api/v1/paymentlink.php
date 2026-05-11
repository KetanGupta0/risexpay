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

    // Extract individual data elements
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
    if ($paymentlink_status === 'deactivate') {
        // Return an error message in JSON format
        echo json_encode(array("status" => "error", "msg" => "Your Payment Link Service suspended Contact admin."));
        exit;
    }
    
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
    
    function generate_hash(array $data, string $key_id, string $key_secret): string
    {
        $values = flatten_and_sort($data);
        $values[] = $key_id;
        $payload = implode("|", $values);
    
        return hash_hmac('sha256', $payload, $key_secret);
    }
    
    function flatten_and_sort(array $data): array
    {
        $result = [];
    
        $flatten_recursive = function ($value) use (&$result, &$flatten_recursive) {
            if ($value === null) return;
    
            if (is_array($value)) {
                if (array_keys($value) !== range(0, count($value) - 1)) {
                    ksort($value);
                    foreach ($value as $v) {
                        $flatten_recursive($v);
                    }
                } else {
                    foreach ($value as $item) {
                        $flatten_recursive($item);
                    }
                }
            } else {
                $result[] = (string)$value;
            }
        };
    
        ksort($data);
        foreach ($data as $value) {
            $flatten_recursive($value);
        }
    
        return $result;
    }
    
    
    $payload = [
        "client_request_id"=> $ref_no,
        "client_customer_id"=> $u_name. '_' . time(),
        "payment_system"=> "PAYTM",
        "amount"=> (int)$amount,
        "currency"=> "INR",
        "redirect_success_url"=> $redirect_url ?? "https://risexpay.in/success_payment.php",
        "redirect_return_url"=> $redirect_url ?? "https://risexpay.in/success_payment.php",
        "webhook_url" => "https://risexpay.in/paymentliniwebhook.php",
        "notes" => [
            "purpose"=> "monthly subscription",
            "invoice_id"=>"INV-2023-05-001",
        ]
    ];
    
    $signature = generate_hash($payload, API_KEY, SECRET_KEY);

    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.upeeqst.com/api/v1/payment/requests",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "x-key-id: " . API_KEY,
            "x-signature: " . $signature
        ],
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    $status = $result['status'] ?? 'pending';

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    $stmt = $conn->prepare("INSERT INTO orders 
    (user_id, order_id, amount, payload, response, status) 
    VALUES (?, ?, ?, ?, ?, ?)");
    
    $request_json = json_encode($payload);
    $response_json = json_encode($result);
    
    $stmt->bind_param(
        "ssdsss", 
        $user_id,
        $ref_no,
        $amount,
        $request_json,
        $response_json,
        $status
    );
    
    $stmt->execute();
    $stmt->close();
    $conn->close();
    
    
    if (!$result) {
        echo json_encode([
            "status" => false,
            "message" => "Invalid API response",
            "raw" => $response
        ]);
        exit;
    }
    if (isset($result['error']) || (isset($result['code']) && $result['code'] != 200)) {
        echo json_encode([
            "status" => false,
            "error_code" => $result['code'] ?? '',
            "error" => $result['error'] ?? 'API Error',
            "message" => $result['message'] ?? 'Something went wrong'
        ]);
        exit;
    }
        
    echo json_encode([
        "status" => true,
        "payment_link" => $result['data']['payment_link'] ?? $result['payment_link'] ?? ''
    ]);
    exit;

}

?>