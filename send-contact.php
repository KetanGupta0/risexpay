<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname   = $_POST['fname'];
    $lname   = $_POST['lname'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $to = "risexpay@gmail.com";

    $subject = "New Contact Message - RiseXPay";

    $body = "
    First Name: $fname
    Last Name: $lname
    Phone: $phone
    Email: $email

    Message:
    $message
    ";

    $headers = "From: $email";

    if(mail($to, $subject, $body, $headers)){
         echo "<script>alert('Form Submitted Successfully'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Email Failed');</script>";
    }
}

?>