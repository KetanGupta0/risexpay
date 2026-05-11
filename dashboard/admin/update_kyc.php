<?php
include 'connection.php'; // Ensure your database connection is included

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    if ($status === 'Accept') {
        $update_sql = "UPDATE newusr SET kyc = 2 WHERE id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param("i", $id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    
    elseif ($status === 'Reject') {
        $update_sql = "UPDATE newusr SET kyc = 0 WHERE id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param("i", $id);
        $update_stmt->execute();
        $update_stmt->close();
        
    }
    // Prepare and execute the query to fetch name and email
    $stmt = $con->prepare('SELECT name, email FROM kyc_details WHERE usr_id = ? AND status="Pending" ');
    $stmt->bind_param('i', $id); // 'i' specifies the type as integer
    $stmt->execute();

    // Bind result variables
    $stmt->bind_result($name, $email);
    $stmt->fetch(); // Fetch the result
    $stmt->close(); // Close the statement

    // Update the status in the database using prepared statements
    $updateStmt = $con->prepare('UPDATE kyc_details SET status = ? WHERE usr_id = ? AND status != "Reject" ');
    $updateStmt->bind_param('si', $status, $id); // 'si' specifies the types as string and integer
    if ($updateStmt->execute()) {
        echo "Status updated successfully!";

       // Determine the email message based on the status
    if ($status === 'Accept') { 
        $text = 'We are writing to inform you that your KYC Now Verified. KYC Status  Approved. Now login and Access your Dashboard.';
    } elseif ($status === 'Reject') {
        $text = 'We are writing to inform you that your KYC  has been Rejected. KYC Status  ' . $status . '. Please Login And Submit your KYC Info. Again';
    } 

    $to = $email;
    $subject = 'KYC Update Notification';
    $message = '
    <html>
        <head>
            <title>KYC Update Notification</title>
        </head>
        <body>
            <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                <div style="text-align: center;">
                    <img src="https://risexpay.in/logo3.png" alt="risexpay" style="max-width: 150px; margin-bottom: 20px;">
                </div>
                <h2 style="color: #4CAF50; text-align: center;">KYC Update Notification</h2>
                <p>Dear ' . $name . ',</p>
                <p>' . htmlspecialchars($text) . '</p>
                <p>If you have any questions or concerns regarding this transaction, please contact our customer support.</p>
                <center><p>Thank you for using our services.</p>
                <p>Best regards,</p>
                <p>RiseXpay</p></center>
            </div>
        </body>
        </html>
    ';
    
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
    $headers .= 'From: info@rockypayz.shop' . "\r\n";
    $headers .= 'Cc: official@risexpay.shop' . "\r\n";
    $headers .= 'X-Mailer: PHP/' . phpversion();
    
    // Send the email
    mail($to, $subject, $message, $headers);
        
    } else {
        echo "Error updating status: " . $con->error;
    }
    $updateStmt->close(); // Close the update statement
}
?>
