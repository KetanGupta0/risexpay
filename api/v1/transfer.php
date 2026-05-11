<?php
include 'connection.php'; // Ensure this file contains the database connection setup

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
    $route = isset($data['route']) ? $data['route'] : null;
    $ref_no = isset($data['ref_no']) ? $data['ref_no'] : null;
    $amount = isset($data['amount']) ? intval($data['amount']) : null;
    $customerName = isset($data['customer_name']) ? $data['customer_name'] : null;
    $account_number = isset($data['account_number']) ? $data['account_number'] : null;
    $ifcs = isset($data['ifsc']) ? $data['ifsc'] : null;
    
     
        // List required fields
    $required_fields = [
        'mid' => $mid,
        'apikey' => $apikey,
        'route' => $route,
        'ref_no' => $ref_no,
        'amount' => $amount,
        'customerName' => $customerName,
        'account_number' => $account_number,
        'ifsc' => $ifcs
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
       if (ctype_digit($ref_no)) {
        http_response_code(403); // Forbidden
        echo json_encode([
            "status" => "error",
            "msg" => "Invalid client_txn_id only numbers are not allowed"
        ]);
        exit;
    }
    
    // 1️⃣ CHECK IF MID EXISTS
    $query = "SELECT id, uname, api_key, payout_status,phone,ip_add_required FROM newusr WHERE mid = ?";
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
    
    $merchant = $result->fetch_assoc();   // MID exists → use this row
    
    // 2️⃣ NOW VALIDATE API KEY AGAINST THE SAME MERCHANT
    if ($merchant["api_key"] !== $apikey) {
    
        // API KEY WRONG
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "msg"    => "Wrong Merchant API KEY, please check your API KEY"
        ]);
        exit;
    }
    
    $usr_id = $merchant["id"];
    $payout_status = $merchant['payout_status'];
    $phone = isset($merchant['phone']) ? (string)$merchant['phone'] : '';
    $ip_add_required = $merchant['ip_add_required'];
    
    
     // Check if the payout_status is 'deactivate'
    if ($payout_status === 'deactivate') {
        // Return an error message in JSON format
        echo json_encode(array("status" => "error", "msg" => "Your Payout suspended Contact admin."));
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
    
    // if (strlen($ref_no) > 20) {
    // // Length of client_txn_id is greater than 10
    // http_response_code(400); // Bad Request
    // echo json_encode(array("status" => "error", "msg" => "Txn ID must be under 20 characters"));
    // exit;
    // }
    
    if (strlen($ref_no) < 10 || strlen($ref_no) > 20) {
    http_response_code(400);
    echo json_encode(array(
        "status" => "error",
        "msg" => "Txn ID length must be between 10 and 20 characters"
        ));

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
    
      if ($amt < 1 || $amt >= 100000) {

    // The amount is less than the minimum allowed
    http_response_code(403); // Forbidden
    echo json_encode(array(
        "status" => "error", 
        "msg" => "Amount should be at least greater than 100."
    ));
    exit;
    }
    
    // ✅ FETCH COMMISSION RULE FOR USER
    $sql = "SELECT * FROM user_commission_rules 
            WHERE usr_id = ? 
            AND min_amt <= ? 
            AND (max_amt IS NULL OR max_amt >= ?) 
            ORDER BY min_amt DESC LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idd", $usr_id, $amt, $amt);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // ✅ IF NO COMMISSION RULE FOUND
    if ($result->num_rows === 0) {
        http_response_code(403);
        echo json_encode([
            "status" => "error",
            "msg" => "Schema not set yet"
        ]);
        exit;
    }
    // ✅ FETCH RULE
    $rule = $result->fetch_assoc();
    
     // ✅ CALCULATE COMMISSION
    if ($rule['type'] == 'flat') {
        $charges_charge = $rule['value'];   
    } else {
        $charges_charge = ($amt * $rule['value'] / 100);
    }
    
    // ✅ GST APPLY
    $gst_value = ($charges_charge * $rule['gst_percent'] / 100);
    $charges_charge = $charges_charge + $gst_value; 
    
    // ✅ ROUND COMMISSION TO 2 DECIMALS
    $charges_charge = round($charges_charge, 2);
    
    
       // Prepare the query to check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $usr_id = $row['id'];
    $u_name = $row['uname'];
    
    
    $user_id = $usr_id;


    $query_pay_link = "
    SELECT 
      newusr.id,newusr.usr_id,  newusr.uname, newusr.email,  
        newusr.pass,  newusr.status, newusr.pin,
        
        -- Payins
        COALESCE(add_money.total_amt, 0) AS total_amt_add_money,
        COALESCE(sabpaisa.amt, 0) AS total_amt_sabpaisa,
        COALESCE(admin_account_txn.amt, 0) AS total_amt_admin_account_txn,
        COALESCE(bharatpayments.amount, 0) AS payin_v1,
        COALESCE(load_wallet.amount, 0) AS  total_load_wallet,
        
        -- Payouts
        COALESCE(deduct_money.total_amt, 0) AS total_amt_deduct_money,
        COALESCE(manual_settle_acn_txn.amount, 0) AS total_amt_manual_settle_acn_txn,
        COALESCE(tpipay.amt, 0) AS total_amt_tpipay,
        COALESCE(anv_payout.amt, 0) AS total_amt_anv_payout,
        COALESCE(verification.amt, 0) AS total_amt_verification,

        -- Final Balance
        (
            COALESCE(add_money.total_amt, 0) +
            COALESCE(sabpaisa.amt, 0) +
            COALESCE(admin_account_txn.amt, 0) +
            COALESCE(bharatpayments.amount, 0)+
            COALESCE(load_wallet.amount, 0)
        ) - (
            COALESCE(deduct_money.total_amt, 0) +
            COALESCE(manual_settle_acn_txn.amount, 0) +
            COALESCE(tpipay.amt, 0) +
            COALESCE(anv_payout.amt, 0) +
            COALESCE(verification.amt, 0)
        )  - COALESCE(newusr.hold_amount, 0) AS final_amount

    FROM newusr

    LEFT JOIN (
        SELECT usr_id, SUM(total_amt) AS total_amt
        FROM add_money
        GROUP BY usr_id
    ) add_money ON newusr.id = add_money.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM sabpaisa
        WHERE claim = 1 AND status = 'SUCCESS'
        GROUP BY usr_id
    ) sabpaisa ON newusr.id = sabpaisa.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM admin_account_txn
        WHERE status = 'SUCCESS'
        GROUP BY usr_id
    ) admin_account_txn ON newusr.id = admin_account_txn.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM bharatpayments
        WHERE status = 'SUCCESS' AND settlement = 1
        GROUP BY usr_id
    ) bharatpayments ON newusr.id = bharatpayments.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(total_amt) AS total_amt
        FROM deduct_money
        GROUP BY usr_id
    ) deduct_money ON newusr.id = deduct_money.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM manual_settle_acn_txn
        WHERE status IN ('SUCCESS', 'Processing')
        GROUP BY usr_id
    ) manual_settle_acn_txn ON newusr.id = manual_settle_acn_txn.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM tpipay
        WHERE status = 'success'
        GROUP BY usr_id
    ) tpipay ON newusr.id = tpipay.usr_id
    
     LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM anv_payout
        WHERE status = 'success'
        GROUP BY usr_id
    ) anv_payout ON newusr.id = anv_payout.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM verification
        GROUP BY usr_id
    ) verification ON newusr.id = verification.usr_id
    
     LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM load_wallet
        WHERE status = 'SUCCESS'
        GROUP BY usr_id
    ) load_wallet ON newusr.id = load_wallet.usr_id

    WHERE newusr.id = ?
    GROUP BY newusr.id, newusr.usr_id, newusr.uname, newusr.email, newusr.pass, newusr.status, newusr.pin
