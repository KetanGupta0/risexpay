<?php include'header.php' ?>

<style>
    input[type="password"] {
        width: 200px; /* Adjust width as needed 
    }

    i.fas {
        cursor: pointer;
        margin-left: 10px;
        color: #007bff; /* Adjust color as needed */
    }
    
    .switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: #4CAF50;
}

input:checked + .slider:before {
    transform: translateX(26px);
}

</style>


      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">Settlement Bank Accounts</div>
                 <div class="p-3">
                     
                      <a href="#" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus"></i> Add New Bank Account
                </a>
                
                  <?php
  session_start();
$user_id = $_SESSION['id'];

$query = "(
    SELECT id,usr_id, bank_name, accn AS account_number, ifcs AS ifsc_code, createAt AS created_at,accn_status AS status
    FROM kyc_details 
    WHERE usr_id = ?
) 
UNION
(
    SELECT id,usr_id, bank_name, accno AS account_number, ifsc AS ifsc_code, added_At AS created_at,status AS status
    FROM manual_settl_accn_usr 
    WHERE usr_id = ?
    ORDER BY created_at DESC
)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
    ?>
    
     <div class="table-responsive pt-3">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>#</th>
              <th>Created</th>
              <th>Account Number</th>
              <th>Bank Name</th>
              <th>IFSC</th>
              <th>Status</th>
              <th>Transaction</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
            
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['created_at']; ?></td>
              <td><?= $row['account_number']; ?></td>
              <td><?= $row['bank_name']; ?></td>
              <td><?= $row['ifsc_code']; ?></td>
             <td>
                <?php
                $status = $row['status']; // Fetch the status from the database (Active or Deactive)
                ?>
                <label class="switch">
                    <input type="checkbox" class="status-toggle" data-usr-id="<?= $row['usr_id']; ?>" data-id="<?= $row['id']; ?>" <?= ($status == 'Active') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
            </td>

             <td>
                    <a href="view_accn_details_page.php?accno=<?= urlencode($row['account_number']); ?>" class="btn btn-info btn-sm">Transaction</a>
            </td>

            </tr>
            <?php } ?>
            
          </tbody>
        </table>
        </div>
        
            
                 </div>
                
            </div>
            
        </div>
        
<?php include'footer.php' ?>

<!-- Add user Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
          
           <div class="modal-body">
                 <small class="text-danger">A deduction of ₹5 will be applied for each account verification.</small>
    <form action="" method="post" class="form-box" style="margin-top: 20px;">
        
          <input class="form-control" type="hidden" id="uid" name="uid" value="<?php echo $_SESSION['id'];  ?>" required>
          
        <div class="form-group">
            <input class="form-control" type="number" id="accno" name="accno" placeholder="Enter Account Number" required>
        </div>
        <div class="form-group">
            <input type="text" id="bname" name="bname" placeholder="Enter Bank Name" class="form-control" required>
        </div>
        <div class="form-group">
            <input type="text" id="ifsc" name="ifsc" class="form-control" placeholder="Enter IFSC Code" required>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <input type="submit" name="add" value="Add Account" class="btn btn-default btn-primary" id="add-btn">
        </div>
    </form>
</div>
        </div>
    </div>
</div>




    <?php
    include 'connection.php';
    session_start();
    
  if (isset($_POST['add'])) {
    $user_id = $_SESSION['id'];
    $user_mid = $_SESSION['mid'];

    $accno = $_POST['accno'];
    $bname = $_POST['bname'];
    $ifsc = $_POST['ifsc'];
    $status = 'Deactive';
    
    // Set the timezone to Asia/Kolkata
    date_default_timezone_set('Asia/Kolkata');
    // Get the current date and time
    $current_date = date('Y-m-d H:i:s');
    
    // Modify the query to check for accno and usr_id
    $check_query = "SELECT * FROM manual_settl_accn_usr WHERE accno = ? AND usr_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ss", $accno, $user_id); // Bind accno and usr_id
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo "<script>alert('This Account Number already exists for the current user.');</script>";
    } else {
        $query = "INSERT INTO manual_settl_accn_usr(usr_id, mid, added_At, accno, bank_name, ifsc, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssss", $user_id, $user_mid, $current_date, $accno, $bname, $ifsc, $status);
        $stmt->execute();

        echo "<script>alert('Account Added');</script>";
        echo '<script>window.location="manual_settlement.php"</script>';
    }
}


    ?>
    
    
     <script>
    document.querySelectorAll('.status-toggle').forEach(item => {
    item.addEventListener('change', function() {
        // Get values from data attributes
        let status = this.checked ? 'Active' : 'Deactive';
        let usrId = this.getAttribute('data-usr-id'); // User ID
        let id = this.getAttribute('data-id');       // Row ID

        // Send AJAX request to update the status in the database
        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_status_accn.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status == 200) {
                // Provide feedback to the user
                alert(xhr.responseText);

                // Optional: Refresh the page to reflect changes
                location.reload();
            } else {
                alert('Error updating status. Please try again.');
            }
        };
        xhr.onerror = function() {
            alert('Request failed. Please check your connection.');
        };

        // Include both usr_id and id in the request payload
        xhr.send(`usr_id=${usrId}&id=${id}&status=${status}`);
    });
});

    </script>
    
    