<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Proceed with your delete operation using both id and ip_address
    $sql = "DELETE FROM ip_whitelisting WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>
                alert('Record deleted successfully');
                window.location.href = 'ip_whitelisting.php'; // Redirect to ip_whitelisting.php
              </script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
