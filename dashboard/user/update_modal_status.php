<?php
// Start session to access SESSION variables
session_start();
include'connection.php';

// Check if the usr_id is sent via POST
if (isset($_POST['usr_id'])) {
    $usr_id = $_POST['usr_id'];

    // Update the modal_status to 0 for the given user ID
    $sql = "UPDATE newusr SET modal_status = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usr_id);  // 'i' for integer

    if ($stmt->execute()) {
        echo "Modal status updated to 0";
    } else {
        echo "Error updating modal status";
    }

    // Close connection
    $stmt->close();
    $conn->close();
} else {
    echo "User ID is not set.";
}
?>
