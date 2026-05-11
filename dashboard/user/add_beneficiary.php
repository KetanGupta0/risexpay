<?php
include('connection.php');

if (isset($_POST['add'])) {
    $redirectUrl = isset($_POST['redirect']) ? $_POST['redirect'] : 'default_page.php'; // Fallback URL
    $user_id = $_POST['user_id'];
    $beneficiary_name = $_POST['beneficiary_name'];
    $account_number = $_POST['account_number'];
    $ifsc_code = $_POST['ifsc_code'];

    if ($conn) {
        $check_sql = "SELECT COUNT(*) FROM beneficiary WHERE usr_id = ? AND account_number = ?";
        $check_stmt = $conn->prepare($check_sql);

        if ($check_stmt) {
            $check_stmt->bind_param("is", $user_id, $account_number);
            $check_stmt->execute();
            $check_stmt->bind_result($count);
            $check_stmt->fetch();
            $check_stmt->close();

            if ($count > 0) {
                echo "<script>alert('This account number is already added for this user.');</script>";
                echo "<script>window.location='{$redirectUrl}';</script>";
            } else {
                $sql = "INSERT INTO beneficiary (usr_id, beneficiary_name, account_number, ifsc) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("isss", $user_id, $beneficiary_name, $account_number, $ifsc_code);

                    if ($stmt->execute()) {
                        echo "<script>alert('Beneficiary Added Successfully.');</script>";
                        echo "<script>window.location='{$redirectUrl}';</script>";
                    } else {
                        echo "<script>alert('Error: " . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8') . "');</script>";
                        echo "<script>window.location='{$redirectUrl}';</script>";
                    }

                    $stmt->close();
                } else {
                    echo "<script>alert('Error preparing statement: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') . "');</script>";
                    echo "<script>window.location='{$redirectUrl}';</script>";
                }
            }
        } else {
            echo "<script>alert('Error preparing check statement: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') . "');</script>";
            echo "<script>window.location='{$redirectUrl}';</script>";
        }
    } else {
        echo "<script>alert('Database connection error: " . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8') . "');</script>";
        echo "<script>window.location='{$redirectUrl}';</script>";
    }
}
?>
