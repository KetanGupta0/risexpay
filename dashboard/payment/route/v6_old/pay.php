<?php
include 'connection.php';

// Step 1: Get the orderId from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;
$amt = isset($_GET['amount']) ? $_GET['amount'] : null;
$mid = isset($_GET['mid']) ? $_GET['mid'] : null;

// Step 2: Fetch the addedAt time and status for the given orderId
$sql = "SELECT addedat, status FROM payin_v6 WHERE orderId = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $orderId);
$stmt->execute();
$stmt->bind_result($addedat, $status);
$stmt->fetch();
$stmt->close();

if (!$addedat) {
    die("Order ID not found"); // Exit if orderId is not found
}

// Step 3: Calculate the time difference
date_default_timezone_set("Asia/Kolkata");
$currentTime = new DateTime();
$addedAtTime = new DateTime($addedat);

$diff = $addedAtTime->diff($currentTime);

// Convert the difference to total minutes
$timeDifferenceMinutes = $diff->days * 24 * 60 + $diff->h * 60 + $diff->i;

// Step 4: Redirect based on conditions
if ($timeDifferenceMinutes > 15) {
    if ($status === 'SUCCESS') {
        header("Location: success.php");
        exit;
    } else {
        header("Location: expired.php");
        exit;
    }
}


?>

