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
  <h1 class="h3 mb-2 text-gray-800 text-center">Unclamied Payin</h1>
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
     <!--<h6 class="m-0 font-weight-bold text-info">Total User: <?= $a; ?></h6>-->
  </div>
</div>

    </div>


<?php
// SQL query to fetch users with unclaimed amounts greater than 0
$query = "
    SELECT newusr.*, 
           (
              -- Sum from bharatpayments table
                (SELECT IFNULL(SUM(amount), 0) 
                 FROM bharatpayments 
                 WHERE usr_id = newusr.id AND settlement = 0 AND status = 'SUCCESS')
              
                +
                -- Sum from sabpaisa table
                (SELECT IFNULL(SUM(amt), 0) 
                 FROM sabpaisa 
                 WHERE usr_id = newusr.id AND claim = 0 AND status = 'SUCCESS')
                
                
           ) AS unclaimed_amount 
    FROM newusr 
    HAVING unclaimed_amount > 0
    ORDER BY unclaimed_amount DESC, add_date DESC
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
                    <th>Mobile No.</th>
                    <th>Client Name</th>
                    <th>Unclaimed Amount</th>
                    <th>Breakup</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php 
                $serial = 1;
                while($row = $result->fetch_assoc()){ 
                    $usr_id = $row['id'];
                ?>
                <tr>
                    <td><?= $serial++; ?></td>
                    <td><?= $row['phone']; ?></td>
                    <td><?= $row['uname']; ?></td>
                    <td><?= $row['unclaimed_amount'] !== null ? $row['unclaimed_amount'] : 0 ?></td>
                    
                    
                    <!--<td>-->
                    <!--    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#confirmModal" onclick="setUserId(<?= $usr_id; ?>)">Settle</button>-->
                    <!--</td>-->
                    
                    <td>
                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#breakupModal" onclick="showBreakup(<?= $usr_id; ?>)">Breakup</button>
                    </td>
                    <!--<td>-->
                    <!--    <form method="post" action="settle_payin.php" id="settleForm<?= $usr_id; ?>">-->
                    <!--        <input type="hidden" name="usr_id" value="<?= $usr_id; ?>">-->
                    <!--        <button type="button" class="btn btn-primary" onclick="confirmSettlement(<?= $usr_id; ?>)">Settle</button>-->
                    <!--    </form>-->
                    <!--</td>-->
                    
                        <td>
                           <a href="settle_payin_page.php?usr_id=<?= urlencode($row['id']); ?>" class="btn btn-info btn-sm">Settlement</a>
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

<!-- Breakup Modal -->
<div class="modal fade" id="breakupModal" tabindex="-1" role="dialog" aria-labelledby="breakupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="breakupModalLabel">Unclaimed Amount Breakdown</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="breakupContent" style="height:400px;">
                <!-- Dynamic content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function showBreakup(usr_id) {
    $.ajax({
        url: 'fetch_breakup_payin.php',
        type: 'POST',
        data: { usr_id: usr_id },
        success: function(response) {
            $('#breakupContent').html(response);
        }
    });
}
</script>



<script>
function confirmSettlement(usr_id) {
    // Show a confirmation dialog
    const userConfirmed = confirm("Are you sure you want to settle this payment?");
    
    if (userConfirmed) {
        // If user clicks 'Yes', submit the form
        document.getElementById('settleForm' + usr_id).submit();
    }
}
</script>



<!-- Confirmation Modal -->
<!--<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog" role="document">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title" id="confirmModalLabel">Confirm Action</h5>-->
<!--                <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--                    <span aria-hidden="true">&times;</span>-->
<!--                </button>-->
<!--            </div>-->
<!--            <div class="modal-body">-->
<!--                Are you sure you want to settle this amount?-->
<!--            </div>-->
<!--            <div class="modal-footer">-->
<!--                <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>-->
<!--                <button type="button" class="btn btn-primary" id="confirmYesButton">Yes</button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!-- JavaScript to Handle Modal Actions -->
<!--<script>-->
<!--    let userIdToSettle = null;-->

<!--    function setUserId(userId) {-->
<!--        userIdToSettle = userId;-->
<!--    }-->

<!--    document.getElementById('confirmYesButton').addEventListener('click', function () {-->
<!--        if (userIdToSettle !== null) {-->
<!--            window.location.href = 'settle_payin.php?usr_id=' + userIdToSettle;-->
<!--        }-->
<!--    });-->
<!--</script>-->


