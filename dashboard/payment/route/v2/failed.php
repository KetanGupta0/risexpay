<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Failed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .header-icon {
            font-size: 80px;
            color: #ff4d4d;
            margin-bottom: 20px;
        }
        .message-title {
            font-size: 24px;
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .message-detail {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }
        .btn-try-again {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-try-again:hover {
            background-color: #0056b3;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-icon">
            &#x26A0; <!-- Warning Symbol -->
        </div>
        <h1 class="message-title">Transaction Timed Out</h1>
        <p class="message-detail">Unfortunately, your transaction couldn't be completed as it timed out. Please try again after some time.</p>
        <!--<a href="index.php" class="btn-try-again">Try Again</a>-->
        <div class="footer">
            <p>If you continue facing issues, please contact customer support.</p>
        </div>
    </div>
</body>
</html>
