<?php
include 'connection.php';
header('Content-Type: application/json');

// Fetch the posted data
$usr_id = $_POST['usr_id'];
$uname = $_POST['uname'];
$bank_name = $_POST['bank_name'];
$account_number = $_POST['account_number'];
$ifsc_code = $_POST['ifsc_code'];
$amount = $_POST['amount'];

// Check if the amount is greater than 100
if ($amount <= 100) {
    echo json_encode(['success' => false, 'message' => 'Amount must be greater than 100.']);
    exit;
}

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
    $stmt_pay_link->bind_param("i", $user_id);
    $stmt_pay_link->execute();
    $result_pay_link = $stmt_pay_link->get_result();
    $row_pay_link = $result_pay_link->fetch_assoc();

    $total_balance = isset($row_pay_link['final_amount']) ? (float) $row_pay_link['final_amount'] : 0.0;
    
 
    $query = mysqli_query($conn, "SELECT * FROM newusr WHERE id='$user_id'");
    $row = mysqli_fetch_array($query);
    $email = $row['email'];
    $uname = $row['uname'];
    $charges_charge = $row['payout_comm'];
    $payout_status = $row['payout_status'];
    
     // Check if the payout_status is 'deactivate'
    if ($payout_status === 'deactivate') {
        echo json_encode(['success' => false, 'message' => 'Payout deactivate.']);
            exit;
    }
    
    // Function to generate a 10-digit transaction ID
    function generateClientTxnId() {
        $randomNumbers = '';
        for ($i = 0; $i < 10; $i++) {
            $randomNumbers .= mt_rand(0, 9); // Generates a random number between 0 and 9
        }
        return $randomNumbers;
    }
    
    
        $txnid = generateClientTxnId();
    
     $amount_chk = $amount+($amount * $charges_charge);
     
        // Check if the requested amount is greater than the current balance
        if ($amount_chk > $total_balance) {
           echo json_encode([
            'success' => false,
            'message' => 'Requested amount exceeds the available balance: ' . number_format($total_balance, 2)
        ]);

            exit;
        }
        
        
         date_default_timezone_set('Asia/Kolkata');
        $amount += $amount * $charges_charge;
        $timestamp = date('Y-m-d H:i:s'); // Ensure the timestamp is in the correct format
    
        // Prepare the SQL statement to insert into the pay_out table
        $stmt = $conn->prepare("INSERT INTO manual_settle_acn_txn (txn_date,txn_id,usr_id,uname,bank_name,accn,ifcs,amount,commission) VALUES (?, ?, ?, ?,? ,?,? ,?,?)");
        $stmt->bind_param("sssssssss", $timestamp,$txnid, $usr_id,$uname, $bank_name,$account_number, $ifsc_code,  $amount, $charges_charge); // Corrected the parameter types
       // Execute the query
        if ($stmt->execute()) {
            // If the insertion was successful, return success response
            echo json_encode(['success' => true, 'message' => 'Settlement successful.']);
        } else {
            // If the insertion failed, return error response
            echo json_encode(['success' => false, 'message' => 'Error in inserting settlement data.']);
        }
        $stmt->close();

?>
