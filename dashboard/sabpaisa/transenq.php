<?php
session_start();
class AesCipher {
   
    private const OPENSSL_CIPHER_NAME = "aes-128-cbc";
    private const CIPHER_KEY_LEN = 16;
    private static function fixKey($key) {
     
        if (strlen($key) < AesCipher::CIPHER_KEY_LEN) {
           
            return str_pad("$key", AesCipher::CIPHER_KEY_LEN, "0");
        }
       
        if (strlen($key) > AesCipher::CIPHER_KEY_LEN) {
           
            return substr($key, 0, AesCipher::CIPHER_KEY_LEN);
        }
        return $key;
    }
    static function trans_enq_encrypt($key, $iv, $data) {
        $encodedEncryptedData = base64_encode(openssl_encrypt($data, AesCipher::OPENSSL_CIPHER_NAME, AesCipher::fixKey($key), OPENSSL_RAW_DATA, $iv));
        return $encodedEncryptedData;
       
    }
 
    static function trans_enq_decrypt($key,$iv, $data) {
        $decryptedData = openssl_decrypt(base64_decode($data), AesCipher::OPENSSL_CIPHER_NAME, AesCipher::fixKey($key), OPENSSL_RAW_DATA, $iv);
        return $decryptedData;
   
    }
}
$decText = '';
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $clientTxnId = $_POST["clientTxnId"];
    $encData=null;
    $clientCode='BAPA81';
    $authKey='ToOj6K7NiPHdP7NN';
    $authIV='7AwmvLmp6Edv4aHU';
       
    $encData="clientCode=".$clientCode."&clientTxnId=".$clientTxnId;
    $AesCipher = new AesCipher();
    $statusTransEncData = $AesCipher->trans_enq_encrypt($authKey, $authIV, $encData);
 
    //print_r($statusTransEncData);
    //https://stage-txnenquiry.sabpaisa.in/SPTxtnEnquiry/getTxnStatusByClientxnId     --- Use for testing
    //https://txnenquiry.sabpaisa.in/SPTxtnEnquiry/getTxnStatusByClientxnId           ---- Use for prod
    $url = 'https://txnenquiry.sabpaisa.in/SPTxtnEnquiry/getTxnStatusByClientxnId';
    $data = array("clientCode" => $clientCode,"statusTransEncData" => $statusTransEncData);
    $postdata = json_encode($data);
       
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $result = curl_exec($ch);
    curl_close($ch);
    $response = json_decode($result, true);
 
    // print_r($response);
 
    if ($response) {
 
        if (isset($response['statusResponseData'])) {
            $enc_response = $response['statusResponseData'];
            $decText = null;
            $AesCipher = new AesCipher();
            $decText = $AesCipher->trans_enq_decrypt($authKey, $authIV, $enc_response);
        } else {
            $decText=  "statusResponseData not found in the response.";
        }
    } else {
        $decText= "Failed to decode the response.";
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SabPaisa Transaction Enquiry</title>
</head>
<body>
 
<h2>SabPaisa Transaction Enquiry</h2>
 
<form action="transenq.php" method="post">
    <label for="clientTxnId">Client Transaction ID:</label>
    <input type="text" id="clientTxnId" name="clientTxnId" required>
    <button type="submit">Submit</button>
</form>
 
<?php
if (!empty($decText)) {
    echo '<div>';
    echo '<strong>Response:</strong><br>';
    echo $decText;
    echo '</div>';
}
?>
 
</body>
</html>