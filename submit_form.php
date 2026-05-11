<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email   = $_POST['email'];
    $name   = $_POST['name'];
    $phone   = $_POST['phone'];
    $service = $_POST['service'];
    $msg     = $_POST['msg'];

    $sql = "INSERT INTO website_leads (name, email, phone, service, msg) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss",$name, $email, $phone, $service, $msg);
        if ($stmt->execute()) {
            echo "success";
        } else {
            http_response_code(500);
            echo "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        http_response_code(500);
        echo "SQL error: " . $conn->error;
    }

    $conn->close();
} else {
    http_response_code(400);
    echo "Invalid request method.";
}
