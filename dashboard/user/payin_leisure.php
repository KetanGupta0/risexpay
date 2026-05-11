<?php include'header.php' ?>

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
// Include the database connection
include('connection.php');

// Start session to get the user ID
session_start();
$user_id = $_SESSION['id'];
$mid= $_SESSION['mid'];



// Query to fetch required data from sabpaisa
$query1 = "
    SELECT DATE_FORMAT(txn_date, '%Y-%m-%d %H:%i:%s') AS date, amt AS amt, client_txnid AS txn_id, 'payin_unsettle' AS reason FROM sabpaisa WHERE usr_id = ? AND claim=0  ORDER BY  txn_date DESC
";



// Query to fetch required data from payin_v6
$query2 = "
    SELECT DATE_FORMAT(date_at, '%Y-%m-%d %H:%i:%s') AS date, amt AS amt, txnid AS txn_id , 'admin_accn_unsettle' AS reason FROM admin_account_txn WHERE usr_id = ? AND status='Pending' ORDER BY  date_at DESC
";


// Query to fetch required data from payin_v1
$query3 = "
    SELECT DATE_FORMAT(date_at, '%Y-%m-%d %H:%i:%s') AS date, amount AS amt, pay_bal AS camt, orderId AS txn_id  , 'payinv1_unsettle' AS reason, commission AS commission FROM bharatpayments WHERE usr_id = ? AND status='SUCCESS' AND settlement= 0  ORDER BY  date_at DESC
";







// Prepare and execute the first query
$stmt1 = $conn->prepare($query1);
$stmt1->bind_param('i', $user_id);
$stmt1->execute();
$result1 = $stmt1->get_result();



// Prepare and execute the second query
$stmt2 = $conn->prepare($query2);
$stmt2->bind_param('i', $user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();

// Prepare and execute the third query
$stmt3 = $conn->prepare($query3);
$stmt3->bind_param('i', $user_id);
$stmt3->execute();
$result3 = $stmt3->get_result();



// Merge the results
$transactions = [];
while ($row = $result1->fetch_assoc()) {
    $transactions[] = $row;
}

while ($row = $result2->fetch_assoc()) {
    $transactions[] = $row;
}
while ($row = $result3->fetch_assoc()) {
    $transactions[] = $row;
}

// Sort the transactions by date in descending order (latest date first)
usort($transactions, function ($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

?>

<?php
// Total number of transactions
$total_transactions = count($transactions);

?>




      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">Payin Leisure</div>
                 <div class="card-body">
                     
                            <div class="row">
                    <div class="col-md-8">
                       <!-- Begin Page Content -->
                       <p>Total unclaimed transaction till date: <?php echo $total_transactions; ?> </p>  
                    </div>
                </div>
                
                    <div class="container">
                 <div class="row d-flex align-items-center">
                <div class="col-md-2">
                    <label for="fromDate" class="form-label">From Date:</label>
                    <input type="date" id="fromDate" class="form-control" required>
                </div>
                <div class="col-md-2">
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
                <!--<div class="col-md-4 mt-4">-->
                <!--    <input type="text" class="form-control" id="searchInput" onkeyup="filterTable()" placeholder="Search Here..">-->
                <!--    <div id="rowCount" style="display: none;">Filtered Rows: 0</div>-->
                <!--</div>-->
               
            </div>

            </div>
            
                 
                    <div class="row mb-2">
                    <div class="col-md-8">
                        <div id="recordCount" class="p-3"></div>
                    </div>
                </div>
            
                
        <div class="table-responsive">
            <table  id="myTable" class="table table-bordered table-hover table-striped rounded shadow-lg">
                <thead class="thead-light">
                    <tr>
                        <th>Date</th>
                        <th>TXN_ID</th>
                        <th>Amount</th>
                        <th>Fees</th>
                        <th>Credit Amount</th>
                        <th>Remarks</th>
                        <th>Total Unsettled Amount</th>
                    </tr>
                </thead>
                <tbody>
            <?php
            // Reverse the transactions array to calculate running balance
            $transactions_reversed = array_reverse($transactions);
        
            // Initialize an array to store the running balances for each transaction
            $balances = [];
            $running_balance = 0;
        
            foreach ($transactions_reversed as $index => $transaction) {
                $current_amount = !empty($transaction['amt']) ? $transaction['amt'] : $transaction['debit_amt'];
                $is_deduction = in_array($transaction['reason'], ['payout', 'VA_account_creation','bulk_payout','admin_deduct', 'api_payout']);
        
                if ($is_deduction) {
                    $running_balance -= $current_amount;
                } else {
                    $running_balance += $current_amount;
                }
        
                // Store the running balance for this transaction
                $balances[$index] = number_format($running_balance, 2);
            }
        
            // Display the transactions in the original order
            foreach ($transactions as $index => $transaction) {
        
                $current_balance = $balances[array_key_last($balances) - $index];
        
                // Determine the amount for the current transaction
                $current_amount = !empty($transaction['amt']) ? $transaction['amt'] : $transaction['debit_amt'];
        
                // Initialize the additional amount display variable
                $additional_amount_display = '-';
        
                // If the reason is not 'admin_deduct' and not 'VA_account_creation', calculate and format additional amount display
                if ($transaction['reason'] !== 'admin_deduct' && $transaction['reason'] !== 'VA_account_creation') {
                    $additional_value = 1.0062;
                    $actual_amount = $transaction['debit_amt'] / $additional_value;
                    $additional_amount_display = $transaction['debit_amt'] - $actual_amount;
                    $additional_amount_display = number_format($additional_amount_display, 4);
                    $additional_amount_display = ($additional_amount_display == '0.0000') ? '-' : $additional_amount_display;
                }
            ?>
            <tr style="
                <?php 
                    if (!empty($transaction['amt'])) {
                        echo 'table-success'; // Green for amt
                    } 
                ?>
            ">
                <td><?php echo date('Y-m-d H:i:s', strtotime($transaction['date'])); ?></td>
                <td><?php echo isset($transaction['txn_id']) ? $transaction['txn_id'] : rand(10000, 99999); ?></td>
                <td><?php echo $transaction['camt']; ?></td> 
                <td>  <?php echo $transaction['commission'] == 0 ? '-' : $transaction['commission']; ?></td> 
                <td><?php echo $transaction['amt']; ?></td> 
                <td><?php echo $transaction['reason']; ?></td>
                <td><?php echo $current_balance; ?></td> <!-- Running balance -->
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
            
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