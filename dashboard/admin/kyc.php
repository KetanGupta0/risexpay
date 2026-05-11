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
</style>
    
    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">KYC Details</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
        
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary">
            </h6>
  </div>
  <div class="col-md-6 text-right">
     <h6 class="m-0 font-weight-bold text-info">Total User: <?= $a; ?></h6>
  </div>
</div>

    </div>
    <div class="card-body">
        
        <?php
// Function to check file existence in multiple directories
function getFilePath($filename) {
    $paths = [
        "../user/uploads/$filename"
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path; // Return the first valid path
        }
    }
    return "path/to/placeholder.jpg"; // Fallback to a placeholder if not found
}
?>


        <?php
$sql = mysqli_query($con, "SELECT * FROM kyc_details WHERE status != 'Reject' ORDER BY createAt DESC");
$count = mysqli_num_rows($sql);
$a = $count;
?>

<div class="table-responsive">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Serial</th>
                <th>Create At</th>
                <th>Client Name</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Business Type</th>
                <th>Business Deatils</th>
                <th>Account Number</th>
                <th>IFSC</th>
                <th>Account Holder Name</th>
                <th>Bank Name</th>
                <th>Branch</th>
                <th>Aadhaar Card</th>
                <!--<th>Aadhaar Back</th>-->
                 <th>Pancard</th>
                <th>Registration Document</th>
                <th>Cancelled Cheque</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $serial = 1;
            while($row = $sql->fetch_assoc()){ 
            ?>
            <tr>
                <td><?= $serial++; ?></td>
                <td><?= $row['createAt']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['mobile']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['btype']; ?></td>
                <td><?= $row['bdetails']; ?></td>
                <td><?= $row['accn']; ?></td>
                <td><?= $row['ifcs']; ?></td>
                <td><?= $row['acc_hold_name']; ?></td>
                <td><?= $row['bank_name']; ?></td>
                <td><?= $row['branch']; ?></td>
                <td>
                    <?php
                    $filePath = getFilePath($row['aafront']);
                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    ?>
                    <a href="<?= htmlspecialchars($filePath); ?>" target="_blank" class="image-popup">
                        <?php if ($ext === 'pdf'): ?>
                            <i class="fas fa-file-pdf" style="font-size:40px;color:#e63946;"></i>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($filePath); ?>" width="50" height="50" alt="Aadhaar Front">
                        <?php endif; ?>
                    </a>
                </td>

                <td>
                    <?php
                    $panFile = getFilePath($row['pan_card']);
                    $ext = strtolower(pathinfo($panFile, PATHINFO_EXTENSION));
                    ?>
                    <a href="<?= htmlspecialchars($panFile); ?>" target="_blank" class="image-popup">
                        <?php if ($ext === 'pdf'): ?>
                            <i class="fas fa-file-pdf" style="font-size:40px;color:#e63946;"></i>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($panFile); ?>" width="50" height="50" alt="PAN Card">
                        <?php endif; ?>
                    </a>
                </td>
                
                <td>
                    <?php
                    $regFile = getFilePath($row['reg_doc']);
                    $ext = strtolower(pathinfo($regFile, PATHINFO_EXTENSION));
                    ?>
                    <a href="<?= htmlspecialchars($regFile); ?>" target="_blank" class="image-popup">
                        <?php if ($ext === 'pdf'): ?>
                            <i class="fas fa-file-pdf" style="font-size:40px;color:#e63946;"></i>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($regFile); ?>" width="50" height="50" alt="Registration Document">
                        <?php endif; ?>
                    </a>
                </td>
                
                <td>
                    <?php
                    $cancelFile = getFilePath($row['cancel_check']);
                    $ext = strtolower(pathinfo($cancelFile, PATHINFO_EXTENSION));
                    ?>
                    <a href="<?= htmlspecialchars($cancelFile); ?>" target="_blank" class="image-popup">
                        <?php if ($ext === 'pdf'): ?>
                            <i class="fas fa-file-pdf" style="font-size:40px;color:#e63946;"></i>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($cancelFile); ?>" width="50" height="50" alt="Cancelled Cheque">
                        <?php endif; ?>
                    </a>
                </td>

                       <td>
            <?php if ($row['status'] == 'Pending') { ?>
                <button class="btn btn-success btn-sm" onclick="updateStatus(<?= $row['usr_id']; ?>, 'Accept')">Accept</button>
                <button class="btn btn-danger btn-sm" onclick="updateStatus(<?= $row['usr_id']; ?>, 'Reject')">Reject</button>
            <?php } else { ?>
                <?php if ($row['status'] == 'Accept') { ?>
                    <span class="badge badge-success"><?= $row['status']; ?></span>
                <?php } elseif ($row['status'] == 'Reject') { ?>
                    <span class="badge badge-danger"><?= $row['status']; ?></span>
                <?php } ?>
            <?php } ?>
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



<!-- Footer -->
<?php include'footer.php' ?>

<script>
    function updateStatus(id, newStatus) {
    if (confirm("Are you sure you want to " + newStatus.toLowerCase() + " this request?")) {
        // Make an AJAX request to update the status in the database
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "update_kyc.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Refresh the page or update the status in the table
                location.reload(); // You can also update the row dynamically instead of reloading the page
            }
        };
        xhr.send("id=" + id + "&status=" + newStatus);
    }
}

</script>