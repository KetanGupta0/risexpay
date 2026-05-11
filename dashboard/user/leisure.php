<?php include'header.php' ?>
      
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
            
            
            <style>
        .table-responsive {
            height: 650px;
            overflow-y: auto;
        }

        .thead-light {
            position: sticky;
            top: 0; /* Stick to the top */
            z-index: 8;
            background-color: #f8f9fa;
        }

        /* Make the table scroll horizontally on small screens */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            white-space: nowrap; /* Prevent text from wrapping */
        }
    </style>
    
    
<?php
include('connection.php');
session_start();
$user_id = $_SESSION['id'] ?? 0;

// Get commission charge
$commission_charge = 0;
$stmt = $conn->prepare("SELECT payout_comm AS commission_charge FROM newusr WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $commission_charge = $res->fetch_assoc()['commission_charge'];
}
$stmt->close();

// All queries
$queries = [
    "add_money" => "SELECT add_date AS date, total_amt AS amt, reason AS remark FROM add_money WHERE usr_id = ?",
    "deduct_money" => "SELECT add_date AS date, total_amt AS debit_amt, reason AS remark FROM deduct_money WHERE usr_id = ?",
    "sabpaisa" => "SELECT DATE_FORMAT(txn_date, '%Y-%m-%d %H:%i:%s') AS date, amt AS amt, client_txnid AS txn_id, 'Settled_payin' AS remark FROM sabpaisa WHERE usr_id = ? AND claim=1",
    "admin_account_txn" => "SELECT DATE_FORMAT(date_at, '%Y-%m-%d %H:%i:%s') AS date, amt AS amt, txnid AS txn_id, 'admin_accn_settle' AS remark FROM admin_account_txn WHERE usr_id = ? AND status='SUCCESS'",
    "bharatpayments" => "SELECT DATE_FORMAT(date_at, '%Y-%m-%d %H:%i:%s') AS date, amount AS amt, orderId AS txn_id, 'payinv1_settle' AS remark, commission AS fee FROM bharatpayments WHERE usr_id = ? AND status='SUCCESS' AND settlement=1",
    "manual_settle_acn_txn" => "SELECT DATE_FORMAT(txn_date, '%Y-%m-%d %H:%i:%s') AS date, amount AS debit_amt, txn_id AS txn_id, commission AS fee, reason AS remark FROM manual_settle_acn_txn WHERE usr_id = ? AND (status='SUCCESS' OR status='Processing')",
    "tpipay" => "SELECT DATE_FORMAT(addedAt, '%Y-%m-%d %H:%i:%s') AS date, amt AS debit_amt, txn_id AS txn_id, commsion AS fee, reason AS remark FROM tpipay WHERE usr_id = ? AND status='success'",
    "anv_payout" => "SELECT DATE_FORMAT(addedAt, '%Y-%m-%d %H:%i:%s') AS date, amt AS debit_amt, txn_id AS txn_id, commsion AS fee, reason AS remark FROM anv_payout WHERE usr_id = ? AND status='success'",
    "verification" => "SELECT DATE_FORMAT(addAt, '%Y-%m-%d %H:%i:%s') AS date, amt AS debit_amt, txn_id AS txn_id, reason AS remark FROM verification WHERE usr_id = ?",
     "load_wallet" => "SELECT DATE_FORMAT(add_at, '%Y-%m-%d %H:%i:%s') AS date, amount AS amt, refno AS txn_id, 'load_wallet' AS remark FROM  load_wallet WHERE usr_id = ? AND status='SUCCESS'",
];

// Merge transactions
$transactions = [];
foreach ($queries as $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $transactions[] = $row;
    }
    $stmt->close();
}

