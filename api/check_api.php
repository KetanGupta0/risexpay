<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check_API</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">


<?php

$mid = 'RXPY6906121858';
$apikey = 'c1khr3i397yqvau0';

 $api_url = 'https://risexpay.in/api/v1/CheckBalance';

// Define the payload for create_order
$data = array(
    "mid" => $mid,
    "apikey" => $apikey
);

// Initialize cURL
$ch = curl_init();


// Set cURL options
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
'Content-Type: application/json',
'Content-Length: ' . strlen(json_encode($data))
));

// Execute cURL request
$response = curl_exec($ch);
curl_close($ch);
$response_data = json_decode($response, true);
//  echo json_encode($response_data);
 
 $balance = $response_data['data']['Main_Balance']
?>


<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg">
                <!-- Card Header -->
                <div class="card-header bg-primary text-white text-center">
                    <h4>Create Order Total balance <?php echo $balance ?></h4>
                </div>

                <!-- Form Section -->
                <form action="" method="POST" class="p-4" style="background-color: #f8f9fa; border-radius: 10px;">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- MID Input -->
                            <div class="form-group mb-4">
                                <label for="mid" class="font-weight-bold">MID</label>
                                <input type="text" class="form-control" id="mid" name="mid" value='<?php echo $mid ?>'>
                            </div>
                            
                             <div class="form-group mb-4">
                                <label for="apikey" class="font-weight-bold">API_Key</label>
                                <input type="text" class="form-control" id="apikey" name="apikey" value='<?php echo $apikey ?>'>
                            </div>
                            
                            <!-- Radio buttons for API action selection -->
                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Select API Action</label><br>

                                <!-- Create Order Radio -->
                                <div class="form-check form-check-inline">
                                   <input type="radio" class="form-check-input" id="create_order" name="api" value="create_order"
                                    onclick="toggleRoute(true)"
                                    <?php if (isset($_POST['api']) && $_POST['api'] == 'create_order') echo 'checked'; ?>>
                                    <label for="create_order" class="form-check-label">Create Order</label>
                                </div>

                                <!-- Transfer Radio -->
                                <div class="form-check form-check-inline">
                                    <input type="radio" class="form-check-input" id="transfer" name="api" value="transfer"
                                    onclick="toggleRoute(false)"
                                    <?php if (isset($_POST['api']) && $_POST['api'] == 'transfer') echo 'checked'; ?>>
                                    <label for="transfer" class="form-check-label">Transfer</label>
                                </div>
                            </div>

                            <!-- Route selection (Hidden initially) -->
                            <div class="form-group mb-4" id="routeSelection" style="display: none;">
                                <label for="route" class="font-weight-bold">Select Collection Route</label><br>
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route1" name="route" value="1" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '1') echo 'checked'; ?>>
                                            <label for="route1" class="form-check-label">Route 1</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route2" name="route" value="2" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '2') echo 'checked'; ?>>
                                            <label for="route2" class="form-check-label">Route 2 (Empty)</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route3" name="route" value="3" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '3') echo 'checked'; ?>>
                                            <label for="route3" class="form-check-label">Route 3 (Empty)</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route4" name="route" value="4" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '4') echo 'checked'; ?>>
                                            <label for="route4" class="form-check-label">Route 4 (Empty)</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route5" name="route" value="5" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '5') echo 'checked'; ?>>
                                            <label for="route5" class="form-check-label">Route 5 (Empty)</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="route6" name="route" value="6" 
                                            <?php if (isset($_POST['route']) && $_POST['route'] == '6') echo 'checked'; ?>>
                                            <label for="route6" class="form-check-label">Route 6 (Empty)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <!-- Transfer Type (Lara / ANV) -->
                           <!-- Transfer Route Selection -->
                            <div class="form-group mb-4" id="transferRoute" style="display:none;">
                                <label class="font-weight-bold">Select Transfer Route</label><br>
                            
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="lara" name="route" value="1"
                                    <?php if (isset($_POST['route']) && $_POST['route'] == '1') echo 'checked'; ?>>
                                    <label for="lara" class="form-check-label">Route 1</label>
                                </div>
                            
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="anv" name="route" value="2"
                                    <?php if (isset($_POST['route']) && $_POST['route'] == '2') echo 'checked'; ?>>
                                    <label for="anv" class="form-check-label">Route 2</label>
                                </div>
                            </div>





                            <!-- Amount Input -->
                            <div class="form-group mb-4">
                                <label for="amount" class="font-weight-bold">Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" required 
                                value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : ''; ?>">
                            </div>

                            <!-- Email Input -->
                            <!--<div class="form-group mb-4">-->
                            <!--    <label for="email" class="font-weight-bold">Email</label>-->
                            <!--    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="abc@gmail.com" readonly>-->
                            <!--</div>-->
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Name Input -->
                            <div class="form-group mb-4">
                                <label for="name" class="font-weight-bold">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter name" value="" required>
                            </div>

                            <!-- Mobile Input -->
                            <div class="form-group mb-4">
                                <label for="mobile" class="font-weight-bold">Mobile</label>
                                <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter mobile" value="" required>
                            </div>

                            <!-- ACCn Input -->
                            <div class="form-group mb-4">
                                <label for="accn" class="font-weight-bold">ACCn</label>
                                <input type="number" class="form-control" id="accn" name="accn" placeholder="Enter ACCn" value="" required>
                            </div>

                            <!-- IFSC Input -->
                            <div class="form-group mb-4">
                                <label for="ifsc" class="font-weight-bold">IFSC</label>
                                <input type="text" class="form-control" id="ifsc" name="ifsc" placeholder="Enter IFSC" value="" required>
                            </div>

                            <!-- Buttons -->
                            <div class="form-group d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                                <a href="https://risexpay.in/api/check_status.php" class="btn btn-info px-4">Status</a>
                            </div>
                        </div>
                    </div>
                </form>
                
                
                
            </div>
        </div>
    </div>
