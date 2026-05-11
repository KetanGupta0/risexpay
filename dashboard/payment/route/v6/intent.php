<?php

// Securely include files using the ROOT_DIR constant
include 'pages/dbFunctions.php';
include 'pages/dbInfo.php';
include 'pages/config.php';

$slq_p = "SELECT * FROM orders where order_id='$order_id'";
$res_p = getXbyY($slq_p);    
$cxrbytectxnref=$res_p[0]['paytm_txn_ref'];


// Step 1: Get the orderId and amount from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;
$amount = isset($_GET['amount']) ? $_GET['amount'] : null;

$upi_id = "babuson.pandit@freecharge";
$unitId = "AVIJIT MISTRI";
$webdynoxnref = $orderId;
$asdasd23 = time() . rand(11111, 99999);

// $paytmintent = "paytmmp://cash_wallet?pa=$upi_id&pn=$unitId&am=$amount&cu=INR&tn=$webdynoxnref&tr=$asdasd23&mc=4722&featuretype=money_transfer";

$paytmintent = "paytmmp://cash_wallet?pa=$upi_id&pn=$unitId&am=$amount&cu=INR&tn=$cxrbytectxnref&tr=$cxrbytectxnref&mc=4722&&sign=AAuN7izDWN5cb8A5scnUiNME+LkZqI2DWgkXlN1McoP6WZABa/KkFTiLvuPRP6/nWK8BPg/rPhb+u4QMrUEX10UsANTDbJaALcSM9b8Wk218X+55T/zOzb7xoiB+BcX8yYuYayELImXJHIgL/c7nkAnHrwUCmbM97nRbCVVRvU0ku3Tr&featuretype=money_transfer";


?>

<style>
          .apps_container {
        border: 1px solid #ddd;
        display: inline-block;
        margin-right: 15px;
        padding: 15px;
        }
        
        .apps_container img {
        height: 20px;
        }
        
        .apps_container a {
        display: block;
        }
        
         /*@media (min-width: 768px) {*/
         /*   .mobile-only {*/
         /*       display: none;*/
         /*   }*/
        }

    </style>
<?php if ($orderId): ?>
 
   
     <div class="apps_container mobile-only">
<a class="paybyupiappsbtn" href="<?=$paytmintent?>"><img src="https://pay.imb.org.in/checkout/images/paytm.png" alt="Paytm" /></a>
</div>
   
<?php else: ?>
    <div class="alert alert-danger text-center">
        <p>Error fetching Order.</p>
    </div>
<?php endif; ?>
