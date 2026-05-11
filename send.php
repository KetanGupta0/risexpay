<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fname     = $_POST['fname'];
    $lname     = $_POST['lname'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $password = $_POST['password'];

    $to = "risexpay@gmail.com";

    $subject = "New Registration - RiseXPay";

    $message = "
    First Name: $fname
    Last Name: $lname
    Email: $email
    Mobile: $mobile
    Password: $password
    ";

    $headers = "From: $email";

    if(mail($to, $subject, $message, $headers)){
        echo "<script>alert('Form Submitted Successfully'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Email Failed');</script>";
    }
}

?>