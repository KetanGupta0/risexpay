<?php
// Step 1: Get the orderId from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;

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

<?php
// The URL of the external page you want to modify
$url = $paylink;

// Initialize a cURL session
$ch = curl_init($url);

// Set options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL session
$html = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    // Load the HTML string as a DOMDocument
    $dom = new DOMDocument();
    @$dom->loadHTML($html);

    // Locate and remove the button element
    $xpath = new DOMXPath($dom);
    // Adjust the XPath query to match the button's parent <a> element containing the "Save QR Code" text
    $buttonNode = $xpath->query('//a[button[contains(text(), "Save QR Code")]]');

    // If the button is found, remove it
    if ($buttonNode->length > 0) {
        foreach ($buttonNode as $node) {
            $node->parentNode->removeChild($node);
        }
    }

    // Get the modified HTML
    $modifiedHtml = $dom->saveHTML();

    // // Output or further process the modified HTML
    // echo $modifiedHtml;
}

// Close the cURL session
curl_close($ch);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page BhartUPI</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
   <style>
        body {
            background-color: #f7f7f7;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 50px 0;
        }
        .container {
            width: 100%;
            max-width: 800px;
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
        }
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;]
        }
        .logo-container img {
            width: 80px;
            height: auto;
            margin: 0 20px;
        }
        .order-id {
            font-size: 12px;
            font-weight: bold;
        }
        iframe {
            width: 60%;
            height: 450px;
            border: 0;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        footer {
            margin-top: 30px;
        }
        footer img {
            width: 100px;
            height: auto;
        }
        .logo-container img {
               width: 90px;
            }
        @media (max-width: 576px) {
            .logo-container img {
                width: 60px;
                margin: 0 10px;
            }
            footer img {
                width: 80px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if ($orderId && $paylink): ?>
            <div class="logo-container mb-2">
                <img src="image/12.png" alt="Logo Left">
                <div class="order-id">
                Your Order ID: <?php echo htmlspecialchars($orderId); ?>
            </div>
                <img src="image/11.png" alt="Logo Right">
            </div>
            <?php echo $modifiedHtml; ?>
           
            <footer>
                <img src="image/13.png" alt="Footer Logo" style="width: 250px;">
            </footer>
        <?php else: ?>
            <p>Error fetching payment link or payment link not found.</p>
        <?php endif; ?>
    </div>
</body>
</html>


