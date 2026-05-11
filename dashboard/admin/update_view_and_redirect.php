<?php
include'connection.php';
if (isset($_GET['id'])) {
    $leadId = intval($_GET['id']); // Sanitize the input

  
    // Update the `view` column in the `website_lead` table
    $updateQuery = "UPDATE website_lead SET view = 1 WHERE id = ?";
    $stmt = $con->prepare($updateQuery);

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("i", $leadId);
    $stmt->execute();
    $stmt->close();
    $con->close();

    // Redirect to the lead message page
    header("Location: lead_msg.php?id=" . urlencode($leadId));
    exit;
}
