<?php
// Include your database connection file
require 'connection.php'; // Make sure this file contains your mysqli connection code

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usr_id = $_POST['usr_id'];
    $id = $_POST['id'];
    $action = $_POST['action'];

    // Validate the input to prevent SQL injection
    if (!empty($usr_id) && !empty($id) && in_array($action, ['accept', 'reject'])) {
        // Determine the new status
        $new_status = $action === 'accept' ? 'SUCCESS' : 'Failed';

        // Escape inputs to prevent SQL injection
        $usr_id = mysqli_real_escape_string($con, $usr_id);
        $id = mysqli_real_escape_string($con, $id);

        // Update the transaction status in the database using mysqli
        $query = "UPDATE admin_account_txn SET status = '$new_status' WHERE usr_id = '$usr_id' AND id = '$id'";
        $result = mysqli_query($con, $query);

        // Return response for the AJAX request
        if (mysqli_affected_rows($con) > 0) {
            echo "Transaction updated successfully!";
        } else {
            echo "Failed to update transaction.";
        }
    } else {
        echo "Invalid request.";
    }
}
