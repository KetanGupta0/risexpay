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

<?php
include('connection.php');

if (isset($_GET['usr_id'])) {
    $usr_id = $_GET['usr_id'];

    $query = "
        SELECT DATE(date_at) as	date_at, SUM(amount) AS total_amount
        FROM bharatpayments
        WHERE usr_id = ? AND settlement = 0 AND status = 'SUCCESS'
        GROUP BY DATE(date_at)
        ORDER BY date_at DESC
    ";

    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $usr_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }

    $stmt->close();
} else {
    echo "<p>No userid provided.</p>";
}
?>




    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
   
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary"> <a href="unclaimed_payin.php" class='btn btn-info'> Go back </a>
            </h6>
  </div>
  <div class="col-md-6 text-right">
  </div>
</div>

    </div>



<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>date_at	</th>
                    <th>Amount</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
       <tbody>
<?php if (!empty($transactions)): ?>
    <?php foreach ($transactions as $index => $transaction): ?>
        <tr>
            <td><?= $index + 1; ?></td>
            <td><?= htmlspecialchars($transaction['date_at']); ?></td>
            <td><?= number_format($transaction['total_amount'], 2); ?></td>
            <td>
       <form method="post" action="settle_payin.php" id="settleForm<?= $index; ?>" onsubmit="return confirmSettle();">
    <input type="hidden" name="usr_id" value="<?= $usr_id; ?>">
    <input type="hidden" name="txn_date" value="<?= $transaction['date_at']; ?>">
    <button type="submit" class="btn btn-primary settle-btn" id="settleBtn<?= $index; ?>">Settle</button>
    </form>
    
    <script>
    function confirmSettle() {
        return confirm("Are you sure you want to settle this transaction?");
    }
    
    document.addEventListener("DOMContentLoaded", function () {
        const button = document.getElementById("settleBtn<?= $index; ?>");
        const txnDate = "<?= $transaction['txn_date']; ?>"; // assuming format is YYYY-MM-DD
    
        const now = new Date();
        const today = now.toISOString().split('T')[0];
    
        // Enable only if current date is greater than transaction date
        if (today <= txnDate) {
            button.disabled = true;
        } else {
            button.disabled = false;
        }
    });
    </script>


            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="3" class="text-center">No transactions found for this account.</td>
    </tr>
<?php endif; ?>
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

