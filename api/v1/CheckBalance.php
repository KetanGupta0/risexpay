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
    
   

    // Check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode(array("status" => "error", "msg" => "Wrong Merchant Id, check your ID"));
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
    $query = "SELECT id FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $usr_id = $row['id'];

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
        COALESCE(imb_orders.amount, 0) AS total_imb_payin,
        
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
            COALESCE(load_wallet.amount, 0) +
            COALESCE(imb_orders.amount, 0)
        ) - (
            COALESCE(deduct_money.total_amt, 0) +
            COALESCE(manual_settle_acn_txn.amount, 0) +
            COALESCE(tpipay.amt, 0) +
            COALESCE(anv_payout.amt, 0) +
            COALESCE(verification.amt, 0)
        )  - COALESCE(newusr.hold_amount, 0)  AS final_amount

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

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM imb_orders
        WHERE status = 'COMPLETED' AND settled = 1
        GROUP BY usr_id
    ) imb_orders ON newusr.id = imb_orders.usr_id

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
            

        $data_result = array(
                    'status' => true, // First add 'status' as true
                    'statusMsg' => "Balance Fetched Successfully...!!",
                    'data' => array( // Add all other data inside 'msg'
                        'Main_Balance' => number_format($total_balance, 2)
                    )
                );
                
        echo json_encode($data_result);
                

}

else {
    // If the request is not POST, return an error response
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(array("status" => false, "msg" => "Method not allowed"));
}
?>
