<?php
session_start();
 
if (isset($_POST['option'])) {
    $option = $_POST['option'];
    $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : null;
    $to_date = isset($_POST['to_date']) ? $_POST['to_date'] : null;
    
    switch ($option) {
        case 'collection':
            include 'bharatpayments_txn.php';
            break;
       
    
        case 'payout':
            include 'payout_txn_status.php';
            break;  
            
            
        default:
            echo '<p>Invalid option selected.</p>';
            break;
    }
} else {
    echo '<p>No option selected.</p>';
}
?>
