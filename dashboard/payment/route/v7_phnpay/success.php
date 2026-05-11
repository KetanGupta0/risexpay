<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="nofollow, noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Include SweetAlert2 and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include QRCode.js library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <title>Payment Conformation</title>
    <style>
        body {
            background: #667eea;
            background: -webkit-linear-gradient(to right, #AFEEF1, #667eea);
            background: linear-gradient(to right, #AFEEF1, #667eea);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        
        
        .qr-container {
            background: #f7faf7;
            padding: 0px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 330px;
            border-radius: 8px;
        }
        
        
        .header {
            background-color: #0A76E9;
            color: white;
            padding: 20px 10px; /* Increase padding: 20px top/bottom, 10px left/right */
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top-left-radius: 8px; /* Rounded corners on the top left */
            border-top-right-radius: 8px; /* Rounded corners on the top right */
            border-bottom-left-radius: 0; /* No rounded corners on the bottom left */
            border-bottom-right-radius: 0; /* No rounded corners on the bottom right */
        }
        .header img {
            height: 30px; /* Adjust the size of the logo */
            margin-right: 10px;
        }
        .cancel {
            font-size: 24px; /* Size of the cancel symbol */
            cursor: pointer;
        }
    .qr-box {
      background-color: #fafafa;
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px; /* Add some space between method box and QR box */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add shadow */
      margin-left: 15px;
      margin-right: 15px;
    }

    .qr-header {
      background-color: darkblue;
      color: white;
      padding: 10px 0; /* Adjust padding to make the header full width */
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      margin-bottom: 20px; /* Add some space between header and box */
    }

    </style>
</head>

<body>
    
<?php

include'connection.php';
// Uncomment to see all POST data for debugging
// print_r($_POST);

// Check for "PAYMENT_ERROR" status
if (isset($_POST['code']) && !empty($_POST['code']) && $_POST['code'] == "PAYMENT_ERROR" ) {
    // echo "Txn id: " . $_POST['transactionId'] . " : Status : " . $_POST['code'];
    
    $txn_id = $_POST['transactionId'];
    // $status = $_POST['code'];
    // Ensure input values are sanitized to prevent SQL injection
    $txn_id = mysqli_real_escape_string($conn, $txn_id);
    $status = 'Failed';
    
    // Prepare the SQL query to update the phonepe_payin table
    $sql = "UPDATE phonepe_payin SET status = '$status' WHERE orderId = '$txn_id'";
    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // echo "Record updated successfully.";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    
    ?>
    
    <div class="qr-wrapper">
        <div class="qr-container">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <img src="logo.png" alt="Logo"> 
                    <span>Bharat4u Global it Solution</span> <!-- Replace with your company name -->
                </div>
                <!--<div class="cancel">&times;</div>-->
            </div>
            
            <div class="qr-box">
                <div class="qr-header">Payment Failed</div>
                <img src="failed.gif" alt="Failed Payment Image" width="150" height="150">
                <br>
                <span style="color: red; font-family: Impact; font-size: 24px;" class="blink">Payment Failed</span>
            </div>
            
            <div style="padding:10px"></div>
        </div>
    </div>
    
    <?php
} else if(isset($_POST['code']) && !empty($_POST['code']) && $_POST['code'] == "PAYMENT_PENDING" ){
    
     $txn_id = $_POST['transactionId'];
    // $status = $_POST['code'];
    // Ensure input values are sanitized to prevent SQL injection
    $txn_id = mysqli_real_escape_string($conn, $txn_id);
    $status = 'Pending';
    
    // Prepare the SQL query to update the phonepe_payin table
    $sql = "UPDATE phonepe_payin SET status = '$status' WHERE orderId = '$txn_id'";
    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // echo "Record updated successfully.";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    
    ?>
    
    <div class="qr-wrapper">
        <div class="qr-container">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <img src="logo.png" alt="Logo"> 
                    <span>Bharat4u Global it Solution</span> <!-- Replace with your company name -->
                </div>
                <!--<div class="cancel">&times;</div>-->
            </div>
            
            <div class="qr-box">
                <div class="qr-header">Payment PENDING</div>
                <i class="fas fa-clock" style="color: orange; margin-left: 10px;"></i>
                <br>
                <span style="color: red; font-family: Impact; font-size: 24px;" class="blink">Payment PENDING</span>
            </div>
            
            <div style="padding:10px"></div>
        </div>
    </div>


     <?php
}else {
    // echo "Txn id: " . $_POST['transactionId'] . " : Status : " . $_POST['code'];
    
    $txn_id = $_POST['transactionId'];
    $txn_id = mysqli_real_escape_string($conn, $txn_id);
    $status = 'SUCCESS';
    $utr = $_POST['providerReferenceId'];
    
    // Prepare the SQL query to update the phonepe_payin table
    $sql = "UPDATE phonepe_payin SET status = '$status', utr = '$utr' WHERE orderId = '$txn_id'";
    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // echo "Record updated successfully.";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    
    ?>
    
    <div class="qr-wrapper">
        <div class="qr-container">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <img src="logo.png" alt="Logo"> 
                    <span>Bharat4u Global it Solution</span> <!-- Replace with your company name -->
                </div>
                <!--<div class="cancel">&times;</div>-->
            </div>
            
            <div class="qr-box">
                <div class="qr-header">Payment Confirmation</div>
                <img src="sussess.gif" alt="Successful Payment Image" width="150" height="150">
                <br>
                <span style="color: green; font-family: Impact; font-size: 24px;" class="blink">Payment Done</span>
            </div>
            
            <div style="padding:10px"></div>
        </div>
    </div>
    
    <?php
}
?>



</body>
</html>