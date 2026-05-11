<?php
// Include your database connection file (make sure to replace with your actual connection details)
include('connection.php');

// Check if required data is posted
if (isset($_POST['txn_id']) && isset($_POST['status'])) {
    // Sanitize and assign posted data to variables
    $txn_id = $_POST['txn_id'];
    $status = $_POST['status'];
    
     date_default_timezone_set('Asia/Kolkata');
     $timestamp = date('Y-m-d H:i:s');
     
    // Assuming you have a database connection ($conn)
    // Step 1: Get usr_id from manual_settle_acn_txn table using txn_id
    $query1 = "SELECT usr_id, amount as amt FROM manual_settle_acn_txn WHERE txn_id = ?";
    if ($stmt1 = $con->prepare($query1)) {
        $stmt1->bind_param("s", $txn_id); // 's' for string type
        $stmt1->execute();
        $stmt1->bind_result($usr_id, $amt);
        $stmt1->fetch();
        $stmt1->close();

        // Step 2: Get email and uname from newusr table using usr_id
        if (isset($usr_id)) {
            $query2 = "SELECT email, uname FROM newusr WHERE id = ?";
            if ($stmt2 = $con->prepare($query2)) {
                $stmt2->bind_param("i", $usr_id); // 'i' for integer type
                $stmt2->execute();
                $stmt2->bind_result($email, $uname);
                $stmt2->fetch();
                $stmt2->close();
            } else {
                // Handle error for second query
                echo json_encode(['success' => false, 'message' => 'Error fetching email and username.']);
                exit;
            }
        } else {
            // Handle case where usr_id is not found
            echo json_encode(['success' => false, 'message' => 'Error: usr_id not found.']);
            exit;
        }

        // Step 3: Validate status
        if ($status == 'SUCCESS' || $status == 'FAILED') {
            // Update the status in the database
            $query = "UPDATE manual_settle_acn_txn SET status = ? WHERE txn_id = ?";
            $stmt = $con->prepare($query);
            
            // Bind parameters to the query
            $stmt->bind_param("si", $status, $txn_id);

            // Execute the query and check if the update was successful
            if ($stmt->execute()) {
                // If the status is SUCCESS
                if ($status == 'SUCCESS') {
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
                                <img src="https://bharatupi.online/logomin.png" alt="bharatupi" style="max-width: 150px; margin-bottom: 20px;">
                            </div>
                            <h2 style="color: #4CAF50; text-align: center;">Transaction Debit Notification</h2>
                            <p>Dear ' . $uname . ',</p>
                            <p>This email is to inform you that a debit transaction has been made to your wallet.</p>
                            <h3>Transaction details:</h3>
                            <ul>
                                <li><strong>Date:</strong> ' . $timestamp . '</li>
                                <li><strong>Amount:</strong> ' . number_format($amt, 2) . '</li>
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
                    $headers .= 'From: alert@risexpay.com' . "\r\n";
                    $headers .= 'Cc: risexpay@gmail.com' . "\r\n";
                    $headers .= 'X-Mailer: PHP/' . phpversion();
                    // Send the email
                    mail($to, $subject, $message, $headers);
                } 
                // If the status is FAILED
                else {
                    // Prepare the email details
                    $to = $email;
                    $subject = 'Debit Transaction Declined';
                    $message = '
                    <html>
                    <head>
                        <title>Transaction Declined Notification</title>
                    </head>
                    <body>
                        <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                            <div style="text-align: center;">
                                <img src="https://bharatupi.online/logomin.png" alt="bharatupi" style="max-width: 150px; margin-bottom: 20px;">
                            </div>
                            <h2 style="color: #f44336; text-align: center;">Transaction Declined Notification</h2>
                            <p>Dear ' . $uname . ',</p>
                            <p>This email is to inform you that your debit transaction has been declined, and the amount has been reverted back to your account.</p>
                            <h3>Transaction details:</h3>
                            <ul>
                                <li><strong>Date:</strong> ' . $timestamp . '</li>
                                <li><strong>Amount:</strong> ' . number_format($amt, 2) . '</li>
                                <li><strong>Description:</strong> Your debit transaction was declined, and the amount of ' . number_format($amt, 2) . ' has been returned to your account.</li>
                            </ul>
                            <p>If you have any questions or concerns regarding this transaction, please contact our customer support.</p>
                            <center><p>Thank you for using our services.</p>
                            <p>Best regards,</p>
                            <p>BHARAT4U TECHNOLOGIES</p> </center>
                        </div>
                    </body>
                    </html>
                    ';
                    $headers = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                    $headers .= 'From: alert@bharat4utech.com' . "\r\n";
                    $headers .= 'Cc: bharat4uofficial@gmail.com' . "\r\n";
                    $headers .= 'X-Mailer: PHP/' . phpversion();
                    // Send the email
                    mail($to, $subject, $message, $headers);
                }
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update the status.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid status.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error fetching usr_id.']);
    }
}

?>