// Sort by date descending
usort($transactions, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

// Calculate running balance chronologically
$transactions_chron = array_reverse($transactions);
$running_balance = 0;
foreach ($transactions_chron as &$tx) {
    $credit = $tx['amt'] ?? 0;
    $debit = $tx['debit_amt'] ?? 0;

    $is_deduction = $debit > 0 || in_array($tx['remark'], ['payout', 'api_payout','manual_settlement','Account_verification']);

    if ($is_deduction) {
        $running_balance -= $debit;
    } else {
        $running_balance += $credit;
    }

    $tx['running_balance'] = number_format($running_balance, 2);
    
    // Fees calculation with GST
    if (isset($tx['fee'])) {
    
        $gst_rate = 0.18; // 18% GST
        $fee = $tx['fee'];
        $gst = $fee * $gst_rate;
    
        if ($fee < 1) {
            // Decimal → treat as percentage
            $fee_percent = number_format($fee * 100, 2) . '%';
            $gst_percent = number_format($gst * 100, 2) . '%';
            // $tx['fee'] = $fee_percent . ' / ' . $gst_percent;
            $tx['fee'] = $fee_percent;
        } else {
            // Flat → treat as amount + show GST amount
            $gst_amount = number_format($gst, 2);
            // $tx['fee'] = number_format($fee, 2) . ' / ' . $gst_amount;
            $tx['fee'] = number_format($fee, 2);
        }
    
    } else {
        $tx['fee'] = '-';
    }
    
    
    
}

// Display transactions (latest first)
$transactions_to_display = array_reverse($transactions_chron);
?>

<?php
// Total number of transactions
$total_transactions = count($transactions);
?>



              <div class="card">   
               <div class="card-header">Wallet Leadger</div>
                <div class="row mt-2 p-4">
                    <div class="col-md-8">
                       <!-- Begin Page Content -->
                      <p>Total Transaction Till date: <?php echo $total_transactions;  ?> </p> 
                    </div>
                 
                </div>
                
                          
                   
                      
              <div class="container">
                 <div class="row d-flex align-items-center">
                <div class="col-md-2">
                    <label for="fromDate" class="form-label">From Date:</label>
                    <input type="date" id="fromDate" class="form-control" required>
                </div>
                <div class="col-md-2 mt-4">
                    <label for="toDate" class="form-label">To Date:</label>
                    <input type="date" id="toDate" class="form-control" required>
                </div>
                <div class="col-md-2 mt-4">
                    <button id="filterButton" class="btn btn-primary w-100">Search</button>
                </div>
                 <div class="col-md-2 mt-4">
                    <button onclick="downloadTableAsExcel()" class="btn btn-success w-100">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
                <div class="col-md-4 mt-4">
                    <input type="text" class="form-control" id="searchInput" onkeyup="filterTable()" placeholder="Search Here..">
                    <div id="rowCount" style="display: none;">Filtered Rows: 0</div>
                </div>
               
            </div>

            </div>
            
                    <div class="row mb-2">
                    <div class="col-md-8">
                        <div id="recordCount" class="p-3"></div>
                    </div>
                </div>

        <div class="table-responsive p-2">
            <table id="myTable" class="table table-bordered table-hover rounded shadow-lg">
                <thead class="thead-light">
                    <tr>
                        <th>Date</th>
                        <th>TXN_ID</th>
                        <th>Credit Amount</th>
                        <th>Debit Amount</th>
                        <th>Fees</th>
                        <th>Remark</th>
                        <th>Main Balance</th>
                    </tr>
                </thead>
               <tbody>
        <?php foreach ($transactions_to_display as $tx): ?>
            <tr class="<?= !empty($tx['amt']) ? 'table-success' : (!empty($tx['debit_amt']) ? 'table-danger' : '') ?>">
                <td><?= $tx['date'] ?></td>
                <td><?= $tx['txn_id'] ?? rand(10000,99999) ?></td>
                <td><?= $tx['amt'] ?? '-' ?></td>
                <td><?= $tx['debit_amt'] ?? '-' ?></td>
                <td><?= $tx['fee'] ?></td>
                <td><?= $tx['remark'] ?></td>
                <td><?= $tx['running_balance'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
    
            </div>


<?php include'footer.php' ?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>


<script>
document.getElementById('filterButton').addEventListener('click', function () {
    const fromDateValue = document.getElementById('fromDate').value;
    const toDateValue = document.getElementById('toDate').value;

    const fromDate = fromDateValue ? new Date(fromDateValue) : null;
    const toDate = toDateValue ? new Date(toDateValue) : null;

    const rows = document.querySelectorAll('#myTable tbody tr');
    let visibleCount = 0;

    rows.forEach(row => {
        const dateCell = row.querySelector('td:first-child');
        const rowDate = new Date(dateCell.textContent.trim());

        const withinFromDate = !fromDate || rowDate >= fromDate;
        const strictlyBeforeToDate = !toDate || rowDate < new Date(toDate.getTime() + 24 * 60 * 60 * 1000);

        if (withinFromDate && strictlyBeforeToDate) {
            row.style.display = ''; // Show row
            visibleCount++;
        } else {
            row.style.display = 'none'; // Hide row
        }
    });

    const recordCount = document.getElementById('recordCount');
    const downloadButton = document.getElementById('downloadButton');

    if (visibleCount > 0) {
        recordCount.textContent = `Total Records Found: ${visibleCount}`;
        downloadButton.style.visibility = 'visible'; // Show button
    } else {
        recordCount.textContent = `No Records Found`;
        downloadButton.style.visibility = 'hidden'; // Hide button
    }
});

</script>


<script>
function downloadTableAsExcel() {
    const table = document.getElementById('myTable');
    const rows = table.querySelectorAll('tbody tr');
    const data = [];
    let isFiltered = false;

    // Get headers
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
    data.push(headers);

    // Check rows and determine if a filter is applied
    rows.forEach(row => {
        const isRowVisible = row.style.display !== 'none';
        if (!isRowVisible) isFiltered = true; // At least one row is hidden
        if (isRowVisible || !isFiltered) {
            const rowData = Array.from(row.querySelectorAll('td')).map(cell => cell.textContent.trim());
            data.push(rowData);
        }
    });

    // Create a workbook and worksheet
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(data);

    // Auto-fit column widths
    const colWidths = data[0].map((_, colIndex) =>
        Math.max(...data.map(row => (row[colIndex] || '').toString().length))
    );
    ws['!cols'] = colWidths.map(wch => ({ wch: wch + 2 })); // Add padding for readability

    // Append the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, isFiltered ? 'Filtered Data' : 'All Data');

    // Export the workbook
    XLSX.writeFile(wb, isFiltered ? 'filtered_records.xlsx' : 'wallet_ledger_all.xlsx');
}
</script>


<script>
    // Function to filter table based on a single search input and count filtered rows
    function filterTable() {
        var input, filter, table, tr, i, txIdCell, nameCell, reasonCell, dateCell, rowData, txIdValue, nameValue, dateValue, visibleRows = 0;

        // Get the input field and table
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("myTable");
        tr = table.getElementsByTagName("tr");

        // Loop through all table rows, and hide those who don't match the search query
        for (i = 1; i < tr.length; i++) {  // Skip the header row
            txIdCell = tr[i].getElementsByTagName("td")[1];  // TXN_ID cell
            nameCell = tr[i].getElementsByTagName("td")[5];  // User Name cell
            dateCell = tr[i].getElementsByTagName("td")[0];  // Date cell (only date, not time)

            // Extract values for each column and prepare for comparison
            txIdValue = txIdCell ? txIdCell.textContent || txIdCell.innerText : '';
            nameValue = nameCell ? nameCell.textContent || nameCell.innerText : '';
            dateValue = dateCell ? dateCell.textContent.split(' ')[0] : '';  // Split to only get the date part

            // Check if any cell content matches the input value (ignoring time in date)
            if (
                txIdValue.toUpperCase().indexOf("BHARAT-" + filter) > -1 ||
                txIdValue.toUpperCase().indexOf(filter) > -1 ||
                nameValue.toUpperCase().indexOf(filter) > -1 ||
                dateValue.indexOf(filter) > -1
            ) {
                tr[i].style.display = "";  // Show matching rows
                visibleRows++;  // Increment visible rows counter
            } else {
                tr[i].style.display = "none";  // Hide non-matching rows
            }
        }

        // Show row count only if filter is applied
        var rowCountDiv = document.getElementById("rowCount");
        if (filter) {
            rowCountDiv.style.display = "block";
            rowCountDiv.innerHTML = "Filtered Rows: " + visibleRows;
        } else {
            rowCountDiv.style.display = "none";
        }
    }
</script>


            
            
       
 
