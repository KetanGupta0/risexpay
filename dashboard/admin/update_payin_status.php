<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $query = "UPDATE newusr SET payin_status = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $status, $id);

    $response = array();
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Account updated successfully.';
    } else {
        $response['success'] = false;
        $response['message'] = 'Error updating account.';
    }

    // Close the statement
    $stmt->close();

    // Send the JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>