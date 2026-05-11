<?php
include 'connection.php';

date_default_timezone_set('Asia/Kolkata');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the data from the POST request
    $txn_date = $_POST["txn_date"];
    $total_amount = $_POST["total_amount"];
    $user_id = $_POST["user_id"];
    date_default_timezone_set('Asia/Kolkata'); // Set the timezone to Asia/Kolkata
    $claim_date = date('Y-m-d H:i:s'); // Get the current date and time
    
    $query = mysqli_query($con, "SELECT mid FROM newusr WHERE id='$user_id'");
    $mid = null;
    if ($row = mysqli_fetch_assoc($query)) {
        $mid = $row['mid'];
    }

    // Start a transaction
    $con->begin_transaction();

    try {
        // Update the sabpaisa table to set claim = 1
        $update_query = "UPDATE sabpaisa SET claim = 1 WHERE usr_id = ? or mid=? AND DATE(txn_date) = ? AND claim = 0 AND status='SUCCESS'";
        if ($stmt = $con->prepare($update_query)) {
            $stmt->bind_param("iss", $user_id,$mid, $txn_date);
            $stmt->execute();
            $stmt->close();
        }

        // Insert into the claim table
        $insert_query = "INSERT INTO claim_sabpaisa (usr_id, claim_date, total_amount, txn_id) VALUES (?, ?, ?, ?)";
        if ($stmt = $con->prepare($insert_query)) {
            $txn_id = mt_rand(1000, 9999); // Generate a unique transaction ID
            $stmt->bind_param("isis", $user_id, $claim_date, $total_amount, $txn_id);
            $stmt->execute();
            $stmt->close();
        }

        // Commit the transaction
        $con->commit();
      echo '<script type="text/javascript">
    alert("Claim updated successfully.");
    window.location.href = "unclaimed.php";
</script>';

    } catch (Exception $e) {
        // Rollback the transaction on error
        $con->rollback();
        echo "Error: " . $e->getMessage();
    }

    // Close the connection
    $con->close();
}
?>
