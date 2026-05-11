<?php
include('header.php');
include('connection.php');
?>

<style>
.select2-container .select2-selection--single {
    height: 40px !important;
    border-radius: 0.4rem !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #000 !important;
    line-height: 40px !important;
    font-weight: 400 !important;
}
.select2-container--default .select2-selection--single .select2-selection__placeholder {
    padding: .375rem .75rem;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
.table-responsive {
    height: 450px;
    overflow-y: auto;
}
.thead-light {
    position: sticky;
    top: 0;
    z-index: 8;
    background-color: #f8f9fa;
}
.table th, .table td {
    white-space: nowrap;
}
.table-responsive {
    max-height: 500px;   /* adjust height as needed */
    overflow-y: auto;
}

#txnTable thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    background-color: #343a40; /* same as thead-dark */
    color: #fff;
}

  #totalCount i {
    color: #0d6efd;
    margin-right: 6px;
  }

  #filterBtn i,
  #resetBtn i,
  #downloadBtn i {
    font-size: 1rem;
  }

  #filterBtn:hover,
  #resetBtn:hover,
  #downloadBtn:hover {
    transform: scale(1.05);
    transition: all 0.15s ease-in-out;
  }

  /* Slight padding tweak for compact layout */
  .form-control-sm {
    height: 32px;
    padding: 4px 8px;
  }
</style>


<?php
// Fetch users
$sql = "SELECT id, email, uname FROM newusr ORDER BY email ASC";
$result = $con->query($sql);
?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Show User Txn</h1>

<form method="post" class="form-inline mb-3">
    <label class="mr-2">Select User Email:</label>
    <select name="user_id" class="form-control">
        <option value="">Select email id</option>
        <?php
        $selected_user_id = $_POST['user_id'] ?? '';
        while ($row = $result->fetch_assoc()) {
            $selected = ($row['id'] == $selected_user_id) ? 'selected' : '';
            echo "<option value='{$row['id']}' $selected>{$row['email']} ({$row['uname']})</option>";
        }
        ?>
    </select>
    <button type="submit" class="btn btn-primary ml-2">Submit</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['user_id'])) {

    $user_id = (int) $_POST['user_id'];
    $uname   = $con->query("SELECT uname FROM newusr WHERE id=$user_id")->fetch_assoc()['uname'];

    /* ==================== ALL TRANSACTION QUERIES ==================== */
    $queries = [

        "SELECT add_date AS date, total_amt AS amt, NULL AS debit_amt, reason AS remark,
                NULL txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM add_money WHERE usr_id=?",

        "SELECT add_date AS date, NULL AS amt, total_amt AS debit_amt, reason AS remark,
                NULL txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM deduct_money WHERE usr_id=?",

        "SELECT txn_date AS date, amt AS amt, NULL AS debit_amt, 'Settled_payin' AS remark,
                client_txnid AS txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM sabpaisa WHERE usr_id=? AND claim=1",

        "SELECT date_at AS date, amt AS amt, NULL AS debit_amt, 'admin_accn_settle' AS remark,
                txnid AS txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM admin_account_txn WHERE usr_id=? AND status='SUCCESS'",

        "SELECT date_at AS date, amount AS amt, NULL AS debit_amt, 'payinv1_settle' AS remark,
                orderId AS txn_id, commission AS fee, NULL account_no, NULL ifcs, NULL utr
         FROM bharatpayments WHERE usr_id=? AND status='SUCCESS' AND settlement=1",

        "SELECT txn_date AS date, NULL AS amt, amount AS debit_amt, reason AS remark,
                txn_id, commission AS fee, NULL account_no, NULL ifcs, NULL utr
         FROM manual_settle_acn_txn WHERE usr_id=? AND status IN ('SUCCESS','Processing')",

        /* ✅ FIXED TPIPAY QUERY */
        "SELECT addedAt AS date, NULL AS amt, amt AS debit_amt, reason AS remark,
                txn_id, commsion AS fee, account_no, ifcs, utr
         FROM tpipay WHERE usr_id=? AND status='success'",

        "SELECT addedAt AS date, NULL AS amt, amt AS debit_amt, reason AS remark,
                txn_id, commsion AS fee, NULL account_no, NULL ifcs, NULL utr
         FROM anv_payout WHERE usr_id=? AND status='success'",

        "SELECT addAt AS date, NULL AS amt, amt AS debit_amt, reason AS remark,
                txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM verification WHERE usr_id=?",

        "SELECT add_at AS date, amount AS amt, NULL AS debit_amt, 'load_wallet' AS remark,
                refno AS txn_id, NULL fee, NULL account_no, NULL ifcs, NULL utr
         FROM load_wallet WHERE usr_id=? AND status='SUCCESS'"
    ];

    $transactions = [];

    foreach ($queries as $q) {
        $stmt = $con->prepare($q);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $transactions[] = $row;
        }
        $stmt->close();
    }

    /* ==================== SORT + BALANCE ==================== */
    usort($transactions, fn($a,$b)=> strtotime($a['date']) <=> strtotime($b['date']));

    $balance = 0;
    foreach ($transactions as &$t) {
        $credit = $t['amt'] ?? 0;
        $debit  = $t['debit_amt'] ?? 0;
        $balance += ($credit - $debit);
        $t['running_balance'] = number_format($balance,2);
    }

    $transactions = array_reverse($transactions);
    $count = count($transactions);
