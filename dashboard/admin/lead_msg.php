<?php
include('header.php');
$msg_id = $_GET['id'];

// Prepare the query to fetch the record for the given ID
$query = "SELECT createdat, name, phone, msg,email FROM website_lead WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $msg_id); // Bind $msg_id as an integer parameter
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Check if a row is found
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Extract data and store in variables
    $createdat = $row['createdat'];
    $name = $row['name'];
    $phone = $row['phone'];
    $msg = $row['msg'];
    $email = $row['email'];
} else {
    // Handle the case where no record is found
    echo "No record found for the given ID.";
    exit;
}

// Optional: Close the statement and connection
$stmt->close();


?>

      <!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Read Message</h1>

  <div class="element">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Message Details</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">From:</div>
                <div class="col-md-8"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Sent on:</div>
                <div class="col-md-8"><?= htmlspecialchars($createdat, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Email:</div>
                <div class="col-md-8"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4 font-weight-bold">Phone:</div>
                <div class="col-md-8"><?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="row">
                <div class="col-md-4 font-weight-bold">Message:</div>
                <div class="col-md-8"><?= nl2br(htmlspecialchars($msg, ENT_QUOTES, 'UTF-8')); ?></div>
            </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="website_lead.php" class="btn btn-info">Go Back</a>
    </div>
</div>



</div>



        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

  <?php include('footer.php') ?>