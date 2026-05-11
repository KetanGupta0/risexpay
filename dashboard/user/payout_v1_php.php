
<?php
session_start();
include('connection.php');

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

// Fetch user details
$user_id = $_POST['uid'];;
$name = $_POST['name'];
$amt = $_POST['amt'];
$acno = $_POST['acno'];
$ifsc = $_POST['ifsc'];
$beni_name = $_POST['beni_name'];
$email = $_POST['email'];


        // echo "<script>
        //         alert('Closed This transaction!! Redirected to Payout V4 Press Ok');
        //         window.location.href = 'payout_v4.php'; // Redirect back to the form page
        //       </script>";
      

  // Validate required fields
    if (empty($acno) || empty($amt) || empty($ifsc)) {
       $errorMessage = 'Please fill in all required fields: Account Number, Amount, and IFSC.';
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
              icon: 'error',
              title: 'Missing Information',
              html: `$errorMessage`,
              confirmButtonText: 'OK'
            }).then(() => location.href = 'payout_v1.php');
          });
        </script>";
        exit;
    }
    

$query = mysqli_query($conn, "SELECT * FROM newusr WHERE id='$user_id'");
$row = mysqli_fetch_array($query);
$email = $row['email'];
$uname = $row['uname'];
// $charges_charge = $row['payout_comm'];
$payout_status = $row['payout_status'];
$mid = $row['mid'];

 // Check if the payout_status is 'deactivate'
    if ($payout_status === 'deactivate') {
              echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
              icon: 'warning',
              title: 'Payout Deactivated',
              html: `Your Service is currently deactivated !! Contact to admin!!!`,
              confirmButtonText: 'OK'
            }).then(() => location.href = 'payout_v1.php');
          });
        </script>";
        exit;
    }
    
    // ✅ FETCH COMMISSION RULE FOR USER
    $sql = "SELECT * FROM user_commission_rules 
            WHERE usr_id = ? 
            AND min_amt <= ? 
            AND (max_amt IS NULL OR max_amt >= ?) 
            ORDER BY min_amt DESC 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idd", $user_id, $amt, $amt);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // ✅ IF NO COMMISSION RULE FOUND
    if ($result->num_rows === 0) {
    
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'warning',
                title: 'schema not set',
                html: 'Schema is not set for you!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'payout_v1.php';
            });
        });
        </script>
        ";
    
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


 
// // Function to generate a 10-character alphanumeric transaction ID (mixed case)
// function generateClientTxnId() {
//     $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
//     $txnId = '';
//     for ($i = 0; $i < 10; $i++) {
//         $txnId .= $characters[mt_rand(0, strlen($characters) - 1)];
//     }
//     return $txnId;
// }

// $txnid = generateClientTxnId();

function generateClientTxnId() {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    // Prefix
    $txnId = 'RSP';
    // Remaining 7 characters to make total length = 10
    for ($i = 0; $i < 7; $i++) {
        $txnId .= $characters[random_int(0, strlen($characters) - 1)];
    }
    return $txnId;
 }
