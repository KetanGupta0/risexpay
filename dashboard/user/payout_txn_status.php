<?php
include('connection.php');
session_start();
$user_id = $_SESSION['id'];

// Get date filters
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : null;
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : null;

// Adjust to_date to include the full day
if ($to_date) {
    $to_date .= ' 23:59:59';
}

// Base query combining both tables
$query = "
    SELECT * FROM (
        SELECT * FROM tpipay WHERE usr_id = ?
        UNION ALL
        SELECT * FROM anv_payout WHERE usr_id = ?
    ) AS combined
";

// Parameters and types
$params = [$user_id, $user_id];
$types = "ii"; // two integers (usr_id for each table)

// Add date filters
if ($from_date && $to_date) {
    $query .= " WHERE addedAt BETWEEN ? AND ?";
    $params[] = $from_date;
    $params[] = $to_date;
    $types .= "ss";
} elseif ($from_date) {
    $query .= " WHERE addedAt >= ?";
    $params[] = $from_date;
    $types .= "s";
} elseif ($to_date) {
    $query .= " WHERE addedAt <= ?";
    $params[] = $to_date;
    $types .= "s";
}

// Order results
$query .= " ORDER BY addedAt DESC";

// Prepare and execute
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="card mb-4">
    <div class="card-body">
        <div class="table-responsive" style=" max-height: 450px; overflow-y: auto;">
            <table id="myTable"  class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date_Time</th>
                        <th>Benificiary Details</th>
                         <th>Reference</th>
                        <th>Amount</th>
                        <th>Charge</th>
                         <th>Deduct</th>
                        <th>Status</th>
                    </tr>
                </thead>
                    <tbody>
                    <?php
                    $serial = 1;
                    while($row = $result->fetch_assoc()) { 
                    
                    $createdDate = new DateTime($row['addedAt']);
                    $actual = $row['amt'] - $row['commsion'];
                    ?>
                    <tr>
                        <td><?= $serial++; ?></td>
                        <td><?= $createdDate->format('d-m-Y H:i'); ?></td>
                    
                          <td>
                            <b>Name:</b> <?= $row['beni_name']; ?><br> 
                            <b>Account:</b> <?= $row['account_no']; ?><br> 
                            <b>IFSC:</b> <?= $row['ifcs']; ?> 
                        </td>
                        
                       <td>
                      <b>Ref:</b>
                      <?php if ($row['utr'] == 'NA' || empty($row['utr'])): ?>
                        <span class="text-danger">Money reversed to wallet</span><br>
                      <?php else: ?>
                        <span class="text-success">Transfer Money</span><br>
                      <?php endif; ?>
                    
                      <b>UTR:</b> <?= htmlspecialchars($row['utr']); ?><br>
                      <b>TXN ID:</b> <?= htmlspecialchars($row['txn_id']); ?>
                    </td>


                    
                        <td><?= $actual; ?></td>
                        <td><?= $row['commsion']; ?></td>
                        <td><span class="badge badge-info font-weight-bold"><?= $row['amt']; ?></span></td>
                    
                        <td>
                            <?php if ($row['status'] === 'success'): ?>
                                <span class="badge badge-success font-weight-bold">SUCCESS</span>
                                 <!-- Print button -->
                            <i class="fa fa-print text-primary ml-2 cursor-pointer" 
                               onclick="openInvoiceModal(
                                    '<?= $_SESSION['uname']; ?>',
                                    '<?= $_SESSION['phone']; ?>',
                                    '<?= $createdDate->format('d-m-Y H:i'); ?>',
                                    '<?= $row['beni_name']; ?>',
                                    '<?= $row['account_no']; ?>',
                                    '<?= $row['ifcs']; ?>',
                                    '<?= $row['txn_id']; ?>',
                                    '<?= $row['utr']; ?>',
                                    '<?= $actual; ?>',
                                    '<?= $row['amt']; ?>',
                                    '<?= $row['commsion']; ?>',
                                    '<?= $row['status']; ?>'
                               )">
                            </i>
                            <?php elseif ($row['status'] === 'PENDING'): ?>
                                <span class="badge badge-info font-weight-bold">PENDING</span>
                            <?php elseif ($row['status'] === 'failed'): ?>
                                <span class="badge badge-danger font-weight-bold">FAILED</span>
                            <?php else: ?>
                                <?= $row['status']; ?>
                            <?php endif; ?>
                    
                           
                        </td>
                    </tr>
                    
                    <?php } ?>
                    </tbody>

                <button onclick="downloadTableAsExcel()" class="mb-1 btn btn-success">
                    <i class="fas fa-download"></i>Export
                 </button>
            </table>
        </div>
    </div>
</div>

