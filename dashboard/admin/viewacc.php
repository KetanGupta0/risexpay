<?php
include('header.php');
?>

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
    
    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">View/Add Accounts</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
          <?php
              $sql=mysqli_query($con,"select * from admin_account");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary">
                <a href="#" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus"></i> Add New Account
                </a>
            </h6>
  </div>
  <div class="col-md-6 text-right">
     <h6 class="m-0 font-weight-bold text-info">Total Accounts: <?= $a; ?></h6>
  </div>
</div>

    </div>
    
<?php
$query = "
    SELECT * FROM admin_account ORDER BY added_At DESC
";

$stmt = $con->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="card-body">
  <div class="table-responsive">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
      
      <thead>
        <tr>
          <th>#</th>
          <th>Created</th>
          <th>Account Name</th>
          <th>Account Number</th>
          <th>Bank Name</th>
          <th>IFSC</th>
          <th>QR Code</th>   <!-- ✅ New Column -->
          <th>Status</th>
          <th>Settlement</th>
        </tr>
      </thead>

      <tbody>
        <?php 
        $serial = 1;
        while($row = $result->fetch_assoc()) { 
        ?>
        <tr>

          <td><?= $serial++; ?></td>
          <td><?= $row['added_At']; ?></td>
          <td><?= $row['accname']; ?></td>
          <td><?= $row['accno']; ?></td>
          <td><?= $row['bank_name']; ?></td>
          <td><?= $row['ifsc']; ?></td>

          <!-- ✅ QR Code Display -->
         <td class="text-center align-middle">

  <?php if (!empty($row['qr_code'])) { ?>

    <div class="d-flex flex-column align-items-center gap-1">

      <!-- QR Image -->
      <a href="uploads/qr/<?= htmlspecialchars($row['qr_code']); ?>" target="_blank">
        <img src="uploads/qr/<?= htmlspecialchars($row['qr_code']); ?>"
             style="width:70px;height:70px;object-fit:contain;
                    border:1px solid #ccc;padding:4px;border-radius:6px;">
      </a>

      <!-- Edit button -->
      <button
        class="btn btn-sm btn-outline-primary px-2 py-0"
        style="font-size:12px;"
        data-bs-toggle="modal"
        data-bs-target="#editQrModal"
        data-accno="<?= htmlspecialchars($row['accno']); ?>"
        title="Edit QR">
        ✏️ Edit
      </button>

    </div>

  <?php } else { ?>

    <button
      class="btn btn-sm btn-outline-danger"
      data-bs-toggle="modal"
      data-bs-target="#editQrModal"
      data-accno="<?= htmlspecialchars($row['accno']); ?>">
      ✏️ Upload QR
    </button>

  <?php } ?>

</td>


          <td>
            <?php
            $status = $row['status'];
            ?>
            <label class="switch">
              <input type="checkbox" class="status-toggle" data-id="<?= $row['id']; ?>" <?= ($status == 'Active') ? 'checked' : ''; ?>>
              <span class="slider"></span>
            </label>
          </td>
          

          <td>
            <a href="settlement_wallet.php?accno=<?= urlencode($row['accno']); ?>" class="btn btn-info btn-sm">Settlement</a>
          </td>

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


<div class="modal fade" id="editQrModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Update QR Code</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="accno" id="qr_accno">

        <div class="mb-3">
          <label class="form-label">Upload New QR Image</label>
          <input type="file" name="qr_code" class="form-control" accept="image/*" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="update_qr" class="btn btn-primary">
          Update
        </button>
      </div>

    </form>
  </div>
</div>

<script>
const editQrModal = document.getElementById('editQrModal');
editQrModal.addEventListener('show.bs.modal', function (event) {
  const button = event.relatedTarget;
  const accno = button.getAttribute('data-accno');
  document.getElementById('qr_accno').value = accno;
});
</script>
<!-- Footer -->
<?php include'footer.php' ?>

<script>
    function toggleVisibility(inputId, icon) {
        var input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>



<!-- Add user Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New Accounts</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- IMPORTANT: enctype added -->
                <form action="" method="post" enctype="multipart/form-data" class="form-box" style="margin-top: 20px;">
                    
                    <div class="form-group">
                        <input class="form-control" type="number" name="accno" placeholder="Enter Account Number" required>
                    </div>

                    <div class="form-group">
                        <input class="form-control" type="text" name="accname" placeholder="Enter Account Name" required>
                    </div>

                    <div class="form-group">
                        <input type="text" name="bname" placeholder="Enter Bank Name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <input type="text" name="ifsc" class="form-control" placeholder="Enter IFSC Code" required>
                    </div>

                    <!-- New QR Code Upload Field -->
                    <div class="form-group">
                        <label>Upload QR Code</label>
                        <input type="file" name="qr_code" class="form-control" accept="image/*" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <input type="submit" name="add" value="Add Account" class="btn btn-default btn-primary">
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>



<?php
include 'connection.php';

if (isset($_POST['add'])) {

    $accno = $_POST['accno'];
    $bname = $_POST['bname'];
    $ifsc = $_POST['ifsc'];
    $accname = $_POST['accname'];

    $status = 'Deactive';

    date_default_timezone_set('Asia/Kolkata');
    $current_date = date('Y-m-d H:i:s');

    // 1. Check if account exists
    $check_query = "SELECT * FROM admin_account WHERE accno = ?";
    $check_stmt = $con->prepare($check_query);
    $check_stmt->bind_param("s", $accno);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo "<script>alert('This Account Number already exists.');</script>";
    } else {

        // 2. Handle QR Upload
        $qr_name = $_FILES['qr_code']['name'];
        $qr_tmp = $_FILES['qr_code']['tmp_name'];

        // Create folder if not exists
        if (!is_dir("uploads/qr")) {
            mkdir("uploads/qr", 0777, true);
        }

        // Unique name
        $new_qr_name = time() . "_" . basename($qr_name);
        $qr_path = "uploads/qr/" . $new_qr_name;

        // Upload file
        move_uploaded_file($qr_tmp, $qr_path);

        // 3. Insert into DB including qr_code column
        $query = "INSERT INTO admin_account (added_At, accno, accname, bank_name, ifsc, qr_code, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($query);
        $stmt->bind_param("sssssss", $current_date, $accno, $accname, $bname, $ifsc, $new_qr_name, $status);
        $stmt->execute();

        echo "<script>alert('Account Added');</script>";
        echo '<script>window.location="viewacc.php"</script>';
    }
}
?>

    
    <script>
     document.querySelectorAll('.status-toggle').forEach(item => {
    item.addEventListener('change', function() {
        let status = this.checked ? 'Active' : 'Deactive';
        let id = this.getAttribute('data-id');

        // Send AJAX request to update the status in the database
        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_status_accn.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status == 200) {
                alert('Status updated to ' + status);

                // Auto-refresh the page after successful update
                location.reload();  // Refresh the page to reflect the updated status
            }
        };
        xhr.send('id=' + id + '&status=' + status);
    });
});

    </script>
    
    
    <?php
if (isset($_POST['update_qr'])) {

    $accno = $_POST['accno'];
    $qr_file = $_FILES['qr_code'];

    if (!empty($qr_file['name'])) {

        $qr_name = $qr_file['name'];
        $qr_tmp  = $qr_file['tmp_name'];

        // Unique name
        $new_qr_name = time() . "_" . basename($qr_name);
        $qr_path = "uploads/qr/" . $new_qr_name;

        if (move_uploaded_file($qr_tmp, $qr_path)) {

            $stmt = $con->prepare(
              "UPDATE admin_account SET qr_code = ? WHERE accno = ?"
            );
            $stmt->bind_param("ss", $new_qr_name, $accno);
            $stmt->execute();
            $stmt->close();

            echo "<script>alert('QR updated successfully');</script>";
             echo '<script>window.location="viewacc.php"</script>';
        } else {
            echo "<script>alert('QR upload failed');</script>";
             echo '<script>window.location="viewacc.php"</script>';
        }
    }
}
?>