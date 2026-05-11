<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">IP Whitelisting</div>
                 <div class="card-body">
                     
                     <style>
        .form-group label {
            font-weight: bold;
        }
        textarea {
            white-space: pre-wrap; /* Enables wrapping */
            word-wrap: break-word; /* Allows long words to be wrapped */
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            overflow-wrap: break-word; /* Ensures proper wrapping */
            overflow-x: hidden; /* Prevents horizontal scroll */
        }
        .response {
            margin-top: 20px;
        }
        
        .input-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .form-control {
            flex: 1;
            margin-right: 10px;
        }
    </style>
    

<?php
// Start session to access session variables
session_start();

include 'connection.php';

// Initialize message variable
$message = "";

// Check if form is submitted
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Get IP address from form input
    $ip_address = $_POST['ip_address'];
    
    // Get user ID from session
    $usr_id = $_SESSION['id'];

    // Check how many IPs the user already has
    $checkCountStmt = $conn->prepare("SELECT COUNT(*) FROM ip_whitelisting WHERE usr_id = ?");
    $checkCountStmt->bind_param("i", $usr_id);
    $checkCountStmt->execute();
    $checkCountStmt->bind_result($count);
    $checkCountStmt->fetch();
    $checkCountStmt->close();

    // If the user has 5 IPs, prompt them to delete the first one
    if ($count >= 5) {
        $message = "You have reached the limit of 5 IP addresses.";
    } else {
        // Check if the IP address already exists for this user
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM ip_whitelisting WHERE usr_id = ? AND ip_address = ?");
        $checkStmt->bind_param("is", $usr_id, $ip_address);
        $checkStmt->execute();
        $checkStmt->bind_result($count);
        $checkStmt->fetch();
        $checkStmt->close();

        if ($count > 0) {
            // IP address already exists for this user
            $message = "This IP address is already whitelisted.";
        } else {
            // IP address does not exist, so proceed with insertion
            $stmt = $conn->prepare("INSERT INTO ip_whitelisting (usr_id, ip_address) VALUES (?, ?)");
            $stmt->bind_param("is", $usr_id, $ip_address);

            if ($stmt->execute()) {
                // Set the success message
                $message = "IP address added successfully.";
            } else {
                // Set error message if insertion fails
                $message = "Error: " . $stmt->error;
            }
            
            // Close the statement
            $stmt->close();
        }
    }
}

// Close the connection
$conn->close();
?>

    
    
    <div class="card-body">
    <form method="post" action="" class="mt-3">
        <div class="input-group mb-3">
            <input type="text" name="ip_address" class="form-control" 
       placeholder="Enter IP Address" 
       pattern="^(\d{1,3}\.){3}\d{1,3}$" 
       inputmode="numeric" 
       required 
       title="Please enter a valid IP address (e.g., 192.168.1.1)">
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </div>
        <!-- Show success or error message if set -->
        <?php if (!empty($message)) { ?>
            <div class="alert alert-success mt-2" role="alert">
                <?php echo $message; ?>
            </div>
        <?php } ?>
    </form>
</div>

<?php
// Include database connection
include 'connection.php';

// Assuming `usr_id` is stored in the session
$usr_id = $_SESSION['id'];

// Fetch IP addresses for the user
$query = "SELECT * FROM ip_whitelisting WHERE usr_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $usr_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<?php

$usr_id = $_SESSION['id'];

// Prepare the query to fetch IP addresses
$stmt = $conn->prepare("SELECT ip_address FROM ip_whitelisting WHERE usr_id = ?");
$stmt->bind_param("i", $usr_id);
$stmt->execute();
$result_ip = $stmt->get_result();

// Initialize the total IP counter
$total_ip = 0;

if ($result_ip->num_rows > 0) {
    while ($row = $result_ip->fetch_assoc()) {
        $total_ip++;  // Increment the total IP counter
    }
} else {
    echo "No Ip whilisting till now.";
}


?>



<div class="container">
    <h5>Total Whitelisted IP Addresses <?php echo $total_ip; ?>/5</h5>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>IP Address</th>
                <th>Action</th>
            </tr>
        </thead>
       <tbody>
            <?php
            $counter = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$counter}</td>
                        <td>{$row['ip_address']}</td>
                        <td>
                            <a href='dlt_ipaddress.php?id={$row['id']}' 
                               class='btn btn-danger btn-sm remove-btn' 
                               data-ip='{$row['ip_address']}' 
                               data-id='{$row['id']}'>
                                Remove
                            </a>
                        </td>
                      </tr>";
                $counter++;
            }
            ?>
        </tbody>


    </table>
</div>
            
                 </div>
                
            </div>
            
        </div>
        
        <!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this IP address?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const confirmModal = new bootstrap.Modal(document.getElementById("confirmDeleteModal"));
    const confirmDeleteBtn = document.getElementById("confirmDeleteBtn");

    // When Remove button is clicked
    document.querySelectorAll(".remove-btn").forEach(button => {
        button.addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default behavior

            // Get data attributes from the clicked button
            const deleteUrl = this.getAttribute("href");
            const ipAddress = this.getAttribute("data-ip");

            // Update modal content dynamically
            document.querySelector("#confirmDeleteModal .modal-body").textContent = 
                `Are you sure you want to delete the IP address ${ipAddress}?`;
            confirmDeleteBtn.setAttribute("href", deleteUrl);

            // Show the modal
            confirmModal.show();
        });
    });

    // Ensure the modal close button works properly
    const closeButtons = document.querySelectorAll('[data-bs-dismiss="modal"]');
    closeButtons.forEach(button => {
        button.addEventListener("click", function () {
            confirmModal.hide(); // Explicitly hide the modal when the close button is clicked
        });
        
    });
});
</script>



        
<?php include'footer.php' ?>