<?php
$stmt->close();
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
function downloadTableAsExcel() {
    var rows = document.querySelectorAll("#myTable tbody tr");
    var data = [];

    // Header row
    data.push(["#", "Date Time", "Beneficiary Name", "Account No", "IFSC", "UTR", "TXN ID", "Actual Amount", "Charge", "Total Deduct", "Status"]);

    rows.forEach(function(row) {
        var td = row.querySelectorAll("td");
        if (td.length < 8) return;

        // Beneficiary details cleanup
        var benef = td[2].innerText
            .replace(/(Ref:|Name:|Account:|IFSC:)/g, "")
            .trim()
            .split("\n");

        // UTR + TXN cleanup — remove unwanted text like "Ref:", "Money reversed to wallet", "Transfer Money"
        var ref = td[3].innerText
            .replace(/(Ref:|Money reversed to wallet|Transfer Money|UTR:|TXN ID:)/gi, "")
            .trim()
            .split("\n");

        // Handle UTR properly: if 'NA' or empty, just make it blank
        let utr = (ref[0] && ref[0].trim().toUpperCase() !== 'NA') ? ref[0].trim() : '';
        let txn = ref[1] ? ref[1].trim() : '';

        data.push([
            td[0].innerText.trim(),  // #
            td[1].innerText.trim(),  // Date
            (benef[0] || '').trim(), // Name
            (benef[1] || '').trim(), // Account
            (benef[2] || '').trim(), // IFSC
            utr,                     // Clean UTR
            txn,                     // Clean TXN ID
            td[4].innerText.trim(),  // Actual Amt
            td[5].innerText.trim(),  // Charge
            td[6].innerText.trim(),  // Total Deduct
            td[7].innerText.trim()   // Status
        ]);
    });

    // Create workbook and sheet
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.aoa_to_sheet(data);

    // Auto-fit columns
    ws["!cols"] = data[0].map((_, i) => ({
        wch: Math.max(...data.map(row => (row[i] || "").toString().length)) + 2
    }));

    XLSX.utils.book_append_sheet(wb, ws, "Payout Report");
    XLSX.writeFile(wb, "payout_report.xlsx");
}
</script>



<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/datatables-demo.js"></script>
<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal">
<div class="modal-dialog modal-md"> <!-- SMALLER WIDTH -->
<div class="modal-content p-3 shadow" id="invoiceContent" style="border-radius:10px;">

<!-- Header with Logo -->
<div class="text-center mb-2">
    
     <?php
        // fetch latest logo
        $sql = "SELECT logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        $logoPath = $row ? "../admin/uploads/logos/" . htmlspecialchars($row['logo_name']) : "../assets/default-logo.png";
        ?>
        
        <img src="<?= $logoPath ?>" alt="Rockypayz Logo" class="logo big-logo" style="height:60px; margin-bottom:5px;">
        
    <!--<img src="https://rockypayz.shop/logo.png" > <!-- your logo path -->
    <h5 class="mb-0 font-weight-bold">Payout Receipt</h5>
    <small class="text-muted">Transaction Summary</small>
</div>

<hr style="margin:6px 0;">

<!-- User Info -->
<div class="row mb-2">
    <div class="col-6">
        <b>Agent:</b> <span id="agentName"></span><br>
        <b>Phone:</b> <span id="agentPhone"></span>
    </div>
    <div class="col-6 text-right">
        <b>Date:</b> <span id="invDate"></span><br>
        <b>Beneficiary:</b> <span id="bName"></span><br>
        <b>A/C:</b> <span id="bAcc"></span><br>
        <b>IFSC:</b> <span id="bIfsc"></span>
    </div>
</div>

<!-- Table -->
<div class="table-responsive">
<table class="table table-sm table-bordered text-center mb-2" style="font-size:13px;">
<thead>
<tr>
    <th>UTR</th>
    <th>Amount</th>
    <th>Status</th>
</tr>
</thead>

<tbody>
<tr>
    <td id="utr"></td>
    <td id="amt"></td>
    <td id="sts" class="font-weight-bold"></td>
</tr>
</tbody>

<tfoot>
<tr>
    <th colspan="2" class="text-right">Net Amount</th>
    <th id="totalPayable"></th>
</tr>
</tfoot>

</table>
</div>

<!-- Buttons -->
<div class="d-flex justify-content-between mt-2">
    <button class="btn btn-outline-danger btn-sm" onclick="closeInvoice()">Close</button>
    <button id="printBtn" class="btn btn-success btn-sm" onclick="window.print()">Print Receipt</button>
</div>

</div>
</div>
</div>


<style>
@media(max-width:576px){
  #invoiceModal .modal-dialog{
     width:92%!important;
     margin:auto;
     margin-top: 100px;
  }
  #invoiceContent{
     padding:10px!important;
  }
  #invoiceModal .table th, 
  #invoiceModal .table td{
     font-size:12px!important;
     padding:4px!important;
     white-space:nowrap;
  }
}

/* Remove print default background & only show receipt */
@media print {
  body * { visibility: hidden; }
  #invoiceContent, #invoiceContent * {
    visibility: visible;
  }
  #invoiceContent {
    position: absolute;
    left:0; top:0;
    width:100%;
  }
  #invoiceModal .btn { display:none; }
}
</style>


<script>
function openInvoiceModal(agent, phone, date, name, acc, ifsc, txn, ref, actual, total, charge, status) {

    agentName.innerText = agent;
    agentPhone.innerText = phone;
    invDate.innerText = date;
    bName.innerText = name;
    bAcc.innerText = acc;
    bIfsc.innerText = ifsc;

    // Show UTR instead of Txn ID
    utr.innerText = ref && ref !== 'NA' ? ref : '-';

    amt.innerText = actual;
    sts.innerText = status;
    totalPayable.innerText = actual;

    // Print only for SUCCESS
    printBtn.style.display =
        (status.trim().toLowerCase() === "success") ? "inline-block" : "none";

    $('#invoiceModal').modal('show');
}

function closeInvoice() {
  $('#invoiceModal').modal('hide');
  $('body').removeClass('modal-open');
  $('.modal-backdrop').remove();
}

</script>
