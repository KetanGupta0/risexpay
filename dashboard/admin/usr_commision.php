<?php
include('header.php');
?>
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">Add Commision</h1>
  
<!--<span  style="color: red; font-weight: bold; font-style: italic; background-color: yellow; padding: 5px; border: 2px dashed blue;">-->
<!--   Note: Use decimals for paisa (e.g., 0.62 for 62 paisa) and whole numbers for rupees (e.g., 2 for 2 rupees), all from 100 (Min 0 and max 100).-->
<!--  </span>-->
  
  
  <!-- DataTales Example -->
  <div class="card shadow mb-4 mt-2">
    <div class="card-header py-3">
    </div>
     <?php
 $query = "
    SELECT * from newusr
";

    $stmt=$con->prepare($query);
    $stmt->execute();
    $result=$stmt->get_result();
    ?>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>Serial</th>
              <th>Client Id</th>
              <th>Client Name</th>
              <th>Client Email</th>
              
              <th>Commsion_payin</th>
              <th>Update_Value</th>
              
              <th>Commsion_payout</th>
              <th>Update_Value</th>
              
              <th>Payout limit</th>
              <th>Update_Value</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['usr_id']; ?></td>
              <td><?= $row['uname']; ?></td>
              <td><?= $row['email']; ?></td>
              
                  <td>
    <?php
    $payin_comm = $row['payin_comm'];
    $trimmed_value = substr((string)$payin_comm, 0, strpos((string)$payin_comm, '.') + 7); // Keep 6 digits after decimal point

    if (($payin_comm * 100) >= 1) {
        // If payin_comm is 1 or more, treat as Rupees
        echo $trimmed_value . ' (' . ($payin_comm * 100) . ' %)';
    } else {
        // If payin_comm is less than 1, treat as Paisa
        echo $trimmed_value . ' (' . ($payin_comm * 100) . ' %)';
    }
    ?>
</td>


              <td>
                    <form action="#" method="post">
                        <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                        <input type="number" class="form-control" id="payin_amount" name="payin_amount" placeholder="Commission percentage" step="0.01" required>
                    </form>

                </td>
                
                
                
              
              <td>
    <?php
    $payout_comm = $row['payout_comm'];
    $trimmed_value = substr((string)$payout_comm, 0, strpos((string)$payout_comm, '.') + 7); // Keep 6 digits after decimal point

    if (($payout_comm * 100) >= 1) {
        // If payout_comm is 1 or more, treat as Rupees
        echo $trimmed_value . ' (' . ($payout_comm * 100) . ' %)';
    } else {
        // If payout_comm is less than 1, treat as Paisa
        echo $trimmed_value . ' (' . ($payout_comm * 100) . ' %)';
    }
    ?>
</td>


              <td>
                    <form action="#" method="post">
                        <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Commission percentage" step="0.01" required>
                    </form>

                </td>
                
                       
              <td> <?= $row['payout_range']; ?> </td>

                 <td>
                    <form action="#" method="post">
                        <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                        <input type="number" class="form-control" id="limit_set" name="limit_set" placeholder="limit set" step="0.01" required>
                    </form>

                </td>

              
              <!-- Button trigger modal -->



            </tr>
            <?php } ?>
            
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<!-- Footer -->
<?php include'footer.php' ?>

<?php
include('connection.php'); // Ensure this file includes your database connection
if (isset($_POST['payin_amount'])) {
    // Validate and sanitize inputs
    $usr_id = $_POST['usr_id'];
    $amount = floatval($_POST['payin_amount']);
    
    // Check if amount is between 0 and 100
    if ($amount < 0 || $amount > 100) {
        echo "<script>alert('Amount must be between 0 and 100.');</script>";
    } 
    else{
    $amount = $amount/100;
    
     // Prepare the SQL query to update the commission column based on usr_id
    $query = " UPDATE newusr  SET 	payin_comm = ?  WHERE id = ? ";

    // Prepare and execute the query
    $stmt = $con->prepare($query);
    $stmt->bind_param('di', $amount, $usr_id); // 'di' means double for amount and integer for usr_id
    $stmt->execute();

 //Check if the update was successful
    if ($stmt->affected_rows > 0) {
         echo "<script>alert('Value Updated');</script>";
    echo '<script>window.location="usr_commision.php"</script>';
    } else {
        echo "No rows updated. Please check the user ID.";
    }

    // Close the statement and connection
    $stmt->close();
    $con->close();
}


}
?>


<?php
include('connection.php'); // Ensure this file includes your database connection
if (isset($_POST['amount'])) {
    // Validate and sanitize inputs
    $usr_id = $_POST['usr_id'];
    $amount = floatval($_POST['amount']);
    
    // Check if amount is between 0 and 100
    if ($amount < 0 || $amount > 100) {
        echo "<script>alert('Amount must be between 0 and 100.');</script>";
    } 
    else{
    $amount = $amount/100;
    
     // Prepare the SQL query to update the commission column based on usr_id
    $query = " UPDATE newusr  SET 	payout_comm = ?  WHERE id = ? ";

    // Prepare and execute the query
    $stmt = $con->prepare($query);
    $stmt->bind_param('di', $amount, $usr_id); // 'di' means double for amount and integer for usr_id
    $stmt->execute();

 //Check if the update was successful
    if ($stmt->affected_rows > 0) {
         echo "<script>alert('Value Updated');</script>";
    echo '<script>window.location="usr_commision.php"</script>';
    } else {
        echo "No rows updated. Please check the user ID.";
    }

    // Close the statement and connection
    $stmt->close();
    $con->close();
}


}
?>



<?php
include('connection.php'); // Ensure this file includes your database connection
if (isset($_POST['limit_set'])) {
    // Validate and sanitize inputs
    $usr_id = $_POST['usr_id'];
    $limit_set = floatval($_POST['limit_set']);

    
     // Prepare the SQL query to update the commission column based on usr_id
    $query = " UPDATE newusr  SET 	payout_range = ?  WHERE id = ? ";

    // Prepare and execute the query
    $stmt = $con->prepare($query);
    $stmt->bind_param('di', $limit_set, $usr_id); // 'di' means double for amount and integer for usr_id
    $stmt->execute();

 //Check if the update was successful
    if ($stmt->affected_rows > 0) {
         echo "<script>alert('Value Updated');</script>";
    echo '<script>window.location="usr_commision.php"</script>';
    } else {
        echo "No rows updated. Please check the user ID.";
    }

    // Close the statement and connection
    $stmt->close();
    $con->close();



}
?>
