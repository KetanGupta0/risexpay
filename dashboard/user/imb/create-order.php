<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
session_start();


include 'config.php';
include 'connection.php';

$name = $_SESSION['uname'];
$user_id = $_SESSION['id'];

// Get mobile
$query = mysqli_query($conn, "SELECT phone FROM newusr WHERE id='$user_id'");
$data = mysqli_fetch_assoc($query);
$mobile = $data['phone'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $amount = $_POST['amount'];

    $order_id = "ORD" . time() . rand(1000,9999);

    $postData = [
        "customer_mobile" => $mobile,
        "user_token" => IMB_TOKEN,
        "amount" => number_format($amount, 2, '.', ''),
        "order_id" => $order_id,
        "redirect_url" => REDIRECT_URL,
        "remark1" => "test@gmail.com",
        "remark2" => "Payment"
    ];

    $ch = curl_init(IMB_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    if (isset($result['status']) && $result['status'] == 1) {

        $payment_url = $result['result']['payment_url'];

        // Save in DB
        $stmt = $conn->prepare("INSERT INTO orders (user_id,order_id, mobile, amount, payload) VALUES (?, ?, ?, ?,?)");
        $stmt->bind_param("sssds",$user_id, $order_id, $mobile, $amount, $payment_url);
        $stmt->execute();
        $stmt->close();

        echo json_encode($result);
        exit;

    } else {
        echo json_encode([
            "status" => 0,
            "message" => $result['message'] ?? "Something went wrong90"
        ]);
        exit;
    }
}