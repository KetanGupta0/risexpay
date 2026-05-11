<?php
// Step 1: Get the token from the URL
$token = isset($_GET['token']) ? $_GET['token'] : null;

if (!$token) {
    echo "Token not provided!";
    exit;
}

// Step 2: Fetch payment details using token
$paymentData = fetchPaymentDetails($token);

if (!$paymentData) {
    echo "This payment link has expired or is invalid.";
    exit;
}

$orderId = $paymentData['orderId'];
$amt = $paymentData['amount'];
$paylink = $paymentData['paylink'];

// Function to fetch payment details from payment_sessions_v1 table
function fetchPaymentDetails($token) {
    include 'connection.php';

    // Set timezone to Asia/Kolkata
    mysqli_query($conn, "SET time_zone = '+05:30'");

    $stmt = $conn->prepare("SELECT orderId, pay_bal, paylink 
                            FROM payment_sessions_v1 
                            WHERE token = ? AND expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($orderId, $pay_bal, $paylink);

    if ($stmt->fetch()) {
        $data = [
            'orderId' => $orderId,
            'amount' => $pay_bal,
            'paylink' => $paylink
        ];
    } else {
        $data = null;
    }

    $stmt->close();
    $conn->close();

    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  integrity="sha512-yz5sR0d4DkVOnV1ZPOsZ8jvYPG9gTOSLbTdLbWjUgnywok0rjHbTxN5Gc2p5Z5AG0D3Xh0FhCiqbJr7x1Z+log=="
  crossorigin="anonymous"
  referrerpolicy="no-referrer"
/>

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
            width: 100%;
            max-width: 650px;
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
          .footer {
  text-align: center;
  padding: 14px 10px;
  font-size: 0.85rem;
  color: #666;
  background: #fafafa;
  border-top: 1px solid #eee;
}

.footer i {
  vertical-align: middle;
  font-size: 14px;
}

        @media (max-width: 768px) {
            .merchant-header {
                text-align: center;
            }
            .order-info {
                margin-top: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid payment-container">
        <div class="merchant-header d-flex flex-column align-items-center text-center" style="font-family: Arial, sans-serif;">
            <div class="d-flex justify-content-between align-items-center w-100 px-3">
                <div class="text-start">
                    <h6 class="mb-1">Order ID: <span class="text-primary"><?php echo htmlspecialchars($orderId); ?></span></h6>
                </div>
                <div class="text-end">
                    <h6 class="mb-1">Amount: <span class="text-success">&#8377; <?php echo htmlspecialchars($amt); ?></span></h6>
                </div>
            </div>
        </div>

        <div class="col-lg-12 col-md-12">
            <iframe src="<?php echo htmlspecialchars($paylink); ?>" title="Payment Gateway"></iframe>
        </div>
        <div class="footer">
  <i class="fas fa-shield-alt me-1 text-success"></i>
  <i class="fas fa-lock text-muted me-1"></i>
  <i class="fas fa-key text-warning me-1"></i>
  Encrypted by <strong>Rockypayz Secure Network</strong>
</div>
    </div>
</body>
</html>
