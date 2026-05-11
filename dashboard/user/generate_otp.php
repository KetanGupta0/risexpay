<?php
include 'connection.php';

include 'email_validate/vendor/autoload.php';

use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\DNSCheckValidation;

// Function to send email (simplified)
function sendOtpEmail($email, $otp) {
    $subject = "BhartUPI Registration OTP Code";
    
    $message = "
    <html>
    <head>
        <title>BhartUPI Registration OTP</title>
    </head>
    <body>
        <p>Dear User,</p>
        <p>Thank you for registering with BhartUPI.</p>
        <p>Your One-Time Password (OTP) for registration is: <strong>$otp</strong></p>
        <p>Please enter this OTP in the verification field to complete your registration.</p>
        <p>If you did not initiate this request, please disregard this email.</p>
        <p>Best regards,</p>
        <p>The BhartUPI Team</p>
        <p><small>This is an automated message. Please do not reply.</small></p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: no-reply@bhartupi.com" . "\r\n";

    // In production, use a real email sending service like PHPMailer
    return mail($email, $subject, $message, $headers);
}


// Generate random 6-digit OTP
function generateOTP() {
    return rand(100000, 999999);
}

$response = array("success" => false, "message" => "");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    
    $validator = new EmailValidator();
    $result = $validator->isValid($email, new DNSCheckValidation()); //true
    
    if($result === false) {
         $response["message"] = 'invalid email address';
    }else{
      
   
    // $response["message"] = $result;
    
    // Check if the email already exists in the database
    $stmt = $conn->prepare("SELECT COUNT(*) FROM otp WHERE email = ? AND status= 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        $response["message"] = "This email is already registered.";
    } else {
        $otp = generateOTP();
        date_default_timezone_set('Asia/Kolkata');
        
        // Get the current date and time
        $current_time = date('Y-m-d H:i:s');
        
        // Insert OTP into the database
        $stmt = $conn->prepare("INSERT INTO otp (created_at, email, otp) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $current_time, $email, $otp);

        if ($stmt->execute()) {
            // Send OTP to user's email
            if (sendOtpEmail($email, $otp)) {
                $_SESSION['email'] = $email;
                $response["success"] = true;
            } else {
                $response["message"] = "Failed to send OTP.";
            }
        } else {
            $response["message"] = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
    
}

$conn->close();

// Return the response as JSON
echo json_encode($response);
?>