";

    $stmt_pay_link = $conn->prepare($query_pay_link);
    if ($stmt_pay_link) {
        $stmt_pay_link->bind_param("i", $user_id);
        $stmt_pay_link->execute();
        $result_pay_link = $stmt_pay_link->get_result();
        $row_pay_link = $result_pay_link->fetch_assoc();
    
        $total_balance = isset($row_pay_link['final_amount']) ? (float) $row_pay_link['final_amount'] : 0.0;
    }
    
    else {
        echo "Error preparing statement: " . $conn->error;
    }
        
   
    
    // $amount_chk = $amount+($amount * $charges_charge);
    
    $amount_chk = $amount+$charges_charge;
    
    
        // Prepare the query to check if the $mid exists in the newusr database
    $query3 = "SELECT payout_range FROM newusr WHERE mid = ?";
    $stmt3 = $conn->prepare($query3);
    $stmt3->bind_param("s", $mid);
    $stmt3->execute();
    $result3 = $stmt3->get_result();
    $row3 = $result3->fetch_assoc();
    $payout_min_bal = $row3['payout_range'];
    
    // Check if the amount to be withdrawn is greater than the total balance
      if ($total_balance < $payout_min_bal) {
           
      // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode(array(
            "status" => "error", 
            "msg" => "Low balance in you account. Maintain ". htmlspecialchars(number_format($payout_min_bal, 2)) ." to make Payout."
        ));
        exit;
        
    } else if ($amount_chk > $total_balance) {
            
            // $mid not found in newusr database
            http_response_code(403); // Forbidden
            echo json_encode(array(
                "status" => "error", 
                "msg" => "You don't have sufficient balance. Recharge Wallet! Your total balance is " . htmlspecialchars(number_format($total_balance, 2)) . "."
            ));
            exit;
        }
        
        
        $query = mysqli_query($conn, "SELECT * FROM newusr WHERE id='$user_id'");
        $row = mysqli_fetch_array($query);
        $email = $row['email'];
        $uname = $row['uname'];
        // $charges_charge = $row['payout_comm'];  
        
         ////////////////////////////////// Route 1 //////////////////////// Tpipay
    if ($route == 1) {
        
            // echo json_encode(array("status" => "success", "msg" => "route1 Down "));
            
                    function processName($name) {
        // Remove all spaces from the string
        $nameWithoutSpaces = str_replace(" ", "", trim($name));
        
        // Take the first 5 characters and convert to lowercase
        return strtolower(substr($nameWithoutSpaces, 0, 50));
        }
        
        $finalResult1 = processName($customerName);
        $finalResult2 = processName($u_name);
        $bank = substr($ifcs, 0, 4);
        
        
          $my_mid = 'RPAYZ5799011704';
          $apikey = 'ceq9qd8jui4ct45i';

         // Define the API URL for transfer
        $api_url = 'https://api.rockypayz.shop/api/v-secure-core/transfer';

        // Define the payload for transfer
        $data = array(
            "mid" => $my_mid,
            "apikey" => $apikey,
            "amount" => $amt,
            "customer_name" => $finalResult1,
            "route" => 1, // The route selected by the user
            "ref_no" => $ref_no, // Use client_txn_id as ref_no
            "account_number" => $account_number,
            "ifsc" => $ifcs
            // "customer_mobile" => $mobile
        );
        
        //   echo "<pre>"; print_r($data); echo "</pre>";

    // Initialize cURL
    $ch = curl_init();


    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($data))
    ));
    
  


    // Execute cURL request
    $response = curl_exec($ch);
    curl_close($ch);
    


          $responseData = json_decode($response, true);
          
        //   echo json_encode($responseData);
            
             if ($responseData['statuscode'] === "TXN") {
            
             $utr = $responseData['data']['UTR'] ?? $responseData['data']['order_id'];
        
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = date('Y-m-d H:i:s');
        
            $reason = 'api_payout';
            
            
              // ✅ UPDATE AMOUNT TO ADD COMMISSION
                $amt = $amt + $charges_charge;
                
                // ✅ ROUND FINAL AMOUNT TO 2 DECIMALS
                $amt = round($amt, 2);
                
                $status = $responseData['data']['status'];
        
            // Prepare and execute DB insert
            $insert_query = "INSERT INTO tpipay (addedAt, usr_id, mid, txn_id, account_no, ifcs, utr, beni_name, sender_name, amt, commsion, reason, status)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("sssssssssssss", $timestamp, $usr_id, $mid, $ref_no, $account_number, $ifcs, $utr, $customerName, $uname, $amt, $charges_charge, $reason, $status);
        
            $stmt->execute();
            $stmt->close();
        
            // ✅ Trigger webhook safely (no output interference)
            $webhookUrl ="https://risexpay.in/dashboard/cron/webhook_url_db_payout.php";
            $chs = curl_init($webhookUrl);
            curl_setopt($chs, CURLOPT_RETURNTRANSFER, true); // return response instead of output
            curl_setopt($chs, CURLOPT_HEADER, false);
            curl_setopt($chs, CURLOPT_TIMEOUT, 10);
            $webhookResponse = curl_exec($chs);
        
            if (curl_errno($chs)) {
                error_log("Webhook failed: " . curl_error($chs));
            }
        
            curl_close($chs);
        
            // ✅ Set header for JSON response
            header('Content-Type: application/json');
        
            // ✅ Prepare and return API response
            $responseArray = [
                "statuscode" => $responseData['statuscode'],
                "msg" => $responseData['msg'],
                "data" => [
                    "TXN_Time" => $timestamp,
                    "TXN_ID" => $ref_no,
                    "Amount" => (int) ($amt - $charges_charge),              // original amount
                    // "Fees" => $charges_charge,
                    "UTR" => $utr,
                    "status" => $status
                ]
            ];
        
            echo json_encode($responseArray);

             

          }
          
          
          else {
            
            
                $utr = 'NA';
                 
              date_default_timezone_set('Asia/Kolkata');
                $timestamp = date('Y-m-d H:i:s');
            
                $reason = 'api_payout';
            
                // ✅ UPDATE AMOUNT TO ADD COMMISSION
                $amt = $amt + $charges_charge;
                
                // ✅ ROUND FINAL AMOUNT TO 2 DECIMALS
                $amt = round($amt, 2);
                $status = 'failed';

                
            
                // Prepare and execute DB insert
                $insert_query = "INSERT INTO tpipay (addedAt, usr_id, mid, txn_id, account_no, ifcs, utr, beni_name, sender_name, amt, commsion, reason, status)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insert_query);
                $stmt->bind_param("sssssssssssss", $timestamp, $usr_id, $mid, $ref_no, $account_number, $ifcs, $utr, $customerName, $uname, $amt, $charges_charge, $reason, $status);
            
                $stmt->execute();
                $stmt->close();
            
                // ✅ Trigger webhook safely (no output interference)
                $webhookUrl = "https://risexpay.in/dashboard/cron/webhook_url_db_payout.php";
                $chs = curl_init($webhookUrl);
                curl_setopt($chs, CURLOPT_RETURNTRANSFER, true); // return response instead of output
                curl_setopt($chs, CURLOPT_HEADER, false);
                curl_setopt($chs, CURLOPT_TIMEOUT, 10);
                $webhookResponse = curl_exec($chs);
            
                if (curl_errno($chs)) {
                    error_log("Webhook failed: " . curl_error($chs));
                }
            
                curl_close($chs);
            
                // ✅ Set header for JSON response
                header('Content-Type: application/json');
            
                // ✅ Prepare and return API response
                $responseArray = [
                    "statuscode" => $responseData['statuscode'],
                    "msg" => "Payment Failed!",
                    "data" => [
                        "TXN_Time" => $timestamp,
                        "TXN_ID" => $ref_no,
                        "Amount" => (int) ($amt - $charges_charge),              // original amount
                        // "Fees" => $charges_charge,
                        "UTR" => $utr,
                        "status" => $status
                    ]
                ];
                
                 echo json_encode($responseData);
                 
            
        }
        
        
   
            
            
    } 

    
    
    
    
  
}  else {
    // If the request is not POST, return an error response
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(array("status" => false, "msg" => "Method not allowed"));
}
    

?>