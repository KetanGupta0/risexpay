<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the user ID and txn_date from the POST request
    $user_id = $_POST["user_id"];
    $txn_date = $_POST["txn_date"];
    
    $query = mysqli_query($con, "SELECT mid FROM newusr WHERE id='$user_id'");
    $mid = null;
    if ($row = mysqli_fetch_assoc($query)) {
        $mid = $row['mid'];
    }


    // SQL query to fetch transactions for the given user_id and txn_date
    $query = "SELECT txn_date, amt, pay_mode, sabpaisa_txnid, bank_txnid 
              FROM sabpaisa 
              WHERE usr_id = ? or mid=?  AND DATE(txn_date) = ? AND status='SUCCESS' ";

    // Prepare the statement to prevent SQL injection
    if ($stmt = $con->prepare($query)) {
        // Bind the parameters
        $stmt->bind_param("iss", $user_id,$mid, $txn_date);

        // Execute the query
        $stmt->execute();

        // Bind the result
        $stmt->bind_result($txn_date, $amt, $pay_mode, $sabpaisa_txnid, $bank_txnid);

        // Fetch the results into an array
        $transactions = array();
        while ($stmt->fetch()) {
            $transactions[] = array(
                'txn_date' => $txn_date,
                'amt' => $amt,
                'pay_mode' => $pay_mode,
                'sabpaisa_txnid' => $sabpaisa_txnid,
                'bank_txnid' => $bank_txnid
            );
        }

        // Return the results as a JSON-encoded array
        echo json_encode($transactions);

        // Close the statement
        $stmt->close();
    } else {
        echo json_encode(array("error" => $con->error));
    }
}
?>