</div>

<script>
function toggleRoute(showCreate) {
    document.getElementById('routeSelection').style.display = showCreate ? 'block' : 'none';
    document.getElementById('transferRoute').style.display = showCreate ? 'none' : 'block';
}
</script>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>




<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $amount = $_POST['amount'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    // $email = $_POST['email'];
    $accn = $_POST['accn'];
    $ifcs = $_POST['ifsc'];
    $api_action = $_POST['api']; // Get the selected API action
    $route = $_POST['route']; // Get the selected route
    $mid = $_POST['mid'];
    $apikey = $_POST['apikey'];
    
    // echo "<script type='text/javascript'>alert('IFCS Code: $api_action');</script>";

    // Generate a random order ID
  $client_txn_id = 'RISEX' . rand(10000, 99999);

        // $client_txn_id = rand(10000, 99999);
        
    // Switch logic based on the API action
    if ($api_action == 'create_order') {
        // Define the API URL for create_order
        $api_url = 'https://api.rockypayz.shop/api/v1/create_order';

        // Define the payload for create_order
        $data = array(
            "mid" => $mid,
            "apikey" => $apikey,
            "amount" => $amount,
            // "customer_name" => $name,
            "route" => $route, // The route selected by the user
            "client_txn_id" => $client_txn_id, 
            // "p_info" => "product_name",
            // "customer_email" => $email,
            "customer_mobile" => $mobile
            // "redirect_url" => "http://google.com"
        );

    } else if ($api_action == 'transfer') {
        // Define the API URL for transfer
        $api_url = 'https://risexpay.in/api/v1/transfer';

        // Define the payload for transfer
        $data = array(
            "mid" => $mid,
            "apikey" => $apikey,
            "amount" => $amount,
            "customer_name" => $name,
            "route" => $route, // The route selected by the user
            "ref_no" => $client_txn_id, // Use client_txn_id as ref_no
            "account_number" => $accn,
            "ifsc" => $ifcs
            // "customer_mobile" => $mobile
        );
    }

    // Initialize cURL
    $ch = curl_init();


    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($data))
    ));
    
    // echo "<pre>"; print_r($data); echo "</pre>";


    // Execute cURL request
    $response = curl_exec($ch);
    curl_close($ch);
    

    // Handle the response for create_order
    if ($api_action == 'create_order') {
        if ($data['route'] == 1 or $data['route'] == 3 or $data['route'] == 2 or $data['route'] == 5 or $data['route'] == 6) {
    
    $response_data = json_decode($response, true);

    
    echo json_encode($response_data);
    
    //   echo htmlspecialchars($response_data, ENT_QUOTES, 'UTF-8');
    
    }
    // sabpaisa
    else if ($data['route'] == 4){
        echo $response;
    }
    
    } else if ($api_action == 'transfer') {
        if ($data['route'] == 1 or $data['route'] == 2) {
        $response_data = json_decode($response, true);
        echo json_encode($response_data);
        }
    }
}
?>

