<?php
include('header.php');
include('connection.php');

// selected date (YYYY-MM-DD). default = today
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
?>
<div class="container-fluid">
  <h1 class="h3 mb-2 text-gray-800 text-center">Client Daily Balance (<?= htmlspecialchars($filter_date) ?>)</h1>

  <form method="get" class="mb-4 text-center">
    <label for="date">Select Date:</label>
    <input type="date" name="date" id="date" value="<?= htmlspecialchars($filter_date) ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
  </form>

  <div class="card shadow mb-4">
    <div class="card-body">
<?php
// MAIN aggregated query:
// - totals_upto: sums of inflows and outflows for each user where DATE(...) <= $filter_date
// - totals_before: same where DATE(...) < $filter_date
// Then compute start_amount = in_before - out_before
// end_amount = in_upto - out_upto  (this is the "current balance" for that date)
// total_amount = end_amount - start_amount
//
// NOTE about varchar dates: this uses DATE(createAt) or DATE(created_at).
// If your varchar is like 'dd-mm-YYYY' change DATE(createAt) to STR_TO_DATE(createAt, '%d-%m-%Y') in all places.

$sql = "
SELECT
  n.id,
  n.uname AS client_name,
  COALESCE(upto.total_in, 0) - COALESCE(upto.total_out, 0) AS end_amount,
  COALESCE(before.total_in, 0) - COALESCE(before.total_out, 0) AS start_amount,
  (COALESCE(upto.total_in, 0) - COALESCE(upto.total_out, 0)) - (COALESCE(before.total_in, 0) - COALESCE(before.total_out, 0)) AS total_amount
FROM newusr n

LEFT JOIN (
  -- totals up to and including selected date
  SELECT usr_id, SUM(in_amt) AS total_in, SUM(out_amt) AS total_out
  FROM (
    SELECT usr_id, SUM(total_amt) AS in_amt, 0 AS out_amt FROM add_money WHERE DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amt) AS in_amt, 0 AS out_amt FROM sabpaisa WHERE status='SUCCESS' AND DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amt) AS in_amt, 0 AS out_amt FROM admin_account_txn WHERE status='SUCCESS' AND DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amount) AS in_amt, 0 AS out_amt FROM bharatpayments WHERE status='SUCCESS' AND settlement=1 AND DATE(created_at) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(total_amt) AS out_amt FROM deduct_money WHERE DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amount) AS out_amt FROM manual_settle_acn_txn WHERE status IN ('SUCCESS','Processing') AND DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amt) AS out_amt FROM tpipay WHERE status='success' AND DATE(createAt) <= ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amt) AS out_amt FROM verification WHERE DATE(createAt) <= ? GROUP BY usr_id
  ) t
  GROUP BY usr_id
) upto ON n.id = upto.usr_id

LEFT JOIN (
  -- totals strictly before selected date
  SELECT usr_id, SUM(in_amt) AS total_in, SUM(out_amt) AS total_out
  FROM (
    SELECT usr_id, SUM(total_amt) AS in_amt, 0 AS out_amt FROM add_money WHERE DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amt) AS in_amt, 0 AS out_amt FROM sabpaisa WHERE status='SUCCESS' AND DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amt) AS in_amt, 0 AS out_amt FROM admin_account_txn WHERE status='SUCCESS' AND DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, SUM(amount) AS in_amt, 0 AS out_amt FROM bharatpayments WHERE status='SUCCESS' AND settlement=1 AND DATE(created_at) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(total_amt) AS out_amt FROM deduct_money WHERE DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amount) AS out_amt FROM manual_settle_acn_txn WHERE status IN ('SUCCESS','Processing') AND DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amt) AS out_amt FROM tpipay WHERE status='success' AND DATE(createAt) < ? GROUP BY usr_id
    UNION ALL
    SELECT usr_id, 0 AS in_amt, SUM(amt) AS out_amt FROM verification WHERE DATE(createAt) < ? GROUP BY usr_id
  ) t
  GROUP BY usr_id
) before ON n.id = before.usr_id

ORDER BY n.uname
";

$stmt = $con->prepare($sql);
if (!$stmt) {
    // helpful debug message if prepare fails
    echo '<div class="alert alert-danger">SQL prepare failed: ' . htmlspecialchars($con->error) . '</div>';
} else {
    // bind the 16 date parameters: first 8 are for upto (<=), next 8 for before (<)
    $d = $filter_date;
    $stmt->bind_param(
        str_repeat('s', 16),
        // upto params (8)
        $d, $d, $d, $d, $d, $d, $d, $d,
        // before params (8)
        $d, $d, $d, $d, $d, $d, $d, $d
    );
    $stmt->execute();
    $res = $stmt->get_result();
    ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>#</th>
              <th>Client Name</th>
              <th>Start Amount (before <?= htmlspecialchars($filter_date) ?>)</th>
              <th>End Amount (<= <?= htmlspecialchars($filter_date) ?>) — Current Balance</th>
              <th>Total (Change on <?= htmlspecialchars($filter_date) ?>)</th>
            </tr>
          </thead>
          <tbody>
    <?php
    $i = 1;
    while ($row = $res->fetch_assoc()) {
        $start = (float)$row['start_amount'];
        $end = (float)$row['end_amount'];
        $total = (float)$row['total_amount'];
        echo '<tr>';
        echo '<td>' . $i++ . '</td>';
        echo '<td>' . htmlspecialchars($row['client_name']) . '</td>';
        echo '<td>' . number_format($start, 2, '.', '') . '</td>';
        echo '<td>' . number_format($end, 2, '.', '') . '</td>';
        echo '<td>' . number_format($total, 2, '.', '') . '</td>';
        echo '</tr>';
    }
    ?>
          </tbody>
        </table>
      </div>
    <?php
    $stmt->close();
}
?>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
