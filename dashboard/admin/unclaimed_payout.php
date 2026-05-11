<?php
include('header.php');
?>

    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">Unclamied Payout</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        

 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary">
            </h6>
  </div>
  <div class="col-md-6 text-right">
     <!--<h6 class="m-0 font-weight-bold text-info">Total User: <?= $a; ?></h6>-->
  </div>
</div>

    </div>


<?php
// SQL query to fetch users with unclaimed amounts greater than 0
$query = " SELECT  * from manual_settle_acn_txn where (status='Processing' or status='SUCCESS') order by txn_date desc";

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
                    <th>TXN Date</th>
                    <th>TXN ID</th>
                    <th>Client Name</th>
                    <th>Unclaimed Amount</th>
                    <th>Bank name</th>
                    <th>Account Number</th>
                    <th>IFCS</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php 
                $serial = 1;
                while($row = $result->fetch_assoc()){ 
                    $usr_id = $row['id'];
                     $additional_value = 1 + (isset($row['commission']) && $row['commission'] ? $row['commission'] : 0.0062); // Default 0.0062
                $actual_amount = $row['amount'] / $additional_value;
                ?>
                <tr>
                    <td><?= $serial++; ?></td>
                    <td><?= $row['txn_date']; ?></td>
                    <td><?= $row['txn_id']; ?></td>
                    <td><?= $row['uname']; ?></td>
                    <td><?= $actual_amount ?></td>
                    <td><?= $row['bank_name']; ?></td>
                    <td><?= $row['accn']; ?></td>
                    <td><?= $row['ifcs']; ?></td>
                    <td>
                    <?php if ($row['status'] == 'Processing'): ?>
                        <!-- Show Accept and Reject buttons if status is 'Processing' -->
                       <div class="btn-group" role="group">
                            <button class="btn btn-success accept-btn" data-id="<?= $row['txn_id']; ?>" title="Accept">
                                <i class="fa fa-check"></i>
                            </button>
                            <button class="btn btn-danger reject-btn" data-id="<?= $row['txn_id']; ?>" title="Reject">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>

                   <?php else: ?>
                    <!-- Add badge classes based on status -->
                    <?php if ($row['status'] === 'SUCCESS'): ?>
                        <span class="badge badge-success">Approved</span>
                    <?php elseif ($row['status'] === 'Failed'): ?>
                        <span class="badge badge-danger">Declined</span>
                    <?php else: ?>
                        <span><?= $row['status']; ?></span>
                    <?php endif; ?>
                    <?php endif; ?>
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
    $(document).ready(function() {
        // Handle Accept button click
        $('.accept-btn').on('click', function() {
            var txnId = $(this).data('id'); // Get txn_id from data-id attribute
            
            // Show confirmation dialog
            if (confirm('Are you sure you want to mark this transaction as SUCCESS?')) {
                // Send AJAX request to update the status to 'SUCCESS'
                $.ajax({
                    url: 'update_unclaimed_payout_status.php', // PHP file to handle the update
                    type: 'POST',
                    dataType: 'json', // Expect JSON response
                    data: { txn_id: txnId, status: 'SUCCESS' },
                    success: function(response) {
                        if (response.success) {
                            alert('Transaction marked as SUCCESS.');
                            location.reload(); // Reload the page to reflect changes
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred: ' + error);
                    }
                });
            }
        });

        // Handle Reject button click
        $('.reject-btn').on('click', function() {
            var txnId = $(this).data('id'); // Get txn_id from data-id attribute
            
            // Show confirmation dialog
            if (confirm('Are you sure you want to mark this transaction as FAILED?')) {
                // Send AJAX request to update the status to 'FAILED'
                $.ajax({
                    url: 'update_unclaimed_payout_status.php', // PHP file to handle the update
                    type: 'POST',
                    dataType: 'json', // Expect JSON response
                    data: { txn_id: txnId, status: 'FAILED' },
                    success: function(response) {
                        if (response.success) {
                            alert('Transaction marked as FAILED.');
                            location.reload(); // Reload the page to reflect changes
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred: ' + error);
                    }
                });
            }
        });
    });
</script>


