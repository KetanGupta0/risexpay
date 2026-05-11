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

if (isset($_GET['accno'])) {
    $accno = $_GET['accno'];

    // Updated query with JOIN to get username from newusr table
    $query = "SELECT lw.*, nu.uname 
              FROM load_wallet lw
              JOIN newusr nu ON lw.usr_id = nu.id
              WHERE lw.deposit_bank = ?
              ORDER BY lw.add_at DESC";

    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $accno);
    $stmt->execute();
    $result = $stmt->get_result();

    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }

    $stmt->close();
} else {
    echo "<p>No account number provided.</p>";
}
?>


    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">Unclamied Payment on this Account <?php echo $accno ?></h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
        <?php
$sql = mysqli_query($con, "SELECT deposit_bank, COUNT(*) as count FROM load_wallet WHERE deposit_bank = '$accno' GROUP BY deposit_bank");
$totalTransactions = 0; // Initialize a variable to hold the total transactions

while ($row = mysqli_fetch_assoc($sql)) {
    $totalTransactions += $row['count']; // Sum up the counts for total transactions
}
?>
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary"> <a href="viewacc.php" class='btn btn-info'> Go back </a>
            </h6>
  </div>
  <div class="col-md-6 text-right">
    <h6 class="m-0 font-weight-bold text-info">Total Transactions: <?= $totalTransactions; ?></h6>
  </div>
</div>

    </div>



<div class="card-body">
           <?php
// Function to check file existence in multiple directories
function getFilePath($filename) {
    $paths = [
        "payslip/$filename"
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path; // Return the first valid path
        }
    }
    return "path/to/placeholder.jpg"; // Fallback to a placeholder if not found
}

?>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Added_at</th>
                    <th>Payinfo</th>
                    <th>Payslip</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
         <tbody>
    <?php if (!empty($transactions)): ?>
        <?php foreach ($transactions as $index => $transaction): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= htmlspecialchars($transaction['add_at']); ?></td>
                
                <td>
                <b>Paydate:</b> <?= htmlspecialchars($transaction['paydate']); ?><br>
                <b>Name:</b> <?= htmlspecialchars($transaction['uname']); ?><br>
                <b>RefNo:</b> <?= htmlspecialchars($transaction['refno']); ?><br>
                <b>Amount:</b> ₹<?= htmlspecialchars($transaction['amount']); ?><br>
                <b>mode:</b> ₹<?= htmlspecialchars($transaction['paymode']); ?>
                </td>
                
                <td>
                <a href="<?= htmlspecialchars(getFilePath($transaction['payslip'])); ?>" target="_blank" class="image-popup">
                    <img src="<?= htmlspecialchars(getFilePath($transaction['payslip'])); ?>" width="50" height="50" alt="payslip">
                </a>
            </td>
                
               <td>
                <?php if ($transaction['status'] == 'Pending'): ?>
                    <form id="transaction-form-<?= $transaction['id']; ?>" method="POST">
                        <input type="hidden" name="usr_id" value="<?= htmlspecialchars($transaction['usr_id']); ?>">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($transaction['id']); ?>">
                        <button type="submit" name="action" value="accept" class="btn btn-success btn-sm" onclick="submitForm('accept', <?= $transaction['id']; ?>)">Accept</button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm" onclick="submitForm('reject', <?= $transaction['id']; ?>)">Reject</button>
                    </form>
                <?php else: ?>
                    <?php if ($transaction['status'] == 'SUCCESS'): ?>
                        <span class="badge badge-success">Approved</span>
                    <?php elseif ($transaction['status'] == 'Failed'): ?>
                        <span class="badge badge-danger">Rejected</span>
                    <?php else: ?>
                        <span class="badge badge-secondary"><?= htmlspecialchars($transaction['status']); ?></span>
                    <?php endif; ?>
                <?php endif; ?>
            </td>


            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center">No transactions found for this account.</td>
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

<script>
    function submitForm(action, transactionId) {
        event.preventDefault();

        // Get the form data
        var form = document.getElementById('transaction-form-' + transactionId);
        var formData = new FormData(form);
        formData.append('action', action);

        // Send an AJAX request to the server
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'settle_wallet_status.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Display success alert
                alert(xhr.responseText); // Show the response message
                location.reload(); // Refresh the page
            }
        };
        xhr.send(formData);
    }
</script>


