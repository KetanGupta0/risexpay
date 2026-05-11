<?php
// Start session to access SESSION variables
session_start();
include 'connection.php';

// Check if required data is sent
if (isset($_POST['usr_id'], $_POST['name'], $_POST['txn_date'], $_POST['txn_id'], $_POST['utr'], $_POST['amt'])) {
    $usr_id = $_POST['usr_id'];
    $name = $_POST['name'];
    $txn_date = $_POST['txn_date'];
    $txn_id = $_POST['txn_id'];
    $utr = $_POST['utr'];
    $amt = $_POST['amt'];
    $dispute_name = 'bharat_payments';

    // Check if a dispute for the specific txn_id and usr_id already exists
    $check_sql = "SELECT * FROM dispute_transaction WHERE txn_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s",$txn_id); // Correct type for txn_id if it's a string
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // Dispute already exists for this usr_id and txn_id
        echo "Already added";
    } else {
        // Insert data into dispute_transaction
        $sql = "INSERT INTO dispute_transaction (dispute_name, usr_id, name, txn_date, txn_id, utr, amt) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissssi", $dispute_name, $usr_id, $name, $txn_date, $txn_id, $utr, $amt);

        if ($stmt->execute()) {
            echo "Dispute submitted successfully";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    // Close check statement and connection
    $check_stmt->close();
    $conn->close();
} else {
    echo "Invalid request";
}
?>



<?php
// Start session to access SESSION variables
session_start();
include 'connection.php';

// Check if required data is sent
if (isset($_POST['usr_id'], $_POST['name'], $_POST['addedat'], $_POST['orderId'], $_POST['utr'], $_POST['amt'])) {
    $usr_id = $_POST['usr_id'];
    $name = $_POST['name'];
    $txn_date = $_POST['addedat'];
    $txn_id = $_POST['orderId'];
    $utr = $_POST['utr'];
    $amt = $_POST['amt'];
    $dispute_name = 'payinv6';

    // Check if a dispute for the specific txn_id and usr_id already exists
    $check_sql = "SELECT * FROM dispute_transaction WHERE txn_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s",$txn_id); // Correct type for txn_id if it's a string
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // Dispute already exists for this usr_id and txn_id
        echo "Already added";
    } else {
        // Insert data into dispute_transaction
        $sql = "INSERT INTO dispute_transaction (dispute_name, usr_id, name, txn_date, txn_id, utr, amt) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissssi", $dispute_name, $usr_id, $name, $txn_date, $txn_id, $utr, $amt);

        if ($stmt->execute()) {
            echo "Dispute submitted successfully";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    // Close check statement and connection
    $check_stmt->close();
    $conn->close();
} else {
    echo "Invalid request";
}
?>

