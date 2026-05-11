<?php
include 'connection.php';

// Get the values from the AJAX request
$usrId = $_POST['usr_id']; // User ID
$id = $_POST['id'];        // Row ID
$status = $_POST['status'];

// Validate inputs
if (empty($usrId) || empty($id) || empty($status)) {
    echo "Invalid input.";
    exit;
}

// Start a transaction to ensure atomicity
mysqli_begin_transaction($conn);

try {
    if ($status === 'Active') {
        // Deactivate all other accounts for the same user in `manual_settl_accn_usr`
        $deactivateAllManual = "UPDATE manual_settl_accn_usr SET status='Deactive' WHERE status='Active' AND usr_id=?";
        $stmtDeactivateManual = mysqli_prepare($conn, $deactivateAllManual);
        mysqli_stmt_bind_param($stmtDeactivateManual, 'i', $usrId);

        if (!mysqli_stmt_execute($stmtDeactivateManual)) {
            throw new Exception("Error deactivating accounts in manual_settl_accn_usr: " . mysqli_error($conn));
        }

        // Deactivate all other accounts for the same user in `kyc_details`
        $deactivateAllKyc = "UPDATE kyc_details SET accn_status='Deactive' WHERE accn_status='Active' AND usr_id=?";
        $stmtDeactivateKyc = mysqli_prepare($conn, $deactivateAllKyc);
        mysqli_stmt_bind_param($stmtDeactivateKyc, 'i', $usrId);

        if (!mysqli_stmt_execute($stmtDeactivateKyc)) {
            throw new Exception("Error deactivating accounts in kyc_details: " . mysqli_error($conn));
        }
    }

    // Update the selected account in `manual_settl_accn_usr`
    $updateManual = "UPDATE manual_settl_accn_usr SET status=? WHERE id=? AND usr_id=?";
    $stmtUpdateManual = mysqli_prepare($conn, $updateManual);
    mysqli_stmt_bind_param($stmtUpdateManual, 'sii', $status, $id, $usrId);

    if (!mysqli_stmt_execute($stmtUpdateManual)) {
        throw new Exception("Error updating account status in manual_settl_accn_usr: " . mysqli_error($conn));
    }

    // Update the corresponding account in `kyc_details`
    $updateKyc = "UPDATE kyc_details SET accn_status=? WHERE id=? AND usr_id=?";
    $stmtUpdateKyc = mysqli_prepare($conn, $updateKyc);
    mysqli_stmt_bind_param($stmtUpdateKyc, 'sii', $status, $id, $usrId);

    if (!mysqli_stmt_execute($stmtUpdateKyc)) {
        throw new Exception("Error updating account status in kyc_details: " . mysqli_error($conn));
    }

    // Commit the transaction
    mysqli_commit($conn);
    echo "Status updated successfully";
} catch (Exception $e) {
    // Rollback the transaction in case of error
    mysqli_rollback($conn);
    echo $e->getMessage();
}

// Close the database connection
mysqli_close($conn);
?>