$txnid = generateClientTxnId();

    
    // Check if $amt is less than 10
    if ($amt < 100) {
        
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
              icon: 'warning',
              title: 'Minimum Amount Required',
              html: `Amount should be at greater than 100`,
              confirmButtonText: 'OK'
            }).then(() => location.href = 'payout_v1.php');
          });
        </script>";
        exit;
            
    } else {
    
        $user_id = $user_id;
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

    WHERE newusr.id = ?
    GROUP BY newusr.id, newusr.usr_id, newusr.uname, newusr.email, newusr.pass, newusr.status, newusr.pin
";


$stmt_pay_link = $conn->prepare($query_pay_link);
if ($stmt_pay_link) {
    $stmt_pay_link->bind_param("i", $user_id);
    $stmt_pay_link->execute();
    $result_pay_link = $stmt_pay_link->get_result();
    $row_pay_link = $result_pay_link->fetch_assoc();

    $total_balance = isset($row_pay_link['final_amount']) ? (float)$row_pay_link['final_amount'] : 0.0;
} else {
    echo "Error preparing statement: " . $conn->error;
}

    // $amount_chk = $amt+($amt * $charges_charge);
    
    $amount_chk = $amt + $charges_charge;
    
      
        // Prepare the query to check if the $mid exists in the newusr database
    $query3 = "SELECT payout_range FROM newusr WHERE mid = ?";
    $stmt3 = $conn->prepare($query3);
    $stmt3->bind_param("s", $mid);
    $stmt3->execute();
    $result3 = $stmt3->get_result();
    $row3 = $result3->fetch_assoc();
    $payout_min_bal = $row3['payout_range'];
    
     if ($total_balance < $payout_min_bal) {
         
          echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
              icon: 'warning',
              title: 'Maintain Minimum Balance',
              html: `You are not able to txn.<br>Please load your wallet.<br><b>Maintain ₹$payout_min_bal</b>`,
              confirmButtonText: 'OK'
            }).then(() => location.href = 'payout_v1.php');
          });
        </script>";
        exit;
     }

    // Check if the amount to be withdrawn is greater than the total balance
    if ($amount_chk > $total_balance) {
         $bal = number_format($total_balance, 2);
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
              icon: 'warning',
              title: 'Insufficient Balance',
              html: `You don't have sufficient balance.<br>Please load your wallet.<br><b>₹$bal</b>`,
              confirmButtonText: 'OK'
            }).then(() => location.href = 'payout_v1.php');
          });
        </script>";
        exit;
      
      

            
    } else {
        
                
        function processName($name) {
        // Remove all spaces from the string
        $nameWithoutSpaces = str_replace(" ", "", trim($name));
        
        // Take the first 5 characters and convert to lowercase
        return strtolower(substr($nameWithoutSpaces, 0, 8));
        }
        
        
        $finalResult1 = processName($uname);
        $finalResult2 = processName($beni_name);
            
            
           $mid = 'RPAYZ5799011704';
           $apikey = 'ceq9qd8jui4ct45i';

         // Define the API URL for transfer
        $api_url = 'https://api.rockypayz.shop//api/v-secure-core/transfer';

        // Define the payload for transfer
        $data = array(
            "mid" => $mid,
            "apikey" => $apikey,
            "amount" => $amt,
            "customer_name" => $finalResult2,
            "route" => 1, // The route selected by the user
            "ref_no" => $txnid, // Use client_txn_id as ref_no
            "account_number" => $acno,
            "ifsc" => $ifsc
            // "customer_mobile" => $mobile
        );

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
    
    // echo "<pre>"; print_r($data); echo "</pre>";


    // Execute cURL request
    $response = curl_exec($ch);
    curl_close($ch);
    


          $responseData = json_decode($response, true);

            
            // Display the decoded response
            // echo '<pre>';
            // print_r($responseData);
            // echo '</pre>';
            
            
            // Check the response code and message
 if ($responseData['statuscode'] === 'TXN')  {
    
     
    //   if ($amt > 1000) {
    //     $gst_charge = $charges_charge * 0.18;
    //     $total_rate = $charges_charge + $gst_charge;
    //     $amt += $amt * $total_rate;
    //     } else {
    //         $charges_charge = 10.62;
    //       $amt = $amt + $charges_charge;
    //     }
    
   
        
        // ✅ UPDATE AMOUNT TO ADD COMMISSION
        $amt = $amt + $charges_charge;
        
        // ✅ ROUND FINAL AMOUNT TO 2 DECIMALS
        $amt = round($amt, 2);
            
    // $amt += $amt * $charges_charge;
    
     date_default_timezone_set('Asia/Kolkata');
    $timestamp = date('Y-m-d H:i:s'); // Ensure the timestamp is in the correct format
    
    $utr = $responseData['data']['UTR'];
    $reason = 'payout';
    $status = $responseData['data']['status'];
    
    // Prepare the SQL statement to insert into the pay_out table
    $stmt = $conn->prepare("INSERT INTO tpipay (addedAt,usr_id,mid,txn_id,account_no,ifcs,utr,beni_name,sender_name,amt,commsion,reason,status) VALUES (?,?, ?, ?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssssssss", $timestamp, $user_id,$mid, $txnid,$acno,$ifsc,$utr,$beni_name,  $uname, $amt,$charges_charge,$reason,$status); // Corrected the parameter types
    $stmt->execute();
    $stmt->close();
    
    
        // Prepare the email details
        $to = $email;
        $subject = 'Debit Notification!';
        $message = '
        <html>
        <head>
            <title>Transaction Debit Notification</title>
        </head>
        <body>
            <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                <div style="text-align: center;">
                    <img src="https://risexpay.in/logo3.png" alt="risexpay" style="max-width: 150px; margin-bottom: 20px;">
                </div>
                <h2 style="color: #4CAF50; text-align: center;">Transaction Debit Notification</h2>
                <p>Dear ' . $name . ',</p>
                <p>This email is to inform you that a debit transaction has been made to your wallet.</p>
                <h3>Transaction details:</h3>
                <ul>
                    <li><strong>Date:</strong> ' . $timestamp . '</li>
                    <li><strong>Amount:</strong> ' . number_format($amt, 2) . '</li>
                    <li><strong>Txn Id:</strong> ' . $txnid . '</li>
                    <li><strong>Description:</strong> Your wallet has been Debited the sum of ' . number_format($amt, 2) . '</li>
                </ul>
                <p>If you have any questions or concerns regarding this transaction, please contact our customer support.</p>
                <center><p>Thank you for using our services.</p>
                <p>Best regards,</p>
                <p>Risexpay</p> </center>
            </div>
        </body>
        </html>
        ';
        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
        $headers .= 'From: info@rockpayz.shop' . "\r\n";
        $headers .= 'Cc: official@rockypayz.shop' . "\r\n";
        $headers .= 'X-Mailer: PHP/' . phpversion();
        // Send the email
        mail($to, $subject, $message, $headers);
        
   
        // Display the confirmation page
        
         include('header.php');
session_start();
echo "
<style>
  

    .content {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        background-color: #f9f9f9;
    }

    .right-symbol {
        float: left;
        width: 50px;
        margin-right: 20px;
    }

    .text {
        overflow: hidden; /* Clear floats */
        color: green;
    }

    .success {
        font-weight: bold;
        font-size: 1.5em;
    }

    .details {
        margin-top: 20px;
    }

    .print-button {
        margin-top: 20px;
    }

    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #f1f1f1;
    }

    .btn-info {
        background-color: #17a2b8;
        border: none;
        color: white;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
        border-radius: 10px;
    }

    .btn-info:hover {
        background-color: #138496;
    }
</style>

      <div class='main-panel'>
        <div class='content-wrapper'>

            <div class='container-fluid'>
                <div class='container'>
                    <div class='content'>
                        <img src='img/right_symbol.jpg' alt='Success' class='right-symbol'>
                        <div class='text'> 
                            <div class='success'>Funds have been transferred successfully from your account on $timestamp IST.</div>
                            <br>
                            <div>Please note this transaction number for future reference: $txnid</div>
                            <div>Transaction Status: $status</div>
                            <div class='details'>
                                <table>
                                    <tr>
                                        <th colspan='2'>Details of Transaction</th>
                                    </tr>
                                    <tr>
                                        <th>Remitter Name</th>
                                        <td>$name</td>
                                    </tr>
                                    <tr>
                                        <th>Account Number</th>
                                        <td>$acno</td>
                                    </tr>
                                    <tr>
                                        <th>Beneficiary Name</th>
                                        <td>$beni_name</td>
                                    </tr>
                                    <tr>
                                        <th>Amount (INR)</th>
                                        <td>$amt</td>
                                    </tr>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <td>$txnid</td>
                                    </tr>
                                    <tr>
                                        <th>UTR</th>
                                        <td>$utr</td>
                                    </tr>
                                     <tr>
                                        <th>Status</th>
                                        <td>Success</td>
                                    </tr>
                                </table>
                            </div>
                            <center>
                                <div class='print-button'>
                                    <a href='#' class='btn btn-info' onclick='window.print();return false;'>Print</a>
                                   
                                </div>
                            </center>
                            <div>
                                 <a href='payout_v1.php'>Return to payout page</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


";

include('footer.php');
    
} else {
    // Show error message
    // echo "<script>alert('" . addslashes($responseData['message']) . "'); window.location.href='payout_v1.php'; </script>";
    
            $utr = 'NA';
                 
          date_default_timezone_set('Asia/Kolkata');
            $timestamp = date('Y-m-d H:i:s');
        
            $reason = 'payout';
             // ✅ UPDATE AMOUNT TO ADD COMMISSION
                $amt = $amt + $charges_charge;
                
                // ✅ ROUND FINAL AMOUNT TO 2 DECIMALS
                $amt = round($amt, 2);
                
                $status =  'failed';
                
              // Prepare and execute DB insert addedAt,usr_id,mid,txn_id,account_no,ifcs,utr,beni_name,sender_name,amt,commsion,reason,status
            $insert_query = "INSERT INTO tpipay (addedAt, usr_id, mid, txn_id, account_no, ifcs, utr, beni_name, sender_name, amt, commsion, reason, status)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("sssssssssssss", $timestamp, $user_id, $mid, $txnid, $acno, $ifsc, $utr, $beni_name, $uname, $amt, $charges_charge, $reason, $status);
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


  echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'error',
          title: 'Bank Server Down',
          html: 'Bank server down, please try after some time!!',
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = 'payout_v1.php';
        });
      });
    </script>";

}

             



    }



}

}

?>