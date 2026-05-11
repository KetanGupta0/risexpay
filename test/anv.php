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
            <input type="text" class="form-control" id="accountno" name="accountno" value="33011276020" required>
        </div>
        <div class="mb-3">
            <label for="ifcs" class="form-label">IFSC Code</label>
            <input type="text" class="form-control" id="ifcs" name="ifcs" value="SBIN0006907" required>
        </div>
         <div class="mb-3">
            <label for="mobile" class="form-label">Mobile</label>
            <input type="text" class="form-control" id="mobile" name="mobile" value="8758985896" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <!-- PHP Code to Handle the Form Submission -->
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $amount = htmlspecialchars($_POST['amount']);
        $amount = floatval($amount);
        $bene_name =htmlspecialchars($_POST['bene_name']);
        $ref_no = (string) rand(100000, 999999);
        $account_number =htmlspecialchars($_POST['accountno']);
        $ifcs =htmlspecialchars($_POST['ifcs']);
        $mobile =htmlspecialchars($_POST['mobile']);

//       echo "<script>
//     alert('Payment of $$amount to $bene_name is being processed.');
// </script>";


 // Prepare data for the API call
    $responseData = array(
         'amount' => $amount,
        'bene_name' => $bene_name,
        'ref_no' => $ref_no,
        'account_number' => $account_number,
        "mobile_number"=> $mobile,
        'ifsc_code' => $ifcs
                
    );
    

     // Convert the PHP array to JSON
      $postDataJson = json_encode($responseData);
      
    //   echo json_encode($postDataJson);
      
        // Output a JavaScript alert with the JSON data
        // echo "<script>
        //     alert('Payment details: ' + " . json_encode($postDataJson) . ");
        // </script>";

        
    //      // cURL to hit the API
        $url = 'https://api.anvineo.in/api/payout';
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
             'mid: AP10187',
             'mkey: 7751095390405127',
             'authorizations: 229571281e004788ea7b46cba974c93a8b690f630c1e97c17ae628b2b006ae43',
             'Content-Type: application/json'
        ]);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postDataJson);

    // Execute cURL request and get response
    $api_response = curl_exec($curl);
    
    $curl_error = curl_error($curl);
    curl_close($curl);

    if ($api_response === false) {
        // Handle cURL error
        http_response_code(500);
        echo json_encode(array("status" => false, "msg" => "cURL error: " . $curl_error));
        exit;
    }
    
   

    // Decode API response
    $responseArray = json_decode($api_response, true);

    // Check for JSON decoding errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(500);
        echo json_encode(array("status" => false, "msg" => "Invalid API response format"));
        exit;
    }
    


    // // Send the response array back to the client
    echo json_encode($responseArray);

      


    }
    ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
