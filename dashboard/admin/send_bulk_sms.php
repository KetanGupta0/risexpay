<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $smsTitle = htmlspecialchars(trim($_POST['smsTitle']));
    $smsDescription = htmlspecialchars(trim($_POST['smsDescription']));
    $emails = array_map('trim', explode(',', $_POST['emails']));
    $names = array_map('trim', explode(',', $_POST['names']));
    
    // Check if emails and names arrays are of the same length
    if (count($emails) !== count($names)) {
        echo 'The number of emails and names must match.';
        exit;
    }
    
    foreach ($emails as $index => $email) {
        $to = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            continue; // Skip invalid emails
        }
        
        $subject = $smsTitle;
        
        // HTML message
        $message = '
        <html>
        <body>
            <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                <div style="text-align: center;">
                    <img src="https://rockypayz.shop/logo.png" alt="rockypayz" style="max-width: 150px; margin-bottom: 20px;">
                </div>
                <h2 style="color: #4CAF50; text-align: center;">Update Notification</h2>
                <p>Dear ' . htmlspecialchars($names[$index]) . ',</p>
                <p>' . nl2br(htmlspecialchars($smsDescription)) . '</p>
                <p>If you have any questions or concerns regarding this transaction, please contact our customer support.</p>
                <center>
                    <p>Thank you for using our services.</p>
                    <p>Best regards,</p>
                    <p>RockyPayz Ventures</p>
                </center>
            </div>
        </body>
        </html>';
        
        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
        $headers .= 'From: info@rockypayz.shop' . "\r\n";
        $headers .= 'Cc: official@rockypayz.shop' . "\r\n";
        $headers .= 'X-Mailer: PHP/' . phpversion();
        
        // Send the email
        if (mail($to, $subject, $message, $headers)) {
            echo 'Email sent to ' . htmlspecialchars($to) . '<br>';
        } else {
            echo 'Failed to send email to ' . htmlspecialchars($to) . '<br>';
        }
    }
    
    echo 'Success.';
}
?>
