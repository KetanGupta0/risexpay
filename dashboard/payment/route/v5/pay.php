<?php
// Step 1: Get the orderId from the URL
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;
$amt = isset($_GET['amount']) ? $_GET['amount'] : null;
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
    $stmt = $conn->prepare("SELECT paylink FROM gwspay WHERE orderId = ?");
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

<!--Qr code remove text-->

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

    // Find all div elements with the class 'text-dark'
    $divs = $dom->getElementsByTagName('div');
    foreach ($divs as $div) {
        if ($div->getAttribute('class') == 'text-dark') {
            // Set the display style to none
            $div->setAttribute('style', 'display:none;');
        }
    }
    
    // Find all td elements and set padding to 0px
    $tds = $dom->getElementsByTagName('td');
    foreach ($tds as $td) {
        // Get existing style attribute
        $style = $td->getAttribute('style');
        
        // Append or set padding to 0px
        if (strpos($style, 'padding:') !== false) {
            // Replace existing padding
            $style = preg_replace('/padding:[^;]*;?/', 'padding:0px;', $style);
        } else {
            // Add padding
            $style .= 'padding:0px;';
        }
        
        $td->setAttribute('style', $style);
    }

    // Save the modified HTML
    $modifiedHtml = $dom->saveHTML();

    // Output the modified HTML
    // echo $modifiedHtml;
}

// Close cURL session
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
            font-size: 20px;
            font-weight: bold;
        }
        iframe {
            /*width: 100%;*/
            /*height: 400px;*/
            /*border: 0;*/
            /*padding:0;*/
            /*border-radius: 10px;*/
            /*box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);*/
        }
        
      iframe  .text-dark {
        display: none;
        }
        footer {
            margin-top: 30px;
        }
        footer img {
            width: 100px;
            height: auto;
        }
        .logo-container img {
               width: 150px;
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
        
   /* Initially hide the iframe */
        /*#qr-frame {*/
            /*display: none;*/
        /*    width: 100%;*/
            height: 400px; /* Adjust height as needed */
        /*}*/

    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Set the countdown time (4 minutes = 240 seconds)
            const countdownDuration = 240; 
            let timer = countdownDuration;
            const timerElement = document.getElementById('timer');

            function updateTimerDisplay() {
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;
                timerElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            }

            function countdown() {
                if (timer > 0) {
                    timer--;
                    updateTimerDisplay();
                    setTimeout(countdown, 1000);
                } else {
                    // Redirect to google.com when the timer hits 0
                    window.location.href = 'https://www.google.com';
                }
            }

            // Initialize the countdown
            updateTimerDisplay();
            countdown();
        });
    // </script>
    
    
</head>

<body>
   <div class="container">
        <?php if ($orderId): ?>
            <div class="logo-container mb-2 text-center">
                <!--<img src="image/12.png" alt="Logo Left" class="mx-2">-->
                <div class="order-id">
                    Your Order ID: <?php echo htmlspecialchars($orderId); ?> <br>
                    Amount:  ₹<?php echo htmlspecialchars($amt); ?> 
                </div>
                <!--<img src="image/11.png" alt="Logo Right" class="mx-2">-->
            </div>

            <div class="text-center mb-3">
                <span>This page will expires in <h6 id="timer">4:00</h6></span>
                <!--<small>The page will redirect to Google after the timer expires.</small>-->
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="upi-verification">
                        <small>UPI ID should be in the format <b>username@upihandle</b></small>
                        <input type="text" id="upi-id" class="form-control mb-2" placeholder="Enter UPI ID" />
                        
                        <button type="button" id="verify-button" class="btn btn-primary mt-2">Verify</button>
                        
                        <div id="response-message" class="mt-2"></div> <!-- Added div for response -->
                        <input type="hidden" id="mid" value='<?php echo htmlspecialchars($mid); ?>' />
                        <input type="hidden" id="amount" value='<?php echo htmlspecialchars($amt); ?>' />
                        <input type="hidden" id="account-name" />
                        <input type="hidden" id="vpa" />
                        <input type="hidden" id="txnid" />
                        <button type="button" id="request-button" class="btn btn-primary mt-2" style="display: none;">Request Money</button>
                    </div>

                </div>
               <div class="col-md-6">
                    <!-- Button to trigger iframe display -->
                    <!--<button type="button" class="btn btn-primary mt-2 mb-4" onclick="toggleIframe()">Show QR code for this payment</button>-->
                    <!-- Hidden iframe -->
                    
                    <?php echo $modifiedHtml; ?>
                    <!--<iframe id="qr-frame" src="<?php echo htmlspecialchars($paylink); ?>"></iframe>-->
                </div>
            </div>

            <!--<footer class="mt-4 text-center">-->
            <!--    <img src="image/13.png" alt="Footer Logo" class="img-fluid" style="width: 500px;">-->
            <!--</footer>-->
        <?php else: ?>
            <p>Order ID not found.</p>
        <?php endif; ?>
    </div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 
