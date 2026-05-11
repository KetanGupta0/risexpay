<?php
include 'connection.php';


// Get the route and new status from the POST request
$route = $_POST['route'];
$status = $_POST['status'];

// Prepare and execute the update query
$sql = "UPDATE route_status SET status = ? WHERE route = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param('ss', $status, $route);

if ($stmt->execute()) {
    echo "Status updated successfully!";  // Return success message
} else {
    echo "Error updating status: " . $stmt->error;  // Return error message
}

$stmt->close();
$con->close();
?>