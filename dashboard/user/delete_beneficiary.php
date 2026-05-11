<?php
include 'connection.php';

if(isset($_GET['dlt'])){
    $id = $_GET['dlt'];
    $redirectUrl = isset($_GET['redirect']) ? $_GET['redirect'] : 'payout_v1.php'; // Default redirection URL

    $query = "DELETE FROM beneficiary WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Use JavaScript for redirection
        echo "<script>
                alert('Beneficiary deleted successfully.');
                window.location.href = '" . htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8') . "';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting Beneficiary.');
                window.location.href = '" . htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8') . "';
              </script>";
    }

    // Close the statement
    $stmt->close();
}

?>
