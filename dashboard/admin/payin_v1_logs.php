<?php
include('header.php');
?>

<style>
  .table {
    margin-top: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 100%;
    min-width: 600px; /* ensures table doesn't collapse too small */
  }

  .table th, .table td {
    text-align: center;
    vertical-align: middle;
    white-space: nowrap; /* keep cell contents on one line */
  }

  .table-hover tbody tr:hover {
    background-color: #f5f5f5;
    cursor: pointer;
  }

  .table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,.05);
  }

  .thead-dark th {
    background-color: #343a40;
    color: #fff;
    border-bottom: 2px solid #6c757d;
  }

  .table-wrapper {
    border-radius: 5px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
</style>


<?php
include('connection.php');

$query = "
    SELECT DATE(date_at) as txn_date, SUM(pay_bal) AS total_amount , 
    SUM(amount) AS total_amount_after_commsion , 
           COUNT(*) AS txn_count
    FROM bharatpayments
    WHERE status = 'SUCCESS'
    GROUP BY DATE(date_at)
    ORDER BY txn_date DESC
";

$stmt = $con->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$stmt->close();
?>


<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-1 text-gray-800">Payin V1 Logs</h1>
  <div class="element">
    <!-- Responsive scroll container -->
    <div class="table-wrapper" style="overflow-x: auto; max-height: 500px;">
      <table class="table table-hover table-bordered table-striped mb-0">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Total Record</th>
            <th>Actual_Amount</th>
            <th>Amount_Give</th>
            <th>Profit</th>
            <th>Total_Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if (!empty($transactions)): 
              $count = count($transactions);
              $cumulativeAmounts = array_fill(0, $count, 0);
              $runningTotal = 0;
              for ($i = $count - 1; $i >= 0; $i--) {
                  $runningTotal += $transactions[$i]['total_amount'];
                  $cumulativeAmounts[$i] = $runningTotal;
              }

              foreach ($transactions as $index => $transaction):
                  $amount = $transaction['total_amount'];
                  $amount_after_commission = $transaction['total_amount_after_commsion'];
                  $profit = $amount - $amount_after_commission;
          ?>
            <tr>
              <td><?= $index + 1; ?></td>
              <td><?= htmlspecialchars($transaction['txn_date']); ?></td>
              <td><?= $transaction['txn_count']; ?></td>
              <td><?= number_format($amount, 2); ?></td>
              <td><?= number_format($amount_after_commission, 2); ?></td>
              <td><?= number_format($profit, 2); ?></td>
              <td><?= number_format($cumulativeAmounts[$index], 2); ?></td>
            </tr>
          <?php 
              endforeach; 
          else: 
          ?>
            <tr>
              <td colspan="6" class="text-center">No transactions found for this account.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>




<?php
// Close the database connection
$con->close();
?>






<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<?php include('footer.php') ?>