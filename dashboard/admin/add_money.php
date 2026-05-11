<?php
include('header.php');
?>
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">Add Money</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
    </div>
     <?php
 $query = "
  SELECT newusr.id, newusr.usr_id, newusr.uname,newusr.add_date, newusr.email,  newusr.pass, newusr.status, newusr.pin,

           -- ALL payin
        COALESCE(SUM(add_money.total_amt), 0) as total_amt_add_money,
        COALESCE(SUM(sabpaisa.amt), 0) as total_amt_sabpaisa,
        COALESCE(SUM(admin_account_txn.amt), 0) as total_amt_admin_account_txn,
        COALESCE(SUM(bharatpayments.amount), 0) as payin_v1,
         COALESCE(load_wallet.amount, 0) AS  total_load_wallet,
      
        
        -- ALL payout
        COALESCE(SUM(deduct_money.total_amt), 0) as total_amt_deduct_money,
        COALESCE(SUM(manual_settle_acn_txn.amount), 0) as total_amt_manual_settle_acn_txn,
        COALESCE(SUM(tpipay.amt), 0) as total_amt_tpipay,
        COALESCE(anv_payout.amt, 0) AS total_amt_anv_payout,
        COALESCE(SUM(verification.amt), 0) as total_amt_verification,

        (
            COALESCE(add_money.total_amt, 0) +
            COALESCE(sabpaisa.amt, 0) +
            COALESCE(admin_account_txn.amt, 0) +
            COALESCE(bharatpayments.amount, 0)+
            COALESCE(load_wallet.amount, 0)
        ) - 
        (
            COALESCE(deduct_money.total_amt, 0) +
            COALESCE(manual_settle_acn_txn.amount, 0) +
            COALESCE(tpipay.amt, 0) +
             COALESCE(anv_payout.amt, 0) +
            COALESCE(verification.amt, 0)
            
        ) as final_amount
        
   FROM newusr
    
    LEFT JOIN (
        SELECT usr_id, SUM(total_amt) AS total_amt
        FROM add_money
        GROUP BY usr_id
    ) add_money ON newusr.id = add_money.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM sabpaisa
        WHERE claim = 1 AND status = 'SUCCESS'
        GROUP BY usr_id
    ) sabpaisa ON newusr.id = sabpaisa.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM admin_account_txn
        WHERE status = 'SUCCESS'
        GROUP BY usr_id
    ) admin_account_txn ON newusr.id = admin_account_txn.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM bharatpayments
        WHERE status = 'SUCCESS' AND settlement = 1
        GROUP BY usr_id
    ) bharatpayments ON newusr.id = bharatpayments.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(total_amt) AS total_amt
        FROM deduct_money
        GROUP BY usr_id
    ) deduct_money ON newusr.id = deduct_money.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM manual_settle_acn_txn
        WHERE status IN ('SUCCESS', 'Processing')
        GROUP BY usr_id
    ) manual_settle_acn_txn ON newusr.id = manual_settle_acn_txn.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM tpipay
        WHERE status = 'success'
        GROUP BY usr_id
    ) tpipay ON newusr.id = tpipay.usr_id
    
     LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM anv_payout
        WHERE status = 'success'
        GROUP BY usr_id
    ) anv_payout ON newusr.id = anv_payout.usr_id

    LEFT JOIN (
        SELECT usr_id, SUM(amt) AS amt
        FROM verification
        GROUP BY usr_id
    ) verification ON newusr.id = verification.usr_id
    
      LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM load_wallet
        WHERE status = 'SUCCESS'
        GROUP BY usr_id
    ) load_wallet ON newusr.id = load_wallet.usr_id
    
    GROUP BY newusr.id, newusr.usr_id, newusr.uname, newusr.email, newusr.pass, newusr.status;
    
