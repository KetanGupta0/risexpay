<?php
include 'connection.php'; // Include your database connection

date_default_timezone_set('Asia/Kolkata');

$usr_id = $_POST['usr_id'];


$sabpaisa_query = "SELECT txn_date, client_txnid, amt FROM sabpaisa WHERE usr_id = ? AND claim = 0 AND status = 'SUCCESS'";
$bharatpayments_query = "SELECT amount, orderId, DATE_FORMAT(date_at, '%Y-%m-%d %H:%i:%s') AS date_at,utr FROM bharatpayments WHERE usr_id = ? AND settlement = 0 AND status = 'SUCCESS'";

        
    
// Execute queries and fetch data

$sabpaisa = fetchData($con, $sabpaisa_query, $usr_id);

$bharatpayments = fetchData($con, $bharatpayments_query, $usr_id);


function fetchData($con, $query, $usr_id) {
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $usr_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

?>

<!-- Styles for Modal Content -->
<style>
.modal-body {
    padding: 20px;
    overflow-y: auto;
}

.breakup-section {
    margin-bottom: 20px;
}

.breakup-section h5 {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    font-size: 18px;
    color: #343a40;
}

.breakup-section ul {
    list-style-type: none;
    padding: 0;
}

.breakup-section ul li {
    padding: 10px;
    border-bottom: 1px solid #dee2e6;
}

.breakup-section ul li:last-child {
    border-bottom: none;
}

.breakup-section ul li span {
    font-weight: bold;
}
</style>

<!-- Breakup Content with Enhanced Design -->
<div>
   
    
    <div class="breakup-section">
        <h5>Payin V1</h5>
        <ul>
            <?php foreach($bharatpayments as $detail) { ?>
                <li>
                    <span>Date:</span> <?= $detail['date_at']; ?>
                    <span>Order ID:</span> <?= $detail['orderId']; ?>,
                    <span>Amount:</span> <?= $detail['amount']; ?>
                     <span>UTR:</span> <?= $detail['utr']; ?>
                </li>
            <?php } ?>
        </ul>
    </div>
    
 



    <!--<div class="breakup-section">-->
    <!--    <h5>Sabpaisa</h5>-->
    <!--    <ul>-->
    <!--        <?php foreach($sabpaisa as $detail) { ?>-->
    <!--            <li>-->
    <!--                <span>Txn Date:</span> <?= $detail['txn_date']; ?>,-->
    <!--                <span>Client Txn ID:</span> <?= $detail['client_txnid']; ?>,-->
    <!--                <span>Amount:</span> <?= $detail['amt']; ?>-->
    <!--            </li>-->
    <!--        <?php } ?>-->
    <!--    </ul>-->
    <!--</div>-->

  
</div>
