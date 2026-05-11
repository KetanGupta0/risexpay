<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check status</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Check Status</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        
                        <div class="row">
                        <!-- MID Input with left and right spacing -->
                        <div class="col-6"> <!-- Centers the form with left and right spacing -->
                            <div class="form-group mb-4">
                                <label for="mid">MID</label>
                                <input type="text" class="form-control" id="mid" name="mid" value="RXPY6906121858">
                            </div>
                            <div class="form-group mb-4">
                                <label for="apikey">apikey</label>
                                <input type="text" class="form-control" id="apikey" name="apikey" value="c1khr3i397yqvau0">
                            </div>
                            </div>
                            
                            <!-- Client Transaction ID Input -->
                             <div class="col-6">
                            <div class="form-group mb-3">
                                <label for="client_txn_id">Client Transaction ID</label>
                                <input type="text" class="form-control" id="client_txn_id" name="client_txn_id" placeholder="Enter Client Transaction ID" 
                                value="<?php echo isset($_POST['client_txn_id']) ? htmlspecialchars($_POST['client_txn_id']) : '73576'; ?>">
                            </div>
                        </div>
                    </div>


                        
                        
                        <div class="form-group mb-3">
                            <label for="route">Select Route</label><br>
                            <div class="d-flex flex-wrap">
                                
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route0" name="route" value="0" <?php echo (isset($_POST['route']) && $_POST['route'] == '0') ? 'checked' : ''; ?> required >
                                    <label class="form-check-label" for="route0">Route 0 (Payout)</label>
                                </div>
                                
                                
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route1" name="route" value="1" <?php echo (isset($_POST['route']) && $_POST['route'] == '1') ? 'checked' : ''; ?> required >
                                    <label class="form-check-label" for="route1">Route 1</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route2" name="route" value="2" <?php echo (isset($_POST['route']) && $_POST['route'] == '2') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="route2">Route 2</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route3" name="route" value="3" <?php echo (isset($_POST['route']) && $_POST['route'] == '3') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="route3">Route 3 (FOR VA Account)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route4" name="route" value="4" <?php echo (isset($_POST['route']) && $_POST['route'] == '4') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="route4">Route 4</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route5" name="route" value="5" <?php echo (isset($_POST['route']) && $_POST['route'] == '5') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="route5">Route 5</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="route6" name="route" value="6" <?php echo (isset($_POST['route']) && $_POST['route'] == '6') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="route6">Route 6</label>
                                </div>
                            </div>
                        </div>

                        <!--<div class="form-group mb-3">-->
                        <!--    <label for="va_accn">VA ACCN</label>-->
                        <!--    <input type="text" class="form-control" id="va_accn" name="va_accn" placeholder="Enter VA ACCN" value="<?php echo isset($_POST['va_accn']) ? $_POST['va_accn'] : '0001391150012'; ?>">-->
                        <!--</div>-->

                        <!--<div class="form-group mb-3">-->
                        <!--    <label for="date">Transaction Date</label>-->
                        <!--    <input type="date" class="form-control" id="date" name="date" value="<?php echo isset($_POST['date']) ? $_POST['date'] : ''; ?>">-->
                        <!--</div>-->

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="https://risexpay.in/api/check_api.php" class="btn btn-info px-4">Create Order</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>





<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $mid = $_POST['mid'];
    $apikey = $_POST['apikey'];
    $client_txn_id = $_POST['client_txn_id'];
    $date = $_POST['date'];
    $va_accn = $_POST['va_accn'];
    $route = $_POST['route'];  // Retrieve selected route

    $api_url = 'https://risexpay.in/api/v1/check_order_status';

    // Define the payload data
    $data = array(
        "mid" => $mid,
        "apikey" => $apikey,
        "client_txn_id" => $client_txn_id, // Use retrieved client_txn_id
        "txn_date" => $date, // Use retrieved date
        "route" => $route,  // Use selected route
        "va_account_no" => $va_accn
    );

    // Initialize cURL
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($data))
    ));

    // Execute cURL request
    $response = curl_exec($ch);
    curl_close($ch);

    $response_data = json_decode($response, true);

    echo json_encode($response_data);

    // // Check for cURL errors
    // if ($response === false) {
    //     $error_msg = curl_error($ch);
    //     echo "cURL Error: $error_msg";
    // } else {
    //     // Handle the API response
    //     $response_data = json_decode($response, true);
    //     if ($response_data['status'] == 1) {
    //         echo '<pre>' . print_r($response_data, true) . '</pre>';
    //     } else {
    //         echo "Error: " . $response_data['msg'];
    //     }
    // }
}
?>
