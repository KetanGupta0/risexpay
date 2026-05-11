<?php
include 'connection.php';

// Get the values from the AJAX request
$id = $_POST['id'];
$status = $_POST['status'];

// Start a transaction to ensure atomicity
mysqli_begin_transaction($con);

try {
    if ($status == 'Active') {
        // Deactivate all other accounts before activating the selected one
        $deactivateAll = "UPDATE admin_account SET status='Deactive' WHERE status='Active'";
        mysqli_query($con, $deactivateAll);
    }

    // Update the selected account with the new status
    $updateQuery = "UPDATE admin_account SET status='$status' WHERE id=$id";
    mysqli_query($con, $updateQuery);

    // Commit the transaction if everything goes well
    mysqli_commit($con);
    echo "Status updated successfully";
} catch (Exception $e) {
    // Rollback the transaction if something goes wrong
    mysqli_rollback($con);
    echo "Error updating status: " . mysqli_error($con);
}
?>
