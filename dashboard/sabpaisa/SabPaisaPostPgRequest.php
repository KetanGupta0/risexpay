<?php 
session_start();
include 'Authentication.php';

$encData = null;

$clientCode = 'BAPA81';   // Please use the credentials shared by your Account Manager. If not, please contact your Account Manager.
$username = 'waypayindia_12361';  // Please use the credentials shared by your Account Manager. If not, please contact your Account Manager.
$password = 'BAPA81_SP12361';  // Please use the credentials shared by your Account Manager. If not, please contact your Account Manager.
$authKey = 'ToOj6K7NiPHdP7NN';  // Please use the credentials shared by your Account Manager. If not, please contact your Account Manager.
$authIV = '7AwmvLmp6Edv4aHU';   // Please use the credentials shared by your Account Manager. If not, please contact your Account Manager.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payerName = $_POST['payerName'];
    $payerEmail = $_POST['payerEmail'];
    $payerMobile = $_POST['payerMobile'];
    $amount = $_POST['amount'];

    $clientTxnId = rand(1000, 9999);
    $amountType = 'INR';
    $mcc = 5137;
    $channelId = 'W';
    $callbackUrl = 'https://merchant.bharatupi.online/api/sabpaisa/SabPaisaPostPgResponse.php';
    
    $usr_id = 2;

    $encData = "?clientCode=" . $clientCode . "&transUserName=" . $username . "&transUserPassword=" . $password . "&payerName=" . $payerName .
    "&payerMobile=" . $payerMobile . "&payerEmail=" . $payerEmail . "&clientTxnId=" . $clientTxnId .
    "&amount=" . $amount . "&amountType=" . $amountType . "&mcc=" . $mcc . "&channelId=" . $channelId . "&callbackUrl=" . $callbackUrl. "&udf1=" . $usr_id;
    
    $AesCipher = new AesCipher(); 
    $data = $AesCipher->encrypt($authKey, $authIV, $encData);
    
    // Auto-submit the form to the payment gateway
    echo '<form id="autoForm" action="https://securepay.sabpaisa.in/SabPaisa/sabPaisaInit?v=1" method="post">';
    echo '<input type="hidden" name="encData" value="' . $data . '">';
    echo '<input type="hidden" name="clientCode" value ="' . $clientCode . '">';
    echo '</form>';

    echo '<script type="text/javascript">
            document.getElementById("autoForm").submit();
          </script>';
}
?>

<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <label for="payerName">Payer Name:</label>
    <input type="text" id="payerName" name="payerName" required><br><br>

    <label for="payerEmail">Payer Email:</label>
    <input type="email" id="payerEmail" name="payerEmail" required><br><br>

    <label for="payerMobile">Payer Mobile:</label>
    <input type="text" id="payerMobile" name="payerMobile" required><br><br>

    <label for="amount">Amount:</label>
    <input type="number" id="amount" name="amount" required><br><br>

    <input type="submit" value="Proceed to Payment">



</form>
