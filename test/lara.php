<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Payment Form</h2>
    <form action="" method="post">
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
        </div>
        <div class="mb-3">
            <label for="bene_name" class="form-label">Beneficiary Name</label>
            <input type="text" class="form-control" id="bene_name" name="bene_name" value="Pratyusa" required>
        </div>
        <div class="mb-3">
            <label for="accountno" class="form-label">Account Number</label>
            <input type="text" class="form-control" id="accountno" name="accountno" value="330" required>
        </div>
        <div class="mb-3">
            <label for="ifcs" class="form-label">IFSC Code</label>
            <input type="text" class="form-control" id="ifcs" name="ifcs" value="SB907" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <!-- PHP Code to Handle the Form Submission -->
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $amount = htmlspecialchars($_POST['amount']);
        $amount = floatval($amount);
        $bene_name =htmlspecialchars($_POST['bene_name']);
        // $ref_no = rand(1000, 9999); 
        $ref_no = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 8);

        $account_number =htmlspecialchars($_POST['accountno']);
        $ifcs =htmlspecialchars($_POST['ifcs']);

//       echo "<script>
//     alert('Payment of $$amount to $bene_name is being processed.');
// </script>";


 // Prepare data for the API call
    $responseData = array(
         'amount' => $amount,
        'account_holder_name' => $bene_name,
        'transaction_id' => $ref_no,
        'account_number' => $account_number,
        'ifsc_code' => $ifcs,
        'mode' => "IMPS",
        "mobile"=> "9876543210",
        "latitude"=> 28.7041,
        "longitude"=> 77.1025,
        "remarks"=> "Salary payment",
        "purpose"=> "Payment for services"
    );

    

     // Convert the PHP array to JSON
      $postDataJson = json_encode($responseData);
      
    //   echo json_encode($postDataJson);
      
        // Output a JavaScript alert with the JSON data
        // echo "<script>
        //     alert('Payment details: ' + " . json_encode($postDataJson) . ");
        // </script>";

        
         // cURL to hit the API
        $url = 'https://nxtbanking.ai/api/v1/payout/initiate';
        $uriPath = '/api/v1/payout/initiate'; // IMPORTANT: only the path!
        
        $method     = 'POST';
        $clientId   = "client_4c885e0f15641d40acb490e9779b769a89cc9cee747efc94";
        $secretKey  = "sk_1dc0e3e406bc0ab3ad894960a32905b6205ee3db7c9784df2db09d267e9b8943";
        $timestamp  = time();
        $requestId = 'req_' . time() . '_' . bin2hex(random_bytes(8));
        
        // This is the correct signing format
        $stringToSign = "$method|$uriPath|$timestamp|$postDataJson";
        $signature    = hash_hmac('sha256', $stringToSign, $secretKey);
        
        
        
        $curl = curl_init($url);
        
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postDataJson,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "X-Client-ID: $clientId",
                "X-Signature: $signature",
                "X-Timestamp: $timestamp",
                "X-Request-ID: $requestId",
            ],
        ]);

        
        $api_response = curl_exec($curl);
        
        // // 🔥 ADD HERE — must be before curl_close()
        // $redirect_url = curl_getinfo($curl, CURLINFO_REDIRECT_URL);
        
        // $curl_error  = curl_error($curl);
        // $http_code   = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        
        curl_close($curl);
        
        if ($api_response === null || $api_response === "") {
            echo json_encode([
                "status" => false,
                "msg"    => "API returned NULL or empty response"
            ]);
            exit;
        }
        
        // cURL error
        if ($api_response === false) {
            http_response_code(500);
            echo json_encode(["status" => false, "msg" => "cURL error: $curl_error"]);
            exit;
        }
        
        // // Handle redirects (302)
        // if ($http_code == 302) {
        //     echo json_encode([
        //         "status" => false,
        //         "msg" => "API returned HTTP 302 (Redirect)",
        //         "redirect_to" => $redirect_url,
        //         "raw_response" => $api_response
        //     ]);
        //     exit;
        // }
        
        // // Non-200 error
        // if ($http_code !== 200) {
        //     echo json_encode([
        //         "status" => false,
        //         "msg" => "API returned HTTP $http_code",
        //         "raw_response" => $api_response
        //     ]);
        //     exit;
        // }
        
        // Decode JSON
        $responseArray = json_decode($api_response, true);
        
        // if ($responseArray === null && $api_response !== 'null') {
        //     echo "JSON decode error: " . json_last_error_msg();
        // }

        
        // if (json_last_error() !== JSON_ERROR_NONE) {
        //     echo json_encode([
        //         "status" => false,
        //         "msg" => "Invalid API response format",
        //         "raw_response" => $api_response
        //     ]);
        //     exit;
        // }
        
        // Success
        echo json_encode($responseArray);


      


    }
    ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
