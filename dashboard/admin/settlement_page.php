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
// Include database connection file
include('connection.php'); // Make sure to include your actual database connection file

// Check if 'accno' parameter is set in the URL
if (isset($_GET['accno'])) {
    $accno = $_GET['accno'];

    // Prepare the SQL query to fetch data from admin_account_txn based on accno
    $query = "SELECT * FROM admin_account_txn WHERE accno = ? AND status != 'Failed' ORDER BY date_at DESC";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $accno); // 's' indicates the type is string
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all results into an array
    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
    
    // Close the statement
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
$sql = mysqli_query($con, "SELECT accno, COUNT(*) as count FROM admin_account_txn WHERE accno = '$accno' GROUP BY accno");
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
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>date_at	</th>
                    <th>email</th>
                    <th>txnid</th>
                    <th>Amount</th>
                    <th>Action</th>
                    
                </tr>
            </thead>
         <tbody>
    <?php if (!empty($transactions)): ?>
        <?php foreach ($transactions as $index => $transaction): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= $transaction['date_at']; ?></td>
                <td><?= htmlspecialchars($transaction['email']); ?></td>
                <td><?= htmlspecialchars($transaction['txnid']); ?></td>
                <td><?= htmlspecialchars($transaction['amt']); ?></td>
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
                        <span class="badge badge-success"><?= htmlspecialchars($transaction['status']); ?></span>
                    <?php elseif ($transaction['status'] == 'Failed'): ?>
                        <span class="badge badge-danger"><?= htmlspecialchars($transaction['status']); ?></span>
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
        xhr.open('POST', 'settle_admin_accont.php', true);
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


