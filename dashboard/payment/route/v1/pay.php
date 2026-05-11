<?php
// Step 1: Get the orderId from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;
$amt = isset($_GET['amount']) ? $_GET['amount'] : "0.00";
$mid = isset($_GET['mid']) ? $_GET['mid'] : null;

// $orderId = 5181724562;

if ($orderId) {
    // Step 2: Fetch the paylink from the database based on orderId
    $paylink = fetchPaylinkFromDatabase($orderId);
} else {
    echo "Order ID not provided!";
    exit;
}

// Function to fetch the paylink from the gwspay table in the database
function fetchPaylinkFromDatabase($orderId) {
    include'connection.php';

    // Prepare the SQL statement
    $stmt = $conn->prepare("SELECT paylink FROM bharatpayments WHERE orderId = ?");
    $stmt->bind_param("s", $orderId);

    // Execute the query
    $stmt->execute();

    // Bind the result to a variable
    $stmt->bind_result($paylink);

    // Fetch the result
    if ($stmt->fetch()) {
        return $paylink;
    } else {
        return null;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f9f9f9;
        }
        .payment-container {
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%; /* Default to 100% for all screens */
        }
        .timer {
            font-size: 18px;
            color: #ff0000;
        }
        iframe {
            width: 100%;
            height: 500px;
            border: none;
        }
        .merchant-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .merchant-name {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            flex-grow: 1;
        }
        .logo-container img, .footer-icons img {
            max-width: 80%;
            height: auto;
        }
        
        
        @media (max-width: 768px) {
            .merchant-header {
                text-align: center;
            }
            .order-info {
                margin-top: 15px;
                text-align: center;
            }
             .payment-container {
        width: 100%; /* 50% width for medium and larger screens */
    }
        }
        /* Loading overlay styles */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .loading-overlay.active {
            display: flex;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        .loading-text {
            margin-top: 10px;
            font-size: 18px;
            color: #333;
        }
    </style>

</head>
<body>
    <div class="container payment-container" style="max-width: 500px;">
        <!-- Header Section -->
        <?php if ($orderId && $paylink): ?>
        <div class="merchant-header d-flex flex-column align-items-center text-center" style="font-family: Arial, sans-serif;">
    <!-- Center: Logo -->
    <div class="logo-container my-2">
        <!--<img src="https://bharat4utech.com/logowhite.gif" alt="bharat4utech" class="img-fluid" style="max-height: 60px;">-->
    </div>

    <!-- Center: Link Expire Timer -->
    <!--<div class="timer-container my-2">-->
    <!--    <p class="timer text-danger" style="font-size: 1.2em; font-weight: bold;">Link will expire in:  <span id="timer"></span></p>-->
    <!--</div>-->

    <!-- Left: Order ID, Center: Trusted Seller, Right: Amount -->
    <div class="d-flex justify-content-between align-items-center w-100 px-3">
        <!-- Order ID -->
        <div class="text-start">
            <h6 class="mb-1">Order ID: <span class="text-primary"><?php echo htmlspecialchars($orderId); ?></span></h6>
        </div>

        <!-- Trusted Seller -->
        <!--<div class="text-center">-->
        <!--    <img src="https://img.freepik.com/premium-vector/trusted-seller-badge-green-checkmark-verified-reliable-vendors-icon_100456-19833.jpg" -->
        <!--         alt="Trusted Seller" class="img-fluid" style="max-height: 40px;">-->
        <!--</div>-->

        <!-- Amount -->
        <div class="text-end">
            <h6 class="mb-1">Amount: <span class="text-success">&#8377;  <?php echo htmlspecialchars($amt); ?></span></h6>
        </div>
    </div>
</div>


        <!-- Payment Methods -->
            <!-- Iframe Section -->
            <div class="col-lg-12 col-md-12">
               <iframe src="<?php echo htmlspecialchars($paylink); ?>" title="Payment Gateway"></iframe>
            </div>

             <?php else: ?>
            <div class="alert alert-danger text-center">
                <p>Error fetching payment link or payment link not found.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>




