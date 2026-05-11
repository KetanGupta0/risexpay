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
  <h1 class="h3 mb-2 text-gray-800 text-center">Manage Status</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
          <?php
              $sql=mysqli_query($con,"select * from newusr");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
              
              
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


    <?php
$query = "
    SELECT * from newusr ORDER BY add_date desc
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
              <th>User panel status</th>
              <th>Payin</th>
              <th>Payout</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
            
            $status = $row['status'];
            $buttonText = $status === 'active' ? 'Activate' : 'Deactivate';
            $buttonClass = $status === 'active' ? 'badge-success' : 'badge-danger';
            
            // Determine payin_status button properties
            $payinStatus = $row['payin_status'];
            $payinButtonText = $payinStatus == 'active' ? 'Activate' : 'Deactivate';
            $payinButtonClass = $payinStatus == 'active' ? 'badge-success' : 'badge-danger';
    
            // Determine payout_status button properties
            $payoutStatus = $row['payout_status'];
            $payoutButtonText = $payoutStatus == 'active' ? 'Activate' : 'Deactivate';
            $payoutButtonClass = $payoutStatus == 'active' ? 'badge-success' : 'badge-danger';
            
           
            
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['usr_id']; ?></td>
              <td><?= $row['uname']; ?></td>

                <td>
                    <form id="form-<?= $row['id'] ?>" onsubmit="return false;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="status" value="<?= $status === 'active' ? 'deactivate' : 'active' ?>">
                        <button type="button" class="badge <?= $buttonClass ?>" onclick="updateStatus('<?= $row['id'] ?>', this)">
                            <?= $buttonText ?>
                        </button>
                    </form>
                </td>

        
                <td>
                   <form id="form_payin-<?= $row['id'] ?>" onsubmit="return false;">
                       <input type="hidden" name="id" value="<?= $row['id'] ?>">
                       <input type="hidden" name="status" value="<?= $payinStatus === 'active' ? 'deactivate' : 'active' ?>">
                       <button type="button" class="badge <?= $payinButtonClass ?>" onclick="updateStatus_payin('<?= $row['id'] ?>', this)">
                           <?= $payinButtonText ?>
                       </button>
                   </form>
                </td>
                
        
        
                <td>
                    <form id="form_payout-<?= $row['id'] ?>" onsubmit="return false;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="status" value="<?= $payoutStatus === 'active' ? 'deactivate' : 'active' ?>">
                        <button type="button" class="badge <?= $payoutButtonClass ?>" onclick="updateStatus_payout('<?= $row['id'] ?>', this)">
                            <?= $payoutButtonText ?>
                        </button>
                    </form>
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
    function updateStatus(id, button) {
        // Get the form element using its ID
        var form = document.getElementById('form-' + id);

        // Create a FormData object to retrieve the form data
        var formData = new FormData(form);

        // Send the AJAX request
        fetch('update_status.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Account Updated Successfully.');
                
                // Update the status and button attributes
                var currentStatus = formData.get('status');
                var newStatus = currentStatus === 'active' ? 'deactivate' : 'active';
                var newButtonText = currentStatus === 'active' ? 'Activate' : 'Deactivate';
                var newButtonClass = currentStatus === 'active' ? 'badge-success' : 'badge-danger';

                // Update the form input value and button text/class
                form.querySelector('input[name="status"]').value = newStatus;
                button.innerText = newButtonText;
                button.className = 'badge ' + newButtonClass;
            } else {
                alert('Error updating account.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    
     function updateStatus_payin(id, button) {
        // Get the form element using its ID
        var form_payin = document.getElementById('form_payin-' + id);

        // Create a FormData object to retrieve the form data
        var formData = new FormData(form_payin);

        // Send the AJAX request
        fetch('update_payin_status.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Account Updated Successfully.');
                
                // Update the status and button attributes
                var currentStatus = formData.get('status');
                var newStatus = currentStatus === 'active' ? 'deactivate' : 'active';
                var newButtonText = currentStatus === 'active' ? 'Activate' : 'Deactivate';
                var newButtonClass = currentStatus === 'active' ? 'badge-success' : 'badge-danger';

                // Update the form input value and button text/class
                form_payin.querySelector('input[name="status"]').value = newStatus;
                button.innerText = newButtonText;
                button.className = 'badge ' + newButtonClass;
            } else {
                alert('Error updating account.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    
     
     function updateStatus_payout(id, button) {
        // Get the form element using its ID
        var form_payout = document.getElementById('form_payout-' + id);

        // Create a FormData object to retrieve the form data
        var formData = new FormData(form_payout);

        // Send the AJAX request
        fetch('update_payout_status.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Account Updated Successfully.');
                
                // Update the status and button attributes
                var currentStatus = formData.get('status');
                var newStatus = currentStatus === 'active' ? 'deactivate' : 'active';
                var newButtonText = currentStatus === 'active' ? 'Activate' : 'Deactivate';
                var newButtonClass = currentStatus === 'active' ? 'badge-success' : 'badge-danger';

                // Update the form input value and button text/class
                form_payout.querySelector('input[name="status"]').value = newStatus;
                button.innerText = newButtonText;
                button.className = 'badge ' + newButtonClass;
            } else {
                alert('Error updating account.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    
 
    
    
</script>