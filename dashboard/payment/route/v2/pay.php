<?php
include 'connection.php';
// Get the values from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;

if ($orderId) {
    // Prepare query to check if orderId exists in vpa_txn table
    $stmt = $conn->prepare("SELECT txn_id FROM vpa_txn WHERE txn_id = ?");
    $stmt->bind_param("s", $orderId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Redirect if orderId exists
        header("Location: ../expired.php");
        exit;
    } else {

$amt = isset($_GET['amount']) ? $_GET['amount'] : "0.00";
$mid = isset($_GET['mid']) ? $_GET['mid'] : null;

if ($orderId) {
    $paymentUrl_1 = 'https://merchant.bharatupi.online/api/payment/route/v2/v1/pay.php?orderId=' . urlencode($orderId);
    $paymentUrl_2 = 'https://merchant.bharatupi.online/api/payment/route/v2/v6/pay.php?orderId=' 
        . urlencode($orderId) . '&amount=' . urlencode($amt);
    $paymentUrl_2_paytm = 'https://merchant.bharatupi.online/api/payment/route/v2/v6_app/pay.php?orderId=' 
        . urlencode($orderId) . '&amount=' . urlencode($amt);
        
    $paymentUrl_3 = 'https://merchant.bharatupi.online/api/payment/route/v2/upi_id/featch_dynamic_upi.php?orderId=' 
        . urlencode($orderId) . '&amount=' . urlencode($amt). '&mid=' . urlencode($mid);
} else {
    $paymentUrl_1 = $paymentUrl_2 = $paymentUrl_3 = null;
}
}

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
    <script>
        let timerDuration = 240; // 4 minutes in seconds
        function startTimer() {
            const timerElement = document.getElementById('timer');
            const interval = setInterval(() => {
                if (timerDuration <= 0) {
                    clearInterval(interval);
                    window.location.href = 'failed.php';
                } else {
                    const minutes = Math.floor(timerDuration / 60);
                    const seconds = timerDuration % 60;
                    timerElement.textContent = `${minutes}m ${seconds}s`;
                    timerDuration--;
                }
            }, 1000);
        }

        function loadContent(method) {
            const iframe = document.getElementById('payment-iframe');
            if (method === 'vpa') {
                 iframe.src = "<?php echo $paymentUrl_3; ?>";
            } 
        }
    </script>
</head>
<body onload="startTimer(); document.getElementById('payment-iframe').src = '<?php echo htmlspecialchars($paymentUrl_3); ?>';">
    <div class="container payment-container" style="max-width: 500px;">
        <!-- Header Section -->
        
        <div class="merchant-header d-flex flex-column align-items-center text-center" style="font-family: Arial, sans-serif;">
    <!-- Center: Logo -->
    <div class="logo-container my-2">
        <img src="https://bharat4utech.com/logowhite.gif" alt="bharat4utech" class="img-fluid" style="max-height: 60px;">
    </div>

    <!-- Center: Link Expire Timer -->
    <div class="timer-container my-2">
        <p class="timer text-danger" style="font-size: 1.2em; font-weight: bold;">Link will expire in:  <span id="timer"></span></p>
    </div>

    <!-- Left: Order ID, Center: Trusted Seller, Right: Amount -->
    <div class="d-flex justify-content-between align-items-center w-100 px-3">
        <!-- Order ID -->
        <div class="text-start">
            <h6 class="mb-1">Order ID: <span class="text-primary"><?php echo htmlspecialchars($orderId); ?></span></h6>
        </div>

        <!-- Trusted Seller -->
        <div class="text-center">
            <img src="https://img.freepik.com/premium-vector/trusted-seller-badge-green-checkmark-verified-reliable-vendors-icon_100456-19833.jpg" 
                 alt="Trusted Seller" class="img-fluid" style="max-height: 40px;">
        </div>

        <!-- Amount -->
        <div class="text-end">
            <h6 class="mb-1">Amount: <span class="text-success">&#8377;  <?php echo htmlspecialchars($amt); ?></span></h6>
        </div>
    </div>
</div>


        <!-- Payment Methods -->
            <!-- Iframe Section -->
            <div class="col-lg-12 col-md-12">
                <iframe id="payment-iframe" src=""></iframe>
            </div>
    </div>
</body>
</html>


 <script>
 const orderId = <?php echo json_encode($orderId); ?>;
 
    async function confirmRedirect(event) {
        event.preventDefault(); // Prevent default link behavior
        const userConfirmed = confirm("Are you sure you want to redirect?");

        if (userConfirmed) {
            showLoadingScreen();

            try {
                // Send AJAX request to check_status.php
                const response = await fetch('check_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `order_id=${encodeURIComponent(orderId)}`,
                });

                const result = await response.json();
                
                console.log("API Response:", result.message);

               // Check response and handle accordingly
                if (result.message === "Transaction not done yet") {
                    alert("Transaction Pending. Please complete the transaction.");
                } else {
                    window.location.href = "success.php"; // Redirect if transaction is successful
                }
            } catch (error) {
                console.error('Error:', error);
                alert("An error occurred while checking the transaction status.");
            } finally {
                hideLoadingScreen();
            }
        }
    }

    function showLoadingScreen() {
        const loadingOverlay = document.getElementById("loadingOverlay");
        loadingOverlay.classList.add("active");
    }

    function hideLoadingScreen() {
        const loadingOverlay = document.getElementById("loadingOverlay");
        loadingOverlay.classList.remove("active");
    }
</script>
