<?php
include('connection.php');
session_start();
$user_id = $_SESSION['id'];

$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : null;
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : null;

// Adjust to_date to include the entire day if it's provided
if ($to_date) {
    $to_date .= ' 23:59:59';
}


$query = "SELECT * FROM bharatpayments WHERE usr_id = ? AND status = 'SUCCESS'";
$params = [$user_id];

if ($from_date && $to_date) {
    $query .= " AND date_at BETWEEN ? AND ?";
    $params[] = $from_date;
    $params[] = $to_date;
} elseif ($from_date) {
    $query .= " AND date_at >= ?";
    $params[] = $from_date;
} elseif ($to_date) {
    $query .= " AND date_at <= ?";
    $params[] = $to_date;
}

$query .= " ORDER BY date_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat("s", count($params)), ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="card mb-4">
    <div class="card-body">
        <div class="table-responsive" style=" max-height: 450px; overflow-y: auto;">
            <table id="myTable" class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date Time</th>
                        <th>Order Id</th>
                        <th>Bank RRN</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Settlement</th>
                        <!--<th>Dispute</th>-->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $serial = 1;
                    while($row = $result->fetch_assoc()) { 
                        
                        $createdDate = new DateTime($row['date_at']);
                        // $createdDate->setTimezone(new DateTimeZone('Asia/Kolkata'));

                    ?>
                    <tr>
                        <td><?= $serial++; ?></td>
                        <td><?= $createdDate->format('Y-m-d H:i:s'); ?></td>
                        <td><?= $row['orderId']; ?></td>
                         <td><?= $row['utr']; ?></td>
                         <td><?= $row['amount']; ?></td>
                        <td>
                        <?php if ($row['status'] === 'SUCCESS'): ?>
                            <span class="badge badge-success font-weight-bold">SUCCESS</span>
                        <?php elseif ($row['status'] === 'PENDING'): ?>
                            <span class="badge badge-danger font-weight-bold">FAILED</span>
                        <?php elseif ($row['status'] === 'Failed'): ?>
                            <span class="badge badge-danger font-weight-bold">FAILED</span>
                        <?php else: ?>
                            <?= $row['status']; ?>
                        <?php endif; ?>
                    </td>
                    
                     <td>
                            <?php 
                            if ($row['settlement'] === '1') : ?>
                                <span class="badge badge-success font-weight-bold">Settled</span>
                            <?php 
                            elseif ($row['settlement'] === '0' && $row['status'] === 'SUCCESS') : ?>
                                <span class="badge badge-info font-weight-bold">Processing</span>
                            <?php 
                            elseif ($row['settlement'] === '0' && ($row['status'] === 'Pending' || $row['status'] === 'PENDING')) : ?>
                                <span class="badge badge-danger font-weight-bold">Failed</span>
                            <?php 
                            endif; ?>
                        </td>
                            <!--<td>-->
                            <!--  <a -->
                            <!--    href="javascript:void(0);" -->
                            <!--    class="badge badge-danger" -->
                            <!--    onclick="submitDispute(-->
                            <!--      <?= $_SESSION['id'] ?>, -->
                            <!--      '<?= $_SESSION['uname'] ?>', -->
                            <!--      '<?= $row['date_at'] ?>', -->
                            <!--      '<?= $row['orderId'] ?>', -->
                            <!--      '<?= $row['utr'] ?>', -->
                            <!--      <?= $row['amount'] ?>-->
                            <!--    )" style="text-decoration:none">-->
                            <!--    Dispute-->
                            <!--  </a>-->
                            <!--</td>-->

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
// Function to download the table data as an Excel file with AutoFit column width
function downloadTableAsExcel() {
    var table = document.getElementById("myTable"); // Get the table
    var rows = table.querySelectorAll("tr");
    var data = [];

    // Loop through rows and extract cell data
    rows.forEach(function(row) {
        var rowData = [];
        var cells = row.querySelectorAll("th, td");
        cells.forEach(function(cell) {
            rowData.push(cell.textContent.trim());
        });
        data.push(rowData);
    });

    // Create a workbook and worksheet
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.aoa_to_sheet(data);

    // Add worksheet to workbook
    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

    // Apply column AutoFit (best-fit width for each column)
    const colWidths = data[0].map((_, colIndex) =>
        Math.max(...data.map(row => (row[colIndex] || "").toString().length))
    );
    ws["!cols"] = colWidths.map(w => ({ wch: w + 2 })); // Add some padding

    // Export to Excel
    XLSX.writeFile(wb, "payinv1_data.xlsx");
}
</script>



<script>
    function submitDispute(usr_id, name, txn_date, txn_id, utr_number, amount) {
  // Prepare the data to send
  const data = new URLSearchParams();
  data.append("usr_id", usr_id);
  data.append("name", name);
  data.append("txn_date", txn_date);
  data.append("txn_id", txn_id);
  data.append("utr", utr_number);
  data.append("amt", amount);

  // Create AJAX request
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "insert_dispute.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        // Successfully inserted
        alert("Dispute submitted successfully!");
      } else {
        // Error occurred
        alert("Failed to submit dispute. Please try again.");
      }
    }
  };

  // Send the request
  xhr.send(data.toString());
}

</script>



<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/datatables-demo.js"></script>