<!DOCTYPE html>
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
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
    <title>UPI Payments</title>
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
        
        .qr-wrapper {
            padding: 10px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
        }
        
        .qr-container {
            background: #f2f5fc;
            padding: 0px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 330px;
            border-radius: 8px;
        }
        
        .qr-title {
            background: #343a40;
            color: #fff;
            padding: 10px;
            font-size: 18px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        
        .qr-code {
            padding: 10px;
            margin: 20px auto;
            display: inline-block;
            border: 4px solid; /* Required for gradient borders */
            border-image-slice: 1;
            border-width: 4px;
            border-image-source: linear-gradient(45deg, #f3ec78, #af4261); /* Gradient border */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .amount {
            font-size: 16px;
            margin: 20px 0;
            color: #343a40;
        }
        
        .validity {
            font-size: 12px;
            color: #000000; /* Changing color to black */
        }
        .pay-button, .download-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .pay-button {
            display: none;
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
                .paytm-button {
            display: block; /* Change from inline-block to block */
            width: 85%; /* Set width to 100% */
            background-color: #E5E5E5 ;
            color: black;
            padding: 10px 20px;
            margin: 10px 0;
            border: 2px solid #1e88e5; /* Dark blue border */
            border-radius: 5px;
            text-decoration: none; /* Remove underline */
            font-size: 16px;
            transition: background-color 0.3s, color 0.3s;
        }

        .paytm-button:hover {
            background-color: #1e88e5; /* Dark blue on hover */
            color: white;
        }

        @media screen and (max-width: 768px) {
            .pay-button {
                display: inline-block;
            }
        }  
       .order-container {
  background-color: darkblue; /* Sets the background color of the container to dark blue */
  color: white;               /* Sets the text color inside the container to white */
  border-radius: 10px;        /* Gives the container rounded corners with a radius of 10px */
  padding: 20px;              /* Adds 20px padding inside the container for spacing */
  width: 86%;                 /* Sets the container's width to 86% of its parent element */
  height: 70px;              /* Sets the container's height to 300 pixels */
 
}

    .order-amount {
      font-size: 20px;
      text-align: left;
      font-weight: bold; /* Making text bold */
    }

    .amount {
  font-size: 30px;
  text-align: center;
  font-weight: bold; /* Making text bold */
  color: white; /* Changing text color to white */
}
/* Hide method-box by default */
.method-box {
    display: none;
}

/* Show method-box on screens smaller than 768px */
@media screen and (max-width: 768px) {
    .method-box {
        display: block;
    }
}


.method-box {
      background-color: white;
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px; /* Add some space between payment and method box */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Add shadow */
      margin-left: 15px;
      margin-right: 15px;
    }

    .method-header {
      background-color: darkblue;
      color: white;
      padding: 10px 0; /* Adjust padding to make the header full width */
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      margin-bottom: 20px; /* Add some space between header and boxes */
    }
    .qr-box {
      background-color: white;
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

    .qr-image {
      display: block; /* Ensure the image is a block element */
      margin: 0 auto; /* Center the image */
      max-width: 50%; /* Ensure the image does not exceed the container width */
      height: 50%; /* Maintain aspect ratio */
    }
    /* Hide OR text by default */
.or-text {
    display: none;
}

/* Show OR text on screens smaller than 768px */
@media screen and (max-width: 768px) {
    .or-text {
        display: block;
    }
}

    </style>
    </style>
</head>
<?php

header("Content-Security-Policy: 
    default-src 'self'; 
    script-src 'self' https://cdn.jsdelivr.net https://code.jquery.com; 
    style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; 
    img-src 'self' https://api.qrserver.com; 
    font-src 'self' https://fonts.gstatic.com; 
    connect-src 'self'; 
    frame-src 'none'; 
    object-src 'none'; 
    base-uri 'self'; 
    form-action 'self'; 
    upgrade-insecure-requests; 
    block-all-mixed-content;
    frame-ancestors 'none';
");
date_default_timezone_set("Asia/Kolkata");

// Define the base directory constant
define('ROOT_DIR', realpath(dirname(__FILE__)) . '/../');

// Get the protocol (HTTP or HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Get the server name (e.g., www.example.com)
$server_name = $_SERVER['SERVER_NAME'];

// Get the directory path (e.g., /path/to/your/directory)
$directory = dirname($_SERVER['PHP_SELF']);

// Combine to get the base URL
$base_url = $protocol . $server_name . $directory;

// Define the redirect URL using the base URL
$redirect_url = $base_url . '/success.php';

$amount = $amt; //Enter Amount 

$upi_id = "b-pandit@freecharge"; //Enter UPI ID

$unitId = "Bharat4u Technologies"; //Enter Your Name

$webdynoxnref = $orderId;
//  $webdynoxnref = "254438403";


$asdasd23 = time() . rand(11111, 99999);

// Generate Paytm link
$paytm = "paytmmp://cash_wallet?pa=$upi_id&am=$amount&pn=$unitId&tn=$webdynoxnref&tr=$asdasd23&amp;mc=5641&amp;cu=INR&amp;url=&amp;mode=02&amp;purpose=00&amp;orgid=159002&amp;sign=MEUCIHldtBS8sv53BbdI9jtTN4vRokbPT91Fm6wlPQCN/sVkAiEAs4p9TPwTvLvPsceQLjSOBL1lAKhrsHdHMnfiDFyu1Aw=&amp;featuretype=money_transfer";

$orders = "upi://pay?pa=$upi_id&am=$amount&pn=$unitId&tn=$webdynoxnref&tr=$asdasd23";



?>

<body>
    <div class="qr-wrapper">
        
        <div class="row  mt-2 mb-2">
            <div class="col-md-8">
                <strong>Order ID:</strong> <?php echo htmlspecialchars($orderId); ?>
            </div>
            <div class="col-md-4">
                <strong>Amt.:</strong> ₹<?php echo htmlspecialchars($amt); ?>
            </div>
        </div>
    
        <?php if ($orderId): ?>
        <div class="qr-container">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <img src="https://bharat4utech.com/logowhite.gif" alt="Logo"> <!-- Replace 'logo.png' with the path to your logo file -->
                    <span><?php echo $unitId ?></span>
                </div>
            </div>
            <div class="payment-container">
                
                    <div class="method-box">
                        <div class="method-header">Method: Direct Pay App</div>
                        <a href="<?php echo $paytm; ?>" class="paytm-button">
                            <img src="https://logos-world.net/wp-content/uploads/2020/11/Paytm-Symbol.png" alt="Paytm Logo" class="paytm-logo" style="width: 40px; height: 25px; margin-right: 10px;">PayTm</a>
                    </div><br>
                    
                <div class="or-text">
                    <b>OR</b>
                </div>
                <div class="qr-box">
                    <div class="qr-header">Method: Scan UPI QR</div>
                    <div id="qr-code" class="qr-code"></div>
                    
                    <!-- <div class="">-->
                    <!--<b>OR</b>-->
                    <!--</div>-->
                    
                    <!--<p class="download-button">78587485@ybl</p>-->
                    
                    
                <div class="validity">Valid until: <span id="timeout"></div>
            </div>
            <div style="padding:10px"></div>
        </div>
        <?php endif; ?>
    </div>  
    
    <div id="orderData" 
     data-amount="<?php echo $amount; ?>"
     data-upi_id="<?php echo $upi_id; ?>"
     data-unitid="<?php echo $unitId; ?>" 
     data-webdynoxnref="<?php echo $webdynoxnref; ?>" 
     data-asdasd23="<?php echo $asdasd23; ?>"
     data-directory="<?php echo $directory; ?>"
     data-protocol="<?php echo $protocol; ?>"
     data-server_name="<?php echo $server_name; ?>"
     data-redirect_url="<?php echo $redirect_url; ?>">
        
    </div>

<script src="script.js"></script>

   
</body>
</html>
