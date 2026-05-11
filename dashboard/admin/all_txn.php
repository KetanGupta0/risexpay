<?php
include('header.php');
include 'connection.php';
date_default_timezone_set('Asia/Kolkata');
?>

<style>
#transactionTable {
    border-radius: 10px;
    overflow: hidden;
    font-size: 14px;
}

#transactionTable thead th {
    background: #343a40;
    color: #fff;
    padding: 12px;
    position: sticky;
    top: 0;
    z-index: 10;
}

#transactionTable tbody td {
    padding: 10px 12px;
}

.credit-row { background: #e6ffea !important; }
.debit-row  { background: #ffe2e2 !important; }

.table-responsive { overflow-x: auto; }

#searchInput {
    padding: 8px;
    border-radius: 5px;
    max-width: 350px;
}
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4">All Transactions</h1>
</div>

<?php
$query = "
SELECT
    am.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(am.add_date,'%Y-%m-%d %H:%i:%s') AS date,
    am.total_amt AS amt,
    am.txn_id,
    am.reason,
    NULL AS commission,
    'Success' AS status,
    'add_money' AS operation_type,
    NULL AS account_no,
    NULL AS ifsc,
    NULL AS utr
FROM add_money am
JOIN newusr n ON n.id = am.usr_id

UNION ALL

SELECT
    c.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(c.claim_date,'%Y-%m-%d %H:%i:%s'),
    c.total_amount,
    c.txn_id,
    'claim_payin',
    NULL,
    'Success',
    'claim_sabpaisa',
    NULL, NULL, NULL
FROM claim_sabpaisa c
JOIN newusr n ON n.id = c.usr_id

UNION ALL

SELECT
    bp.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(bp.date_at,'%Y-%m-%d %H:%i:%s'),
    bp.amount,
    bp.orderId,
    'payin_v1',
    NULL,
    bp.status,
    'bharatpayments',
    NULL, NULL, NULL
FROM bharatpayments bp
JOIN newusr n ON n.id = bp.usr_id
WHERE bp.status='SUCCESS'

UNION ALL

SELECT
    aat.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(aat.date_at,'%Y-%m-%d %H:%i:%s'),
    aat.amt,
    aat.txnid,
    'payin_admin_accn',
    NULL,
    aat.status,
    'admin_account_txn',
    NULL, NULL, NULL
FROM admin_account_txn aat
JOIN newusr n ON n.id = aat.usr_id
WHERE aat.status!='Failed'

UNION ALL

SELECT
    lw.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(lw.add_at,'%Y-%m-%d %H:%i:%s'),
    lw.amount,
    lw.refno,
    'load_wallet',
    NULL,
    lw.status,
    'load_wallets',
    NULL, NULL, NULL
FROM load_wallet lw
JOIN newusr n ON n.id = lw.usr_id
WHERE lw.status!='Failed'

UNION ALL

SELECT
    d.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(d.add_date,'%Y-%m-%d %H:%i:%s'),
    d.total_amt,
    d.txn_id,
    d.reason,
    NULL,
    'Success',
    'deduct_money_admin',
    NULL, NULL, NULL
FROM deduct_money d
JOIN newusr n ON n.id = d.usr_id

UNION ALL

SELECT
    ms.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(ms.txn_date,'%Y-%m-%d %H:%i:%s'),
    ms.amount,
    ms.txn_id,
    ms.reason,
    NULL,
    ms.status,
    'manual_settle_acn_txn',
    NULL, NULL, NULL
FROM manual_settle_acn_txn ms
JOIN newusr n ON n.id = ms.usr_id
WHERE ms.status IN ('SUCCESS','Processing')

UNION ALL

SELECT
    tp.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(tp.addedAt,'%Y-%m-%d %H:%i:%s'),
    tp.amt,
    tp.txn_id,
    tp.reason,
    tp.commsion,
    tp.status,
    'tpipay',
    tp.account_no,
    tp.ifcs,
    tp.utr
FROM tpipay tp
JOIN newusr n ON n.id = tp.usr_id
WHERE tp.status='success'

UNION ALL

SELECT
    tp.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(tp.addedAt,'%Y-%m-%d %H:%i:%s'),
    tp.amt,
    tp.txn_id,
    tp.reason,
    tp.commsion,
    tp.status,
    'tpipay',
    tp.account_no,
    tp.ifcs,
    tp.utr
FROM tpipay tp
JOIN newusr n ON n.id = tp.usr_id
WHERE tp.status='failed'

UNION ALL

SELECT
    tp.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(tp.addedAt,'%Y-%m-%d %H:%i:%s'),
    tp.amt,
    tp.txn_id,
    tp.reason,
    tp.commsion,
    tp.status,
    'tpipay',
    tp.account_no,
    tp.ifcs,
    tp.utr
FROM tpipay tp
JOIN newusr n ON n.id = tp.usr_id
WHERE tp.status='pending'

UNION ALL

SELECT
    ap.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(ap.addedAt,'%Y-%m-%d %H:%i:%s'),
    ap.amt,
    ap.txn_id,
    ap.reason,
    ap.commsion,
    ap.status,
    'anv_payout',
    ap.account_no,
    ap.ifcs,
    ap.utr
FROM anv_payout ap
JOIN newusr n ON n.id = ap.usr_id
WHERE ap.status='success'

UNION ALL

SELECT
    v.usr_id,
    n.uname,
    n.email,
    DATE_FORMAT(v.addAt,'%Y-%m-%d %H:%i:%s'),
    v.amt,
    v.txn_id,
    v.reason,
    NULL,
    'Success',
    'account_verification',
    NULL, NULL, NULL
FROM verification v
JOIN newusr n ON n.id = v.usr_id

ORDER BY date DESC;

";

$res = $con->query($query);
$transactions = [];
while($row = $res->fetch_assoc()){ $transactions[] = $row; }
?>

<div class="container-fluid mt-3">

<div class="row mb-2">
    <div class="col-md-4">
        <input type="text" id="searchInput" class="form-control"
               placeholder="Search TXN / User / Reason / Date"
               onkeyup="filterTable()">
    </div>
    <div class="col-md-4">
        <button onclick="exportExcel()" class="btn btn-success">
            ⬇ Download Excel
        </button>
    </div>
</div>

<style>
/* Scroll container */
.table-scroll {
    height: 400px;
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #dee2e6;
}

/* Force table layout */
#transactionTable {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

/* Sticky header fix */
#transactionTable thead th {
    position: sticky;
    top: 0;
    background-color: #343a40 !important;
    color: #fff;
    z-index: 100;
    box-shadow: inset 0 -1px 0 #dee2e6;
}

