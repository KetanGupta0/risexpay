<?php
include('connection.php');

date_default_timezone_set('Asia/Kolkata');
// Get current date and time
$currentTime = date("Y-m-d H:i:s");

// Step 1: Update all `Pending` statuses to `Failed` if they exceed 4 minutes
$updateQuery = "
    UPDATE bharatpayments 
    SET status = 'Failed' , message='Token has expired'
    WHERE BINARY status = 'PENDING' 
    AND TIMESTAMPDIFF(MINUTE, date_at, ?) > 4;

";

// Prepare and execute the update query
if ($stmt = mysqli_prepare($conn, $updateQuery)) {
    mysqli_stmt_bind_param($stmt, 's', $currentTime);
    if (!mysqli_stmt_execute($stmt)) {
        die("Failed to update expired records: " . mysqli_error($conn));
    }
    mysqli_stmt_close($stmt);
}


// Fetch all client_txn_id based on usr_id and status "Pending"
// $query = "SELECT orderId, mid FROM bharatpayments WHERE BINARY status = 'Pending'";
$query = "SELECT orderId, mid FROM bharatpayments WHERE status = 'Pending'";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}

$query = "SELECT token FROM paytm_token WHERE status = 'Active'";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($token);
$stmt->fetch();
$stmt->close();

while ($row = $result->fetch_assoc()) {
    $orderId = $row['orderId'];
    $mid = $row['mid'];
    
    // echo $mid;

    // Prepare data for the API call
          // API endpoint URL
     $url = "https://brainviewitpayin.site/api/check-order-status";
    
    // POST data
    $postData = array(
        "user_token" => $token, //b76bf1184850c91e2435421efcff000d 3595eee53c2aae44b26b8e1ed8b4db39  8ccab5db952deca7ec64168613f486db
        "order_id" => $orderId
    );
    
    // Initialize cURL session
    $ch = curl_init($url);
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    
    // Execute cURL session and get the response
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        echo "cURL Error: " . curl_error($ch);
        exit;
    }
    
    // Close cURL session
    curl_close($ch);
    
    // Decode the JSON response
    $responseData = json_decode($response, true);
    
    // echo json_encode($responseData);
    

    // // Check if the response is valid
    if (!isset($responseData['status'])) {
        // Log or handle invalid API response
        echo 'Invalid API response';
        continue; // Skip this iteration and continue with the next one
    }

    // Extract the necessary data from the response
    $message = $responseData['message'];
    $date_at = $responseData['result']['date'];
    $utr = $responseData['result']['utr'];
    $status = $responseData['result']['txnStatus'];
    

    // Update the record if orderId is found
    $sql = "UPDATE bharatpayments SET message = ?, date_at = ?, utr = ?, status = ? WHERE mid = ? AND orderId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssss', $message, $date_at, $utr, $status, $mid, $orderId);

    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Failed: " . $stmt->error;
    }
    
    
   
    $stmt->close();
}



$conn->close(); // Close the database connection

?>
