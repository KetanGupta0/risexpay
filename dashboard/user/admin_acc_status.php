<?php include'header.php' ?>

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
             <?php
include('connection.php');
$user_id = $_SESSION['id'];

$query = "
    SELECT aa.*, COALESCE(SUM(CASE WHEN aat.status = 'SUCCESS' THEN aat.amt ELSE 0 END), 0) AS total_amount
    FROM admin_account aa
    INNER JOIN admin_account_txn aat 
    ON aa.accno = aat.accno 
    WHERE aat.usr_id = ? 
    GROUP BY aa.accno
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

      
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
    <div>
       All Admin Accounts
    </div>
</div>

        <div class="card-body">
          
          <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Creates At</th>
                  <th>Account Number</th>
                  <th>Bank Name</th>
                  <th>IFSC</th>
                  <th>Total Credit</th>
                  <th>Status</th>
                  
                  
                  
                </tr>
              </thead>
              <tbody>
                <?php
                $serial = 1;
                while($row=$result->fetch_assoc()){ ?>
                
                <tr>
                  <td><?= $serial++; ?></td>
                  <td><?= $row['added_At']; ?></td>
                  <td>
                    <button href="" class="badge badge-info" data-toggle="modal" data-target="#creditAccountModal" data-creditaccount="<?= $row['accno']; ?>">
                    <?= $row['accno']; ?>
                    </button>
                  </td>
                  <td><?= $row['bank_name']; ?></td>
                  <td><?= $row['ifsc']; ?></td>
                  <td><?= number_format($row['total_amount'], 2) ?></td>
                  <td>
                    <?php
                    if ($row['status'] === 'Active') {
                    echo '<span class="badge badge-success text-white">Active</span>';
                    } else {
                         echo '<span class="badge badge-danger text-white">Deactive</span>';
                    }
                    ?>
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


    
<!-- Modal -->
<div class="modal fade" id="creditAccountModal" tabindex="-1" role="dialog" aria-labelledby="creditAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style=" max-width: 800px;">
    <div class="modal-content">
      <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Credit Account Details</h5>
            </div>
      <div class="modal-body" style="max-height: 450px; overflow-y: auto;"> 
        <!-- Show here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<script>
$(document).ready(function() {
  $('#creditAccountModal').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var creditAccount = button.data('creditaccount'); // Extract info from data-* attributes

    var modal = $(this);
    var userId = <?= json_encode($_SESSION['id']); ?>;

    // Debug: Log values
    console.log('User ID:', userId);
    console.log('Credit Account:', creditAccount);

    // Use AJAX to fetch the credit account details
    $.ajax({
      url: 'admin_txn_status_primary.php',
      method: 'POST',
      data: { user_id: userId, creditaccount: creditAccount },
      success: function(response) {
        console.log('Response:', response); // Debug the response
        modal.find('.modal-body').html(response);
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error); // Debug errors
        modal.find('.modal-body').html('<p>Error loading data. Please try again.</p>');
      }
    });
  });
});

</script>
