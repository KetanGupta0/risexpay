<?php
// Include database connection
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usr_id = $_POST['usr_id'];

    
    
     // Update settlement in bharatpayments
    $query_bharatpayments = "UPDATE bharatpayments SET settlement = 1 WHERE usr_id = ? AND settlement = 0 AND status = 'SUCCESS'";
    $stmt_bharatpayments = $con->prepare($query_bharatpayments);
    $stmt_bharatpayments->bind_param('i', $usr_id);
    $stmt_bharatpayments->execute();
    
    
    
    // Update claim in sabpaisa
    $query4 = "UPDATE sabpaisa SET claim = 1 WHERE usr_id = ? AND claim = 0 AND status = 'SUCCESS'";
    $stmt4 = $con->prepare($query4);
    $stmt4->bind_param('i', $usr_id);
    $stmt4->execute();

    

    echo "<script type='text/javascript'>
    alert('Successfully Claimed');
    window.location.href = 'unclaimed_payin.php'; // Replace with the actual page
        </script>";
}
?>