?>

<div class="mt-4 mb-3 p-3 bg-light rounded shadow-sm d-flex justify-content-between align-items-center">
    <strong>Total Transactions: <?= $count ?></strong>
    <div>
        <input type="date" id="fromDate">
        <input type="date" id="toDate">
        <button id="filterBtn" class="btn btn-sm btn-primary">Filter</button>
        <button id="resetBtn" class="btn btn-sm btn-secondary">Reset</button>
        <button id="downloadBtn" class="btn btn-sm btn-success">Download</button>
    </div>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped" id="txnTable">
<thead class="thead-dark">
<tr>
    <th>#</th>
    <th>Date</th>
    <th>Txn ID</th>
    <th>Account No</th>
    <th>IFSC</th>
    <th>UTR</th>
    <th>Credit</th>
    <th>Debit</th>
    <th>Fee</th>
    <th>Remark</th>
    <th>Balance</th>
</tr>
</thead>
<tbody>
<?php $i=1; foreach($transactions as $tx): ?>
<tr class="<?= $tx['amt'] ? 'table-success' : 'table-danger' ?>">
    <td><?= $i++ ?></td>
    <td><?= $tx['date'] ?></td>
    <td><?= $tx['txn_id'] ?? '-' ?></td>
    <td><?= $tx['account_no'] ?? '-' ?></td>
    <td><?= $tx['ifcs'] ?? '-' ?></td>
    <td><?= $tx['utr'] ?? '-' ?></td>
    <td><?= $tx['amt'] ?? '-' ?></td>
    <td><?= $tx['debit_amt'] ?? '-' ?></td>
    <td><?= $tx['fee'] ?? '-' ?></td>
    <td><?= $tx['remark'] ?></td>
    <td><?= $tx['running_balance'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
$(function(){

$('#filterBtn').click(function(){
    let from = $('#fromDate').val();
    let to   = $('#toDate').val();

    $('#txnTable tbody tr').each(function(){
        let d = new Date($(this).find('td:eq(1)').text());
        let show = true;

        if(from && d < new Date(from)) show=false;
        if(to && d > new Date(to+'T23:59:59')) show=false;

        $(this).toggle(show);
    });
});

$('#resetBtn').click(function(){
    $('#fromDate,#toDate').val('');
    $('#txnTable tbody tr').show();
});

$('#downloadBtn').click(function(){
    const data=[];
    $('#txnTable tr').each(function(){
        data.push($(this).find('th,td').map(function(){return $(this).text();}).get());
    });
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(data);
    XLSX.utils.book_append_sheet(wb, ws, "Transactions");
    XLSX.writeFile(wb, "<?= $uname ?>_transactions.xlsx");
});

});
</script>

<?php } ?>
</div>


</div>

<?php include('footer.php'); ?>

<!-- Select2 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#emailSelect').select2({ placeholder: "Select email id", allowClear: true });
});
</script>