/* Row coloring */
.credit-row { background: #e6ffea !important; }
.debit-row  { background: #ffe2e2 !important; }
</style>

<div class="table-scroll">
<table id="transactionTable" class="table table-bordered table-hover">
<thead>
<tr>
    <th>#</th>
    <th>Date</th>
    <th>TXN ID</th>
    <th>User</th>
    <th>Credit</th>
    <th>Debit</th>
    <th>Account Details</th>
    <th>UTR</th>
    <th>Reason</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php
$sr=1;
$debitTypes=['tpipay','anv_payout'];

foreach($transactions as $t){
    $isDebit=in_array($t['operation_type'],$debitTypes);
    $amt=number_format($t['amt'],2);
?>
<tr class="<?= $isDebit?'debit-row':'credit-row' ?>">
<td><?= $sr++ ?></td>
<td><?= $t['date'] ?></td>
<td><?= htmlspecialchars($t['txn_id']) ?></td>
<td><?= htmlspecialchars($t['uname']) ?></td>
<td><?= $isDebit?'-':$amt ?></td>
<td><?= $isDebit?$amt:'-' ?></td>
<td>
<?= $t['account_no'] ? 'A/C: '.$t['account_no'].'<br>IFSC: '.$t['ifsc'] : '-' ?>
</td>
<td><?= $t['utr'] ?? '-' ?></td>
<td><?= htmlspecialchars($t['reason']) ?></td>
<td>
<?php
$status = strtolower($t['status']);

$badgeClass = match ($status) {
    'success' => 'bg-success',
    'pending', 'initiated' => 'bg-warning text-dark',
    'failed' => 'bg-danger',
    default => 'bg-secondary'
};
?>

<span class="badge <?= $badgeClass ?>">
    <?= ucfirst($t['status']) ?>
</span>

</td>
</tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

<script>
function filterTable(){
let f=document.getElementById("searchInput").value.toUpperCase();
let rows=document.querySelectorAll("#transactionTable tbody tr");
rows.forEach(r=>{
    r.style.display=r.innerText.toUpperCase().includes(f)?"":"none";
});
}

function exportExcel(){
let table=document.getElementById("transactionTable").outerHTML;
let url='data:application/vnd.ms-excel,'+encodeURIComponent(table);
let a=document.createElement('a');
a.href=url;
a.download='All_Transactions.xls';
a.click();
}
</script>

<?php include('footer.php'); ?>