<script>
    $(document).ready(function() {
        $('#verify-button').click(function() {
            var upiId = $('#upi-id').val();

            if (upiId.trim() === '') {
                alert('Please enter a UPI ID.');
                return;
            }

            $.ajax({
                url: 'verify_upi.php',
                type: 'POST',
                data: { upi_id: upiId },
                success: function(response) {
                    try {
                        $('#response-message').text(response).css('color', 'green');
                        
                        // var data = JSON.parse(response);
                        // var accountName = data.AccountName;
                        // var vpa = data.vpa;
                        // var txnid = data.TxnId;
                        
                        // if (accountName && accountName.trim() !== '') {
                        //     $('#response-message').text('Bank Name: ' + accountName).css('color', 'green');
                            
                        //     // Store the data in hidden fields
                        //     $('#account-name').val(accountName);
                        //     $('#vpa').val(vpa);
                        //     $('#txnid').val(txnid);
                            
                        //     // Show the hidden elements
                        //     $('#request-button').show();
                        // } else {
                        //     $('#response-message').text('VPA verification failed').css('color', 'red');
                            
                        //     // Optionally hide the elements in case of failure
                        //     $('#request-button').hide();
                        // }
                        
                    } catch (e) {
                        $('#response-message').text('Failed to parse response.').css('color', 'red');
                        $('#request-button').hide();
                    }
                },
                error: function(xhr, status, error) {
                    $('#response-message').text('An error occurred: ' + xhr.responseText).css('color', 'red');
                    $('#request-button').hide();
                }
            });
        });



        $('#request-button').click(function() {
            var accountName = $('#account-name').val();
            var vpa = $('#vpa').val();
            var txnid = $('#txnid').val();
            var mid = $('#mid').val();
            var amount = $('#amount').val();

            // Ensure all necessary data is included
            if (!accountName || !vpa || !txnid || !mid || !amount) {
                $('#response-message').text('All fields are required to request payment.').css('color', 'red');
                return;
            }

            $.ajax({
                url: 'request_payment.php',
                type: 'POST',
                data: {
                    accountName: accountName,
                    vpa: vpa,
                    txnid: txnid,
                    mid: mid,
                    amount: amount
                },
                success: function(response) {
                    // Handle the response from request_payment.php
                    // $('#response-message').text('Request sent successfully!').css('color', 'green');
                    window.location.href = 'info_page.php?txnid=' + encodeURIComponent(txnid);
                },
                error: function(xhr, status, error) {
                    $('#response-message').text('An error occurred: ' + xhr.responseText).css('color', 'red');
                }
            });
        });
    });
</script>


<script>
//     function toggleIframe() {
//         var iframe = document.getElementById('qr-frame');
//         if (iframe.style.display === 'none' || iframe.style.display === '') {
//             iframe.style.display = 'block';
//         } else {
//             iframe.style.display = 'none';
//         }
//     }
</script>