<?php
include('header.php');
?>

<style>
.user-card {
  background: linear-gradient(135deg, #fdfbfb, #ebedee);
  transition: all 0.3s ease;
  border-radius: 16px;
}
.user-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}
.user-card h5 {
  color: #2c3e50;
}
.hold-input, .release-input {
  border-radius: 8px 0 0 8px;
  border: 1px solid #ccc;
}
.hold-input:focus, .release-input:focus {
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}
.btn-warning {
  border-radius: 0 8px 8px 0;
  background: linear-gradient(135deg, #fbc531, #f5a623);
  border: none;
}
.btn-success {
  border-radius: 0 8px 8px 0;
  background: linear-gradient(135deg, #38ef7d, #11998e);
  border: none;
}
.btn-success:hover, .btn-warning:hover {
  transform: scale(1.05);
}
.badge.bg-primary {
  background: linear-gradient(135deg, #4facfe, #00f2fe);
}
</style>



<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">User Utilils</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
    </div>
     <?php
 $query = "
  SELECT newusr.id, newusr.usr_id, newusr.uname,newusr.add_date, newusr.email,  newusr.pass, newusr.status, newusr.pin,newusr.hold_amount,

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
            
        ) - COALESCE(newusr.hold_amount, 0) as final_amount
        
   FROM  newusr
    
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
  <div class="row g-4">
    <?php 
    $serial = 1;
    while($row = $result->fetch_assoc()){ 
      $usr_id = $row['id'];  
      $final_amount = $row['final_amount'];
      $hold_amount = $row['hold_amount'];
    ?>
    
   <div class="col-xl-4 col-lg-6 col-md-12">
  <div class="user-card shadow-sm border-0 p-4 rounded-4 position-relative">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0"><?= htmlspecialchars($row['uname']); ?></h5>
      <span class="badge bg-primary">#<?= $serial++; ?></span>
    </div>

    <p class="mb-1 text-muted small">Main Balance</p>
    <h4 class="fw-bold text-dark mb-3">₹ <?= number_format((float)$final_amount, 2, '.', '') ?></h4>

    <form method="POST" onsubmit="return confirmHoldRelease(this)">
      <input type="hidden" name="usr_id" value="<?= $usr_id ?>">

      <!-- Hold Section -->
      <div class="mb-3">
        <label class="text-muted small mb-1">Amount to Hold</label>
        <div class="input-group">
          <input type="number" class="form-control hold-input" name="hold_amt" placeholder="Enter hold amount" min="1" step="0.01">
          <button type="submit" name="hold_action" value="hold" class="btn btn-warning fw-bold text-dark">Hold</button>
        </div>
      </div>

      <!-- Current Hold + Release Section -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
          <p class="mb-1 text-muted small">Current Hold</p>
          <h5 class="text-danger fw-semibold mb-0">₹ <?= number_format((float)$hold_amount, 2, '.', '') ?></h5>
        </div>
      </div>

      <div class="mt-3">
        <label class="text-muted small mb-1">Amount to Release</label>
        <div class="input-group">
          <input type="number" class="form-control release-input" name="release_amt" placeholder="Enter release amount" min="1" step="0.01">
          <button type="submit" name="hold_action" value="release" class="btn btn-success fw-bold text-white">Release</button>
        </div>
      </div>
    </form>
  </div>
</div>

    
    
    <?php } ?>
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
function confirmHoldRelease(form) {
  const action = form.querySelector('button[name="hold_action"][type="submit"]:focus')?.value;
  const holdValue = parseFloat(form.querySelector('input[name="hold_amt"]').value || 0);
  const releaseValue = parseFloat(form.querySelector('input[name="release_amt"]').value || 0);

  if (action === 'hold') {
    if (!holdValue || holdValue <= 0) {
      alert("Please enter a valid hold amount.");
      return false;
    }
    return confirm(`Are you sure you want to hold ₹${holdValue.toFixed(2)} from this user?`);
  }

  if (action === 'release') {
    if (!releaseValue || releaseValue <= 0) {
      alert("Please enter a valid release amount.");
      return false;
    }
    return confirm(`Are you sure you want to release ₹${releaseValue.toFixed(2)} back to this user?`);
  }

  return false;
}
</script>


<?php
include('connection.php'); // Ensure this file includes your database connection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usr_id = intval($_POST['usr_id']);
    $hold_amt = isset($_POST['hold_amt']) ? floatval($_POST['hold_amt']) : 0;
    $release_amt = isset($_POST['release_amt']) ? floatval($_POST['release_amt']) : 0;
    $action = $_POST['hold_action'] ?? '';

    if ($action === 'hold' && $hold_amt > 0) {
        $stmt = $con->prepare("UPDATE newusr SET hold_amount = hold_amount + ? WHERE id = ?");
        $stmt->bind_param("di", $hold_amt, $usr_id);
        $stmt->execute();
        echo "<script>alert('₹{$hold_amt} held successfully!'); window.location='usr_hold.php';</script>";
    } 
    elseif ($action === 'release' && $release_amt > 0) {
        // Fetch current hold amount
        $res = $con->query("SELECT hold_amount FROM newusr WHERE id = $usr_id");
        $row = $res->fetch_assoc();
        $current_hold = $row['hold_amount'] ?? 0;

        // Prevent releasing more than held
        if ($release_amt > $current_hold) {
            echo "<script>alert('Cannot release more than held amount!'); window.location='usr_hold.php';</script>";
        } else {
            $stmt = $con->prepare("UPDATE newusr SET hold_amount = hold_amount - ? WHERE id = ?");
            $stmt->bind_param("di", $release_amt, $usr_id);
            $stmt->execute();
            echo "<script>alert('₹{$release_amt} released successfully!'); window.location='usr_hold.php';</script>";
        }
    }
}


?>

