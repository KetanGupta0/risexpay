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
  <h1 class="h3 mb-2 text-gray-800 text-center">View/Add Tokens</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
          <?php
              $sql=mysqli_query($con,"select * from paytm_token");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary">
                <a href="#" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus"></i> Add New Token
                </a>
                <a href="https://brainviewitpayin.site/auth/index" target="_blank">Paytm Add</a>
            </h6>
  </div>
  <div class="col-md-6 text-right">
     <h6 class="m-0 font-weight-bold text-info">Total Token: <?= $a; ?></h6>
  </div>
</div>

    </div>
    

    <?php
$query = "
    SELECT * from paytm_token ORDER BY added_At desc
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
              <th>#</th>
               <th>Created</th>
              <th>Tokens</th>
              <th>Id/pwd</th>
              <th>User_name</th>
              <th>Status</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
            
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['added_At']; ?></td>
              <td><?= $row['token']; ?></td>
              <td><?= $row['id_pwd']; ?></td>
              <td><?= $row['usr_name']; ?></td>
             <td>
                <?php
                $status = $row['status']; // Fetch the status from the database (Active or Deactive)
                ?>
                <label class="switch">
                    <input type="checkbox" class="status-toggle" data-id="<?= $row['id']; ?>" <?= ($status == 'Active') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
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



<!-- Add user Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New Token</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" class="form-box" style="margin-top: 20px;">
                    <div class="form-group">
                            <input type="text" name="tname" placeholder="Enter Token" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                            <input type="text" name="uname" placeholder="Enter User Name" class="form-control" required>
                    </div>
                    
                     <div class="form-group">
                            <input type="number" name="idpwd" placeholder="Enter Id/pwd" class="form-control" required>
                    </div>
                    
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit" name="add" value="Add Tokes" class="btn btn-default btn-primary">
                  </div>
                </form>
            </div>
        </div>
    </div>
</div>





    <?php
    include 'connection.php';

    if (isset($_POST['add'])) {
        $tname = $_POST['tname'];
        $uname = $_POST['uname'];
        $idpwd = $_POST['idpwd'];
        $status = 'Deactive';
        // Set the timezone to Asia/Kolkata
        date_default_timezone_set('Asia/Kolkata');
        // Get the current date and time
        $current_date = date('Y-m-d H:i:s');
        

        $check_query = "SELECT * FROM paytm_token WHERE token = ?";
        $check_stmt = $con->prepare($check_query);
        $check_stmt->bind_param("s", $tname);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            echo "<script>alert('This Token already exists.');</script>";
        } else {
            $query = "INSERT INTO paytm_token(added_At, token,	id_pwd, usr_name, status) VALUES (?, ?, ?,?,?)";
            $stmt = $con->prepare($query);
            $stmt->bind_param("sssss", $current_date,$tname,$idpwd, $uname, $status);
            $stmt->execute();
   
            echo "<script>alert('Token Added');</script>";
            echo '<script>window.location="paytm_token.php"</script>';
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
        xhr.open('POST', 'update_status_token.php', true);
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