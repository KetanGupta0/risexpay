<?php
include('header.php');
include('connection.php');
date_default_timezone_set('Asia/Kolkata');
?>

<div class="card py-2 shadow-sm border-0 mt-4">
  <div class="card-header bg-primary text-white py-3 d-flex justify-content-between">
    <h6 class="m-0 font-weight-bold">Daily TPI Profit Summary</h6>
  </div>

  <div class="card-body p-3">
    <div class="table-responsive">
      <table class="table table-striped table-bordered table-sm text-center align-middle mb-0">
        <thead class="bg-light text-dark">
          <tr>
            <th>#</th>
            <th>Date</th>

            <th>Below ₹1011 Txn</th>
            <th>Below Profit (₹)</th>
            <th>Below My Profit (₹)</th>

            <th>Above ₹1011 Txn</th>
            <th>Above Profit (₹)</th>
            <th>Above My Profit (₹)</th>

            <th>Total Profit (₹)</th>
            <th>My Total Profit (₹)</th>
          </tr>
        </thead>

        <tbody>
<?php
// Hard-coded partner shares for now (you can later move to DB)
$partner_flat = 8.26;           // taken when commission is the flat ₹10.62 model
$partner_percent = 0.50/100;    // 0.50% of txn amount

$query_dates = "SELECT DATE(addedAt) AS dt
                FROM tpipay
                WHERE status='success'
                GROUP BY DATE(addedAt)
                ORDER BY dt DESC";
$res_dates = $con->query($query_dates);

$index = 1;
$grand_total_profit = 0.0;  // sum of all commissions
$grand_my_profit    = 0.0;  // sum of my shares

while ($r = $res_dates->fetch_assoc()) {

    $date = $r['dt'];

    $q = "SELECT commsion, amt
          FROM tpipay
          WHERE DATE(addedAt)=? AND status='success'";
    $st = $con->prepare($q);
    $st->bind_param("s", $date);
    $st->execute();
    $tx = $st->get_result();

    $below_cnt = 0;  $above_cnt = 0;
    $below_profit = 0.0; $above_profit = 0.0;           // total commission (platform profit)
    $below_myprofit = 0.0; $above_myprofit = 0.0;       // my share

    while ($t = $tx->fetch_assoc()) {

        $amount    = (float)$t['amt'];
        $commission = (float)$t['commsion']; // already the final commission amount (₹)

        // ----- Total platform profit on this txn is just the commission amount
        $total_profit_txn = $commission;

        // ----- Compute my share
        if ($commission == 10.62) {
            // Flat model: partner keeps fixed ₹8.26; my share is the rest
            $my_profit_txn = max(0, 10.62 - $partner_flat);
        } else {
            // Percent model stored as amount: partner keeps 0.50% of txn amount
            $partner_share_txn = $amount * $partner_percent;
            $my_profit_txn = max(0, $commission - $partner_share_txn);
        }

        // Split into below/above 1011
        if ($amount <= 1011) {
            $below_cnt++;
            $below_profit   += $total_profit_txn;
            $below_myprofit += $my_profit_txn;
        } else {
            $above_cnt++;
            $above_profit   += $total_profit_txn;
            $above_myprofit += $my_profit_txn;
        }
    }

    $st->close();

    $total_profit_day = $below_profit + $above_profit;
    $my_total_profit_day = $below_myprofit + $above_myprofit;

    $grand_total_profit += $total_profit_day;
    $grand_my_profit    += $my_total_profit_day;

    echo "
    <tr>
      <td>{$index}</td>
      <td>".date('d M Y', strtotime($date))."</td>

      <td>{$below_cnt}</td>
      <td class='text-success'>₹".number_format($below_profit,2)."</td>
      <td class='text-info'>₹".number_format($below_myprofit,2)."</td>

      <td>{$above_cnt}</td>
      <td class='text-primary'>₹".number_format($above_profit,2)."</td>
      <td class='text-info'>₹".number_format($above_myprofit,2)."</td>

      <td class='fw-bold text-danger'>₹".number_format($total_profit_day,2)."</td>
      <td class='fw-bold text-success'>₹".number_format($my_total_profit_day,2)."</td>
    </tr>
    ";

    $index++;
}
?>
        </tbody>

        <tfoot class="bg-light fw-bold">
          <tr>
            <td colspan="7" class="text-end">Grand Totals:</td>
            <td class="text-info">—</td>
            <td class="text-danger">₹<?= number_format($grand_total_profit,2) ?></td>
            <td class="text-success">₹<?= number_format($grand_my_profit,2) ?></td>
          </tr>
        </tfoot>

      </table>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
