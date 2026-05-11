<?php
include "connection.php"; // Ensure this file contains the database connection setup

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the raw POST data
    $postData = file_get_contents("php://input");

    // Decode the JSON data
    $data = json_decode($postData, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        // Handle JSON parsing error
        http_response_code(400);
        echo json_encode(["status" => "error", "msg" => "Invalid JSON"]);
        exit();
    }

    // Extract individual data elements
    $mid = isset($data["mid"]) ? $data["mid"] : null;
    $apikey = isset($data['apikey']) ? $data['apikey'] : null;
    $client_txn_id = isset($data["client_txn_id"])
        ? $data["client_txn_id"]
        : null;
    $date = isset($data["txn_date"]) ? $data["txn_date"] : null;
    $date = isset($data["txn_date"]) ? $data["txn_date"] : null;
    $route = isset($data["route"]) ? $data["route"] : null;
    $va_account_no = isset($data["va_account_no"])
        ? $data["va_account_no"]
        : null;

    // Check if the $mid exists in the newusr database
    $query = "SELECT * FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode([
            "status" => "error",
            "msg" => "Wrong Merchant Id, check your ID",
        ]);
        exit();
    }
    
    
     // Check if the $apikey exists in the newusr database
    $query = "SELECT * FROM newusr WHERE api_key = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $apikey);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // $mid not found in newusr database
        http_response_code(403); // Forbidden
        echo json_encode([
            "status" => "error",
            "msg" => "Wrong Merchant API_KEY, check your KEY",
        ]);
        exit();
    }
    

    // Convert date to the desired format if it's a valid date
    try {
        $formattedDate = (new DateTime($date))->format("d-m-Y");
        // echo $formattedDate;
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(["status" => "error", "msg" => "Invalid date format"]);
        exit();
    }
    
    
    // Prepare the query to check if the $mid exists in the newusr database
    $query = "SELECT id FROM newusr WHERE mid = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $mid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $usr_id = $row['id'];
    



        
    // For Payout Status
    if ($route == 0) {
        //  echo json_encode(array("status" => "success", "msg" => "route0 is under maintance"));
        
      $query = "SELECT txn_id, addedAt, amt, commsion, utr, status, account_no, ifcs 
          FROM tpipay 
          WHERE mid = ? AND txn_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $mid, $client_txn_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        
        if ($data) {
            $response = [
                "status" => true,
                "msg" => "Transaction found",
                "data" => [
                    "txnid" => $data["txn_id"],
                    "createdAt" => $data["addedAt"],
                    "Amount" => (int)($data["amt"]-$data["commsion"]),
                    "utr" => $data["utr"],
                    "status" => $data["status"],
                ],
            ];
        } else {
            $response = [
                "status" => false,
                "msg" => "Transaction not found / wrong txn id."
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
        
        $stmt->close();
        $conn->close();
         
    } 
    
    


}
else {
    // If the request is not POST, return an error response
    http_response_code(405);
    header("Content-Type: application/json");
    echo json_encode(["status" => false, "msg" => "Method not allowed"]);
}
?>
