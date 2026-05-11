<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $usr_id = $_POST['usr_id'];
    $amount = $_POST['amount'];
    $id = $_POST['id'];
    $status = $_POST['status'];

    if ($status === 'accept') {
        // Update status to accept and add amount
        $stmt = $con->prepare("UPDATE dispute_transaction SET status = 'money refunded' WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            // Insert into add_money table
            $stmt1 = $con->prepare("INSERT INTO add_money (usr_id, total_amt) VALUES (?, ?)");
            $stmt1->bind_param("id", $usr_id, $amount);
            
        
            if ($stmt1->execute()) {
                echo "<script>alert('Money Added');</script>";
                echo '<script>window.location="dispute.php"</script>';
            } else {
                echo "Error adding amount: " . $conn->error;
            }
        } else {
            echo "Error updating status: " . $conn->error;
        }

    } elseif ($status === 'reject') {
        // Update status to reject
        $stmt = $con->prepare("UPDATE dispute_transaction SET status = 'reject' WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "<script>alert('Transaction Rejected');</script>";
            echo '<script>window.location="dispute.php"</script>';
        } else {
            echo "Error updating status: " . $conn->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>
