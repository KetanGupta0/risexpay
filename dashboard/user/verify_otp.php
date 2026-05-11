<?php

include 'connection.php';

$email = $_POST['email'];
$enteredOtp = $_POST['otp'];

// Check OTP in the database
$stmt = $conn->prepare("SELECT * FROM otp WHERE email = ? AND otp = ? AND status = 0");
$stmt->bind_param("ss", $email, $enteredOtp);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update OTP status to verified
    $updateStmt = $conn->prepare("UPDATE otp SET status = 1 WHERE email = ? AND otp = ?");
    $updateStmt->bind_param("ss", $email, $enteredOtp);
    $updateStmt->execute();
    $updateStmt->close();

    echo "success"; // Send success response
} else {
    echo "failure"; // Send failure response
}

$conn->close();
?>