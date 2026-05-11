<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Request Confirmation</title>
    <!-- Bootstrap CSS -->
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
            
        }
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;]
        }
        .logo-container img {
            width: auto;
            height: auto;
            margin: 0 20px;
        }
            footer {
            margin-top: 10px;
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
        
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container mb-2 text-center">
                <img src="image/12.png" alt="Logo Left" class="mx-2">
                <img src="image/11.png" alt="Logo Right" class="mx-2">
            </div>
            
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">Thank You!</h4>
                    <p>Your money request has been successfully sent to your VPA ID. Please open your VPA application such as PhonePe, Paytm, Google Pay, etc., and complete the payment.</p>
                    <?php
                        // Fetch txnid from the URL query parameter
                        if (isset($_GET['txnid'])) {
                            $txnid = htmlspecialchars($_GET['txnid']);
                            echo '<hr class="my-4">';
                            echo '<p class="mb-0"><strong>Your Transaction ID:</strong> ' . $txnid . '</p>';
                            echo '<p class="mb-0">Please save this Transaction ID to fetch your payment details in the future. Now close the tab.</p>';
                        } else {
                            echo '<p class="mb-0">Transaction ID not available.</p>';
                        }
                    ?>
                </div>
                <!--<button type="button" class="btn btn-primary btn-close" onclick="closePage()">Close</button>-->
            </div>
        </div>
        
        <footer class="mt-1 text-center">
                <img src="image/13.png" alt="Footer Logo" class="img-fluid" style="width: 500px;">
            </footer>
            
            
    </div>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<script>
        function closePage() {
            // Try to close the window/tab
            window.close();
        }
    </script>