";


    $stmt=$con->prepare($query);
    $stmt->execute();
    $result=$stmt->get_result();
    ?>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>#</th>
              <th>Client Id</th>
              <th>Client Name</th>
              <th>Client Email</th>
              <th>Balance</th>
              <th>Add_Money</th>
               <th>Total_add</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
             $usr_id = $row['id'];  
            $final_amount = $row['final_amount'];
            

            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['usr_id']; ?></td>
              <td><?= $row['uname']; ?></td>
              <td><?= $row['email']; ?></td>
              <td><?= number_format((float)$final_amount, 2, '.', '') ?></td>
             
            <td>
                    <form id="addForm" action="add_money.php" method="post">
                        <!-- Hidden input field for user ID -->
                        <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                        
                        <!-- Input field for amount -->
                        <!--<input type="text" class="form-control" id="amount" name="amount" placeholder="Amount Added" required>-->
                        
                        <!-- Button to trigger modal -->
                        <!--<button type="button" class="btn btn-primary" onclick="openModal()">Submit</button>-->
                        
                        <div class="input-group mb-3">
                        <input type="number" class="form-control" id="amount_<?= $row['id'] ?>" name="amt" placeholder="Amount" required>
                        <div class="input-group-append">
                             <button type="button" class="btn btn-success" onclick="openModal(<?= $row['id'] ?>)">
                                 <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>
                    
                    
                    </form>
              </td>
 <td><?= number_format((float)$row['total_amt_add_money'], 2, '.', '') ?></td>

              
              <!-- Button trigger modal -->



            </tr>
            <?php } ?>
            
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


<!-- Bootstrap Bundle with Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal -->
<div class="modal fade" id="reasonModal" tabindex="-1" aria-labelledby="reasonModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reasonModalLabel">Enter Reason for Add</h5>
      </div>
      <div class="modal-body">
        <form id="reasonForm" method="POST" action="add_money.php">
          <input type="hidden" id="modalAmount" name="amt">
          <input type="hidden" id="modalUserId" name="usr_id">

          <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <input type="text" class="form-control" id="reason" name="reason" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="submitForm()">Submit</button>
      </div>
    </div>
  </div>
</div>

<script>
function openModal(userId) {
    const amountInput = document.getElementById(`amount_${userId}`);
    const amount = amountInput ? amountInput.value : null;

    if (!amount || amount <= 0) {
        alert('Amount should be greater than 0.');
        return;
    }

    document.getElementById('modalAmount').value = amount;
    document.getElementById('modalUserId').value = userId;

    const myModal = new bootstrap.Modal(document.getElementById('reasonModal'));
    myModal.show();
}

function submitForm() {
    const reason = document.getElementById('reason').value.trim();

    if (reason === '') {
        alert('Please enter a reason for the add');
        return;
    }

    document.getElementById('reasonForm').submit(); // ✅ Correct form submission
}
</script>



<?php
include('connection.php'); // Ensure this file includes your database connection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $usr_id = $_POST['usr_id'];
    $amount = $_POST['amt'];
    $reason = $_POST['reason']; // New reason input from modal
    $txn_id = rand(10000, 99999);
   date_default_timezone_set('Asia/Kolkata'); // Set to your desired timezone
    $today = date('Y-m-d H:i:s'); // Get today's date and time in 'YYYY-MM-DD HH:MM:SS' format


    // Check if the amount is positive and greater than 1
    if ($amount <= 0 || $amount < 1) {
        echo "<script>alert('Amount should be greater than 0 .$usr_id.');</script>";
    } else {
        // Insert into add_money table
        $stmt = $con->prepare("INSERT INTO add_money (usr_id, total_amt,add_date,txn_id,reason) VALUES (?, ?, ?, ?,?)");
        $stmt->bind_param("idsss", $usr_id, $amount,$today,$txn_id,$reason);

        if ($stmt->execute()) {
            echo "<script>alert('Money Added Successfully');</script>";
            echo '<script>window.location="add_money.php"</script>';
        } else {
            echo "Error adding amount: " . $conn->error;
        }

        $stmt->close();
    }
}
?>

