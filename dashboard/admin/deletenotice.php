<?php
include 'connection.php';

if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $query = "DELETE FROM notice WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Use JavaScript for redirection
        echo "<script>
                alert('Notice deleted successfully.');
                window.location.href = 'viewnotice.php';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting notice.');
                window.location.href = 'viewnotice.php';
              </script>";
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$con->close();
?>
