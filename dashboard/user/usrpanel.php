<?php include'header.php' ?>


<!-- Extra for modal and effect -->

  <style>
    .my_modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .close {s
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close:hover,
    .close:focus {
      color: #000;
      text-decoration: none;
    }
    
 

</style>

<?php
// Start session to access SESSION variables
session_start();

$usr_id = $_SESSION['id'];

// SQL query to fetch modal_status based on usr_id
$sql = "SELECT modal_status FROM newusr WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usr_id);  // 'i' for integer
$stmt->execute();
$stmt->bind_result($modal_status);

// Check if the result is found
if ($stmt->fetch()) {
    // Display modal only if modal_status is 1
    if ($modal_status == 1) {
 echo '
<!-- Welcome Modal -->
<div id="welcomeModal" class="my_modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" 
      style="background-color: #fff; margin: 10% auto; padding: 25px; border: 1px solid #ccc;
             width: 80%; text-align: center; border-radius: 10px; 
             box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);">

      <div class="modal-body">

        <!-- Welcome Message -->
        <h1 style="color: #007bff; font-size: 2em; font-family: Poppins, sans-serif; font-weight: 700; margin-bottom: 10px;">
          Welcome to <span style="color: #e67e22;">RiseXpay</span> 🎉
        </h1>

        <p style="color: #2c3e50; font-size: 1.2em; font-family: Poppins, sans-serif; margin-bottom: 20px;">
          Complete your <strong>KYC</strong> to activate your account and start using Payin and Payout services.
          Please fill all your details carefully for faster KYC approval.
        </p>

        <!-- Transaction Icons Section -->
        <div style="display: flex; justify-content: center; align-items: center; gap: 40px; flex-wrap: wrap; margin: 25px 0;">
          <div style="text-align: center;">
            <i class="fa-solid fa-arrow-down" style="font-size: 2.2em; color: #27ae60;"></i>
            <p style="margin-top: 5px; font-weight: 600;">Payin</p>
          </div>
          <div style="text-align: center;">
            <i class="fa-solid fa-arrow-up" style="font-size: 2.2em; color: #e74c3c;"></i>
            <p style="margin-top: 5px; font-weight: 600;">Payout</p>
          </div>
          <div style="text-align: center;">
            <i class="fa-solid fa-wallet" style="font-size: 2.2em; color: #f39c12;"></i>
            <p style="margin-top: 5px; font-weight: 600;">Balance</p>
          </div>
          <div style="text-align: center;">
            <i class="fa-solid fa-receipt" style="font-size: 2.2em; color: #2980b9;"></i>
            <p style="margin-top: 5px; font-weight: 600;">Transactions</p>
          </div>
        </div>

        <!-- Thank You Note -->
        <p style="color: #555; font-size: 1.1em; margin-top: 20px; font-family: Poppins, sans-serif;">
          Thank you for choosing <strong>RiseXpay</strong>.  
          We\'re excited to have you onboard — let\'s make every transaction smooth and secure! 🚀
        </p>
        
        <!-- Close button -->
        <button id="closeModal" style="margin-top: 25px; background-color: #3498db; color: #fff; 
          padding: 10px 25px; border: none; border-radius: 6px; font-size: 1em; cursor: pointer;">
          Close
        </button>

      </div>
    </div>
  </div>
</div>
';

    }
} else {
    echo "User not found.";
}

// Close connection
$stmt->close();
$conn->close();
?>


<script>
// Show modal on page load
window.onload = function () {
  const modal = document.getElementById("welcomeModal");
  const closeBtn = document.getElementById("closeModal");

  // Display the modal (it will be displayed if modal_status is 1)
  if (modal) {
    modal.style.display = "block";

    // Close modal when 'x' is clicked and update modal status
    closeBtn.onclick = function () {
      modal.style.display = "none";

      // Send AJAX request to update modal_status to 0
      updateModalStatus(() => {
        // Stop snow effect
        christmasOverlaySnow.disable();

        // Stop fireworks effect
        fireworks.stopAnimation();
      });
    };
  }
};

// AJAX function to update modal status
function updateModalStatus(callback) {
  const usr_id = <?php echo $_SESSION['id']; ?>; // Get usr_id from session

  var xhr = new XMLHttpRequest();
  xhr.open("POST", "update_modal_status.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      // Log the response (optional)
      console.log(xhr.responseText);

      // Execute callback to stop effects
      if (typeof callback === "function") {
        callback();
      }
    }
  };

  xhr.send("usr_id=" + usr_id);
}

</script>


<!-- ---------------- -->

<?php
         include 'connection.php';
$user_id = $_SESSION['id']; // Replace with the actual user ID you want to filter by

$query_pay_link = "
    SELECT 
       newusr.id,newusr.usr_id,  newusr.uname, newusr.email,  
        newusr.pass,  newusr.status, newusr.pin,newusr.hold_amount,
        
        -- Payins
        COALESCE(add_money.total_amt, 0) AS total_amt_add_money,
        COALESCE(sabpaisa.amt, 0) AS total_amt_sabpaisa,
        COALESCE(admin_account_txn.amt, 0) AS total_amt_admin_account_txn,
        COALESCE(bharatpayments.amount, 0) AS payin_v1,
        COALESCE(load_wallet.amount, 0) AS  total_load_wallet,
        COALESCE(imb_orders.amount, 0) AS total_imb_payin,
        
        -- Payouts
        COALESCE(deduct_money.total_amt, 0) AS total_amt_deduct_money,
        COALESCE(manual_settle_acn_txn.amount, 0) AS total_amt_manual_settle_acn_txn,
        COALESCE(tpipay.amt, 0) AS total_amt_tpipay,
        COALESCE(anv_payout.amt, 0) AS total_amt_anv_payout,
        COALESCE(verification.amt, 0) AS total_amt_verification,

        -- Final Balance
        (
            COALESCE(add_money.total_amt, 0) +
            COALESCE(sabpaisa.amt, 0) +
            COALESCE(admin_account_txn.amt, 0) +
            COALESCE(bharatpayments.amount, 0) +
            COALESCE(load_wallet.amount, 0) +
            COALESCE(imb_orders.amount, 0)
        ) - (
            COALESCE(deduct_money.total_amt, 0) +
            COALESCE(manual_settle_acn_txn.amount, 0) +
            COALESCE(tpipay.amt, 0) +
            COALESCE(anv_payout.amt, 0) +
            COALESCE(verification.amt, 0)
        ) - COALESCE(newusr.hold_amount, 0) AS final_amount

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

    LEFT JOIN (
        SELECT usr_id, SUM(amount) AS amount
        FROM imb_orders
        WHERE status = 'COMPLETED' AND settled = 1
        GROUP BY usr_id
    ) imb_orders ON newusr.id = imb_orders.usr_id

    WHERE newusr.id = ?
    GROUP BY newusr.id, newusr.usr_id, newusr.uname, newusr.email, newusr.pass, newusr.status, newusr.pin
";
 
  $data = mysqli_query($conn, "SELECT wallet FROM newusr WHERE id ='$user_id'");
   $walletData = mysqli_fetch_assoc($data);
   $wallet = isset($walletData['wallet']) ? (float)$walletData['wallet'] : 0;
$stmt_pay_link = $conn->prepare($query_pay_link);
if ($stmt_pay_link) {
    $stmt_pay_link->bind_param("i", $user_id);
    $stmt_pay_link->execute();
    $result_pay_link = $stmt_pay_link->get_result();
    $row_pay_link = $result_pay_link->fetch_assoc();

    $total_balance = isset($row_pay_link['final_amount']) ? (float)$row_pay_link['final_amount'] : 0.0;
    // $total_balance = $total_balance +$wallet;
   $hold_balance =   isset($row_pay_link['hold_amount']) ? (float)$row_pay_link['hold_amount'] : 0.0;
    
} else {
    echo "Error preparing statement: " . $conn->error;
}

?>




      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            

            
<div class="container-fluid">
  <div class="row">
<!-- Dashboard Layout -->


<div class="container-fluid">
  <div class="row g-3">

    <!-- Column 1: Main Balance -->
<div class="col-md-4 col-sm-12">
  <div class="card balance-card shadow-sm h-100">
    <div class="card-body d-flex flex-column justify-content-between text-white">

      <!-- Top: Main Balance -->
      <div>
        <p class="mb-2 balance-title">Main Balance</p>
        <h2 class="balance-value mb-3">
          ₹ <?php echo htmlspecialchars(number_format($total_balance, 2)); ?>
        </h2>
      </div>
      
      <?php
      
      include 'connection.php';

    $user_id = $_SESSION['id']; // logged-in user
    
    // Fetch hold amount from deduct_money table
    $sql = "
        SELECT SUM(total_amt) AS hold_total 
        FROM deduct_money 
        WHERE usr_id = ? 
          AND reason LIKE 'hold%'";
          
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $row = $result->fetch_assoc();
    $hold_balances = $row['hold_total'] ?? 0;



      ?>

      <!-- Divider + Hold Amount -->
    <div class="hold-section mt-3 pt-3 border-top border-light border-opacity-25 w-100">
        <p class="mb-1 hold-title">Hold Amount</p>
        <h4 class="mb-0 hold-value">₹ <?php echo htmlspecialchars(number_format($hold_balances, 2)); ?></h4>
    </div>


      <!-- Background Icon -->
      <i class="typcn typcn-credit-card balance-icon"></i>
    </div>
  </div>
</div>



<?php
date_default_timezone_set('Asia/Kolkata');
$user_id = $_SESSION['id'];

$today = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));
$month_start = date('Y-m-01');

function fetchPayout($conn, $user_id, $start_date, $end_date) {

    // Only tpipay table
    $sql = "
        SELECT SUM(amt) AS total 
        FROM tpipay
        WHERE DATE(addedAt) BETWEEN ? AND ?
          AND usr_id = ?
          AND status = 'success'
          AND (reason='payout' OR reason='api_payout')
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $start_date, $end_date, $user_id);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] ?? 0;
}

// Fetch values
$today_total  = fetchPayout($conn, $user_id, $today, $today);
$week_total   = fetchPayout($conn, $user_id, $week_start, $today);
$month_total  = fetchPayout($conn, $user_id, $month_start, $today);
?>


    <!-- Column 3: Two small cards (Today Payin + Today Payout) -->
    <div class="col-md-4 col-sm-12">
      <div class="row g-3 h-100">




        <!-- Today Payout -->
      <!-- Today Total Payout -->
<div class="col-12">
  <div class="card small-card payout-card shadow-sm">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap">

      <!-- Text section -->
      <div>
        <p class="mb-1 card-title">Today Payout</p>
        <h5 class="mb-0 card-value">
          ₹ <?php echo htmlspecialchars(number_format($today_total, 2)); ?>
        </h5>
      </div>

      <!-- Icon -->
      <div class="icon-badge">
        <i class="typcn typcn-arrow-down-outline card-icon"></i>
      </div>
    </div>
  </div>
</div>

<div class="col-12">
  <div class="card small-card payout-card shadow-sm">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap">

      <!-- Text section -->
      <div>
        <p class="mb-1 card-title">This Week Payout</p>
        <h5 class="mb-0 card-value">
          ₹ <?php echo htmlspecialchars(number_format($week_total, 2)); ?>
        </h5>
      </div>

      <!-- Icon -->
      <div class="icon-badge">
        <i class="typcn typcn-arrow-down-outline card-icon"></i>
      </div>
    </div>
  </div>
</div>



      </div>
    </div>
    
      <div class="col-md-4 col-sm-12">
      <div class="row g-3 h-100">




        <!-- Today Payout -->
      <!-- Today Total Payout -->
<div class="col-12">
  <div class="card small-card payout-card shadow-sm">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap">

      <!-- Text section -->
      <div>
        <p class="mb-1 card-title">This  Month</p>
        <h5 class="mb-0 card-value">
          ₹ <?php echo htmlspecialchars(number_format($month_total, 2)); ?>
        </h5>
      </div>

      <!-- Icon -->
      <div class="icon-badge">
        <i class="typcn typcn-arrow-down-outline card-icon"></i>
      </div>
    </div>
  </div>
</div>





      </div>
    </div>

  </div>
</div>


<style>
/* === COLLECTION CARD === */
.collection-card {
  background: linear-gradient(135deg, #ff9a44, #fc6076); /* vibrant orange-pink blend */
  border-radius: 18px;
  border: none;
  overflow: hidden;
  position: relative;
  color: #fff;
  transition: all 0.3s ease;
}
.collection-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
}

/* Text Styles */
.collection-title {
  font-weight: 500;
  font-size: clamp(1rem, 1.2vw, 1.3rem);
  opacity: 0.95;
  letter-spacing: 0.3px;
  margin-bottom: 5px;
}

.collection-value {
  font-weight: 700;
  font-size: clamp(2rem, 3vw, 2.8rem);
  text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.25);
}

/* Icon Area */
.icon-wrapper {
  text-decoration: none !important;
}
.icon-circle {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 50%;
  padding: 12px 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
}
.icon-circle:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: scale(1.1);
  box-shadow: 0 0 15px rgba(255, 255, 255, 0.35);
}

.collection-icon {
  font-size: clamp(2.2rem, 3vw, 2.8rem);
  opacity: 0.9;
  color: #fff;
  transition: transform 0.3s ease;
}
.icon-circle:hover .collection-icon {
  transform: rotate(10deg);
}

/* Responsive behavior */
@media (max-width: 768px) {
  .collection-value {
    font-size: 1.9rem;
  }
  .collection-title {
    font-size: 1rem;
  }
}

/* === MAIN BALANCE CARD === */
.balance-card {
  background: linear-gradient(135deg, #6a11cb, #2575fc);
  border: none;
  border-radius: 18px;
  overflow: hidden;
  position: relative;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.balance-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0,0,0,0.2);
}

/* Titles */
.balance-title {
  font-weight: 500;
  font-size: clamp(1rem, 1.4vw, 1.2rem);
  opacity: 0.9;
  letter-spacing: 0.3px;
}

.hold-title {
  font-weight: 400;
  font-size: clamp(0.9rem, 1.2vw, 1rem);
  opacity: 0.85;
}

/* Values */
.balance-value {
  font-weight: 700;
  font-size: clamp(2rem, 3vw, 2.8rem);
  line-height: 1.2;
  text-shadow: 1px 1px 4px rgba(0,0,0,0.25);
}

.hold-value {
  font-weight: 600;
  font-size: clamp(1.2rem, 2vw, 1.5rem);
  color: #eaeaea;
}

/* Divider Section */
.hold-section {
  border-top: 1px solid rgba(255,255,255,0.3);
}

/* Icon */
.balance-icon {
  position: absolute;
  bottom: 15px;
  right: 20px;
  font-size: clamp(2.5rem, 4vw, 3rem);
  opacity: 0.25;
  color: #fff;
  filter: drop-shadow(0 0 8px rgba(255,255,255,0.2));
}

/* Hover glow animation */
.balance-card:hover .balance-icon {
  opacity: 0.4;
  filter: drop-shadow(0 0 12px rgba(255,255,255,0.35));
}

/* Responsive behavior */
@media (max-width: 768px) {
  .balance-value {
    font-size: 1.8rem;
  }
  .hold-value {
    font-size: 1.2rem;
  }
}



/* === TODAY PAYOUT CARD === */
.payout-card {
  background: linear-gradient(135deg, #ff512f, #dd2476); /* red-magenta gradient */
  color: #fff;
  border: none;
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  position: relative;
}
.payout-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
}

/* Text Styles */
.card-title {
  font-weight: 500;
  font-size: clamp(1rem, 1.2vw, 1.1rem);
  opacity: 0.9;
  letter-spacing: 0.3px;
}

.card-value {
  font-weight: 700;
  font-size: clamp(1.6rem, 2.4vw, 2rem);
  margin-top: 2px;
  text-shadow: 1px 1px 4px rgba(0,0,0,0.25);
}

/* Icon Design */
.icon-badge {
  background: rgba(255, 255, 255, 0.18);
  border-radius: 50%;
  padding: 10px 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}
.icon-badge:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: scale(1.05);
  box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
}

.card-icon {
  font-size: clamp(1.8rem, 2.2vw, 2.4rem);
  opacity: 0.9;
  color: #fff;
  transition: transform 0.3s ease;
}
.icon-badge:hover .card-icon {
  transform: rotate(-10deg);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .card-value {
    font-size: 1.6rem;
  }
  .card-icon {
    font-size: 1.8rem;
  }
}
</style>




<?php


$user_id = $_SESSION['id'];

// Prepare statement
$stmt = $conn->prepare("SELECT kyc FROM newusr WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
?>

<?php if ($row): ?>
    <?php $kyc = (int)$row['kyc']; ?>

    <?php if ($kyc === 0): ?>
        <div class="alert alert-warning text-center mt-3">
            <strong>Please complete your KYC verification to access payin and payout service.</strong><br>
            <a href="fill_kyc.php" class="btn btn-primary mt-2">Complete KYC</a>
        </div>
    
     <?php elseif ($kyc === 1): ?>
     
       <div class="alert alert-warning text-center mt-3">
            <strong>Kyc is in Process Please wait some time.</strong><br>
            <!--<a href="fill_kyc.php" class="btn btn-primary mt-2">Complete KYC</a>-->
        </div>

    <?php elseif ($kyc === 2): ?>
   
   <div class="container-fluid mt-4">
  <div class="row gx-4">

    <!-- Left Column: Load Wallet -->
    <!-- 🏦 Load Wallet Card -->
    <div class="col-lg-6 col-md-12 d-flex">
  <div class="card bank-card w-100 shadow-lg border-0 d-flex flex-column">
    <div class="card-header text-center text-white py-3 border-0">
      <h5 class="mb-0 fw-bold">💰 Load Wallet</h5>
      <small class="d-block text-white-50">Available 9:00 AM – 10:00 PM</small>
    </div>

    <div class="card-body d-flex flex-column justify-content-between align-items-center text-white p-4">
      <?php
      date_default_timezone_set('Asia/Kolkata');
      $currentTime = date('H:i');
      $startOff = '23:00';
      $endOn = '09:00';
      $isOffTime = ($currentTime >= $startOff || $currentTime < $endOn);
      ?>

      <?php if ($isOffTime): ?>
        <div class="alert alert-warning text-center fw-bold p-4 mt-3" role="alert">
          🚫 Load Wallet is <span class="text-danger">OFF</span> till 9:00 AM
        </div>
      <?php else: ?>

        <?php
        include('connection.php');
        $query = "SELECT accno, bank_name, ifsc, accname, qr_code FROM admin_account WHERE status = 'Active' LIMIT 1";
        $result = mysqli_query($conn, $query);
        ?>

        <?php if (mysqli_num_rows($result) > 0):
            $row = mysqli_fetch_assoc($result);
        ?>
        
        <div class="row w-100">

            <!-- LEFT: Account Details -->
            <div class="col-7">
              <div class="account-info-grid text-white">
                <div class="row g-3">

                  <div class="col-6">
                    <p class="label-text mb-1">Account Name</p>
                    <h5 class="main-value"><?= htmlspecialchars($row['accname']); ?></h5>
                  </div>

                  <div class="col-6">
                    <p class="label-text mb-1">Account Number</p>
                    <h5 class="main-value"><?= htmlspecialchars($row['accno']); ?></h5>
                  </div>

                  <div class="col-6">
                    <p class="label-text mb-1">IFSC Code</p>
                    <h5 class="main-value"><?= htmlspecialchars($row['ifsc']); ?></h5>
                  </div>

                  <div class="col-6">
                    <p class="label-text mb-1">Bank</p>
                    <h5 class="main-value text-uppercase"><?= htmlspecialchars($row['bank_name']); ?></h5>
                  </div>

                </div>
              </div>
            </div>

            <!-- RIGHT: QR IMAGE -->
            <div class="col-5 text-center d-flex flex-column justify-content-center align-items-center">

            <?php if (!empty($row['qr_code'])): ?>
        
                <!-- QR Image -->
                <img 
                    src="../admin/uploads/qr/<?= htmlspecialchars($row['qr_code']); ?>" 
                    alt="QR Code"
                    style="width:140px; height:140px; object-fit:contain; border:2px solid white; padding:5px; border-radius:10px; background:#ffffff;"
                >
        
                <!-- Pay Using QR Button -->
                <a href="../admin/uploads/qr/<?= htmlspecialchars($row['qr_code']); ?>" 
                   target="_blank"
                   class="btn btn-light text-dark fw-bold mt-3 px-4 py-2 rounded-pill">
                    📲 Pay Using QR
                </a>
        
            <?php else: ?>
        
                <span class="text-warning">QR Not Available</span>
        
            <?php endif; ?>
        
        </div>


        </div>

        <?php else: ?>
          <p class="text-center text-white-50 mt-4">No active account found.</p>
        <?php endif; ?>

        <!-- Load Wallet Button -->
        <div class="d-grid mt-4 w-100">
          <a href="load_wallet.php" class="btn btn-light fw-bold rounded-pill py-2">
            <span class="me-2">💳</span> Load Wallet
          </a>
        </div>

      <?php endif; ?>
    </div>
  </div>
</div>


    <!-- Right Column: Payin + Payout -->
    <div class="col-lg-6 col-md-12 d-flex">
        <!-- Payout Card -->
        <div class="card payout-card shadow-lg border-0 flex-fill" style="height:200px">
          <div class="card-body d-flex flex-column justify-content-between p-4 text-white">
            <div>
              <h5 class="fw-bold mb-2">Payout Services</h5>
              <small class="text-white-50">Instant transfer and settlements</small>
            </div>

            <div class="d-flex gap-3 flex-wrap justify-content-center">
              <?php if ($payout_status == 'active'): ?>
                <?php if ($payout_version == 'v1' && $user_id != 17): ?>
                  <a href="payout_v1.php" class="btn btn-light rounded-pill px-4 py-2 d-flex align-items-center gap-2">
                    <img src="https://cdn-icons-png.flaticon.com/512/7171/7171937.png" width="20"> 
                    <span class="fw-semibold text-danger">Payout V1</span>
                  </a>
                <?php elseif ($payout_version == 'v2' && $user_id != 17): ?>
                  <a href="payout_v2.php" class="btn btn-light rounded-pill px-4 py-2 d-flex align-items-center gap-2">
                    <img src="https://cdn-icons-png.flaticon.com/512/7171/7171937.png" width="20"> 
                    <span class="fw-semibold text-danger">Payout V2</span>
                  </a>
                <?php endif; ?>

                <a href="#" data-bs-toggle="modal" data-bs-target="#settlementModal" 
                   class="btn btn-warning rounded-pill px-4 py-2 d-flex align-items-center gap-2 fw-semibold">
                  <img src="https://cdn-icons-png.flaticon.com/512/272/272477.png" width="18">
                  <span>Manual Settlement</span>
                </a>
              <?php else: ?>
                <span class="text-white-50">Payout Deactivated</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
    </div>

  </div>
</div>

<style>
/* Load Wallet Gradient */
.bank-card {
  background: linear-gradient(135deg, #6a11cb, #2575fc);
  color: #fff;
  border-radius: 16px;
}



/* Balance layout fix */
.bank-card .card-body {
  padding: 2.5rem 2rem;
}

/* Button */
.bank-card .btn {
  font-size: clamp(1rem, 1.2vw, 1.05rem);
  font-weight: 600;
  transition: all .3s ease;
}
.bank-card .btn:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(255,255,255,0.3);
}

.account-info-grid {
  background: rgba(255,255,255,0.1);
  border-radius: 14px;
  padding: 1.5rem;
  backdrop-filter: blur(6px);
}

/* Label text */
.label-text {
  font-size: 0.85rem;
  opacity: 0.8;
  font-weight: 500;
  margin-bottom: 4px;
  color: #f0f0f0;
}

/* Values */
.main-value {
  font-size: 1.05rem;
  font-weight: 600;
  color: #fff;
  text-shadow: 0 1px 3px rgba(0,0,0,0.25);
  margin: 0;
  word-break: break-all;
}

/* Grid alignment */
.account-info-grid .col-6 {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

/* Spacing between rows on mobile */
@media (max-width: 768px) {
  .main-value {
    font-size: 1rem;
  }
  .label-text {
    font-size: 0.85rem;
  }
  .account-info-grid {
    padding: 1rem;
  }
}

/*.card {*/
/*  border-radius: 16px;*/
/*  transition: transform .3s ease, box-shadow .3s ease;*/
/*}*/
/*.card:hover {*/
/*  transform: translateY(-3px);*/
/*  box-shadow: 0 12px 28px rgba(0,0,0,0.15);*/
/*}*/

/* Load Wallet Gradient */
.bank-card {
  background: linear-gradient(135deg, #6a11cb, #2575fc);
  color: #fff;
}

/* Payin Gradient */
.payin-card {
  background: linear-gradient(135deg, #00b4db, #0083b0);
  color: #fff;
}

/* Payout Gradient */
.payout-card {
  background: linear-gradient(135deg, #ff512f, #dd2476);
  color: #fff;
}

/* Buttons */
.btn {
  transition: all .25s ease;
}
.btn:hover {
  transform: scale(1.04);
}

/* Inputs */
.form-control {
  border-radius: 10px;
  border: none;
  box-shadow: inset 0 1px 3px rgba(0,0,0,0.15);
}
.form-control:focus {
  box-shadow: 0 0 8px rgba(255,255,255,0.4);
}

/* Responsive */
@media (max-width: 992px) {
  .bank-card, .payin-card, .payout-card {
    margin-bottom: 1rem;
  }
}
</style>





    <?php else: ?>
        <div class="alert alert-info text-center mt-3">
            <strong>KYC Status Unknown.</strong>
        </div>
    <?php endif; ?>

<?php else: ?>
    <div class="alert alert-danger text-center mt-3">
        <strong>Error:</strong> User not found.
    </div>
<?php endif; ?>

  



<?php
session_start();
include 'connection.php';

$user_id = $_SESSION['id'];
$user_name = $_SESSION['uname'];

// Query to fetch the active account details
$query = "(
    SELECT bank_name, accn AS account_number, ifcs AS ifsc_code
    FROM kyc_details 
    WHERE usr_id = ? AND accn_status = 'Active'
) 
UNION
(
    SELECT bank_name, accno AS account_number, ifsc AS ifsc_code
    FROM manual_settl_accn_usr 
    WHERE usr_id = ? AND status = 'Active'
)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if there is an active account
$activeAccount = $result->fetch_assoc();
?>

<!-- Settlement Modal -->
<div class="modal fade" id="settlementModal" tabindex="-1" aria-labelledby="settlementModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-black" id="settlementModalLabel">Manual Settlement Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if ($activeAccount): ?>
                <!-- Account Details Section -->
                <div class="card mb-1">
                    <div class="card-body">
                        <h6 class="card-title text-primary  mb-2">Active Account Details</h6>
                         Activate another account <a href='manual_settlement.php'> Here </a>
                    <label class="mt-3">
                        <input type="radio" checked disabled>
                        <strong>Bank Name:</strong> <?php echo htmlspecialchars($activeAccount['bank_name']); ?>, 
                        <strong>Account Number:</strong> <?php echo htmlspecialchars($activeAccount['account_number']); ?>, 
                        <strong>IFSC Code:</strong> <?php echo htmlspecialchars($activeAccount['ifsc_code']); ?>
                    </label>


                    </div>
                </div>

                <!-- Form Section -->
                <form id="settlementForm">
                    <!-- User ID (hidden field) -->
                    <input type="hidden" id="usr_id" name="usr_id" value="<?php echo htmlspecialchars($user_id); ?>">
                    <!-- Bank Details -->
                    <input type="hidden" id="bank_name" name="bank_name" value="<?php echo htmlspecialchars($activeAccount['bank_name']); ?>">
                    <input type="hidden" id="account_number" name="account_number" value="<?php echo htmlspecialchars($activeAccount['account_number']); ?>">
                    <input type="hidden" id="ifsc_code" name="ifsc_code" value="<?php echo htmlspecialchars($activeAccount['ifsc_code']); ?>">
                     <input type="hidden" id="uname" name="uname" value="<?php echo htmlspecialchars($user_name); ?>">
                    <!-- Amount -->
                    <div class="mb-3">
                        <!--<label for="amount" class="form-label">Amount</label>-->
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter Payout Amount" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>
                <?php else: ?>
                    <p class="text-danger">No active account found for settlement. Activate account <a href='manual_settlement.php'> Here </a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('#settlementForm').on('submit', function(e) {
            e.preventDefault();  // Prevent the form from submitting the traditional way

            // Get the amount value
            var amount = $('#amount').val();

            // Check if the amount is greater than 100
            if (amount <= 100) {
                alert('Amount must be greater than 100.');
                return;
            }

            // Get all form data
            var formData = {
                usr_id: $('#usr_id').val(),
                uname: $('#uname').val(),
                bank_name: $('#bank_name').val(),
                account_number: $('#account_number').val(),
                ifsc_code: $('#ifsc_code').val(),
                amount: amount
            };

            // Perform the AJAX request
            $.ajax({
                url: 'settlement_txn.php',  // The target PHP file
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Process the server response here
                    if (response.success) {
                        alert('Settlement Successful!');
                        $('#settlementModal').modal('hide');
                        location.reload();  // Refresh the page after success
                    } else {
                        alert('Settlement failed: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('An error occurred: ' + error);
                }
            });
        });
    });
</script>




    <!-- 10 transation details -->
<?php
include('connection.php');
session_start();
$user_id = $_SESSION['id'] ?? 0;

// Get commission charge
$commission_charge = 0;
if ($stmt = $conn->prepare("SELECT payout_comm AS commission_charge FROM newusr WHERE id = ?")) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $commission_charge = $res->fetch_assoc()['commission_charge'];
    }
    $stmt->close();
}

// Queries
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

// Fetch and merge all transactions
$transactions = [];
foreach ($queries as $key => $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $transactions[] = $row;
    }
    $stmt->close();
}

// Sort transactions by date descending
usort($transactions, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

// Calculate running balance (from oldest to newest)
$transactions_chron = array_reverse($transactions);
$running_balance = 0;
foreach ($transactions_chron as &$tx) {
    $credit = $tx['amt'] ?? 0;
    $debit = $tx['debit_amt'] ?? 0;

    // Deduction if debit exists or certain remark types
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

// Show latest 10 transactions
$transactions_to_display = array_reverse(array_slice($transactions_chron, -10));
?>
    
    <!-- HTML Table -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h5 class="text-primary">Recent 10 Transaction History</h5>
        <a href="leisure.php" class="badge badge-primary">Show full history</a>
    </div>
    
    <div class="table-responsive mt-0">
        <table class="table table-hover">
            <thead>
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
                <tr class="<?= !empty($tx['amt']) ? 'table-success' : ( !empty($tx['debit_amt']) ? 'table-danger' : '' ) ?>">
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
        <!-- content-wrapper ends -->
        </div>
<?php include'footer.php' ?>

<!-- Modal to show payment URL in iframe -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="alert alert-warning mb-0 py-2" role="alert">
                    <strong>Warning:</strong> Don't close this modal, otherwise the payment may be unsuccessful!!
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="redirectToPanel()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Payment Iframe -->
                <iframe id="paymentIframe" src="" width="100%" height="500px" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>



<script>
function redirectToPanel() {
    window.onbeforeunload = null; // Ensure no event listeners trigger the alert
    setTimeout(function() {
        window.location.href = 'usrpanel.php';
    }, 50); // Adding a small delay to ensure all operations are complete
}
</script>






<!--for admin account -->

<?php
// Include database connection file
include 'connection.php'; // Replace with your actual DB connection file

// Check if the form was submitted by checking if 'add_amount_admin' button is clicked
if (isset($_POST['add_amount_admin'])) {

    // Retrieve form data
    $usr_id = $_POST['usr_id'];
    $email = $_POST['email'];
    $accno = $_POST['accno'];
    $txnid = $_POST['txnid'];
    $amt = $_POST['amount'];
    
    // Get current date and time in 'Asia/Kolkata' timezone
    date_default_timezone_set('Asia/Kolkata');
    $date_at = date('Y-m-d H:i:s');
    
    // SQL query to insert data into admin_account_txn
    $sql = "INSERT INTO admin_account_txn (usr_id, email, accno, date_at, txnid, amt)
            VALUES ('$usr_id', '$email', '$accno', '$date_at', '$txnid', '$amt')";
    
       // Execute query and check if successful
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Transaction successfully added!');
                window.location.href = 'usrpanel.php'; // Redirect to user_panel.php
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($conn) . "');
                window.location.href = 'usrpanel.php'; // Redirect to user_panel.php even on error (optional)
              </script>";
    }

    
    
    // Close the database connection
    mysqli_close($conn);
}
?>






<!-- CSS for the spinner -->
<style>
    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(0, 0, 0, 0.1);
        border-radius: 50%;
        border-top-color: #007bff;
        animation: spin 1s ease-in-out infinite;
        margin-right: 10px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<script>
    document.getElementById('vpaForm').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent the form from submitting immediately
        var form = this;

        // Show the spinner and message below the submit button
        document.getElementById('message').innerHTML = '<div class="spinner"></div>Please wait, your request is being processed...';

        // Simulate form submission delay
        setTimeout(function () {
            // Now submit the form after the delay
            form.submit();
        }, 500); // Delay of 3 seconds (3000 milliseconds)
    });
</script>



<!-- PayinV1 -->
<?php
session_start();
include 'connection.php';  // Include your DB connection script here

$query = "SELECT token FROM paytm_token WHERE status = 'Active'";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($token);
$stmt->fetch();
$stmt->close();

if (isset($_POST['generate_qr_payinv1'])) {
    // Get the form data
    $amount = $_POST['amount'];
    $orderId = $_POST['orderId'];
    $mid = $_POST['mid'];
    
     // Check if the amount is less than 100
    if ($amount < 50) {
        echo "<script>
                alert('Amount should be greater than 50');
                window.location.href='usrpanel.php';
              </script>";
        exit; // Stop further script execution
    }

    // Get user ID from session
    $usr_id = $_SESSION['id'];
    
    // Set the API endpoint URL
    $api_url = 'https://brainviewitpayin.site/api/create-order';
    
    // $confirmation_url = isset($redirect_url) && !empty($redirect_url) ? $redirect_url : 'https://brainviewit.online/api/payment/route/v1/success.php';
    
    $responseData = array(
            'customer_mobile' => '7858785869',
            'user_token' => $token,
            'amount' => $amount,
            'order_id' => $orderId,
            'redirect_url' => 'https://api.rockypayz.shop/api/payment/route/v1/success.php?order_id=' . urlencode($orderId),
            // 'redirect_url' => 'https://brainviewit.online/api/payment/route/v1/success.php',
            'remark1' => 'Thank using Rockypayz',
            'remark2' => '',
        );
        

    // Initialize cURL session
    $ch = curl_init();
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($responseData)); 


    // Execute the cURL request
    $api_response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    // Decode API response
    $responseArray = json_decode($api_response, true);

    $url = $responseArray['result']['payment_url'];

    
    $query = mysqli_query($conn, "SELECT * FROM newusr WHERE id='$usr_id'");
    $row = mysqli_fetch_array($query);
    $payin_comm = $row['payin_comm'];
    
    //   if($amount > 200){
    
    //     $payin_comm = isset($payin_comm) ? $payin_comm : 0.0062; // Set default value if not already defined
    //     $camt = $amount - ($amount * $payin_comm);
    
    //     }else{
    //     	$payin_comm = 6;
    //     	$camt = $amount - $payin_comm;
    //     }
    
    $payin_comm = isset($payin_comm) ? $payin_comm : 0.0062; // Set default value if not already defined
    // Calculate 18% GST
    $payin_comm_gst = $payin_comm * 0.18;
    // (Optional) If you want total including GST
    $payin_comm_total = $payin_comm + $payin_comm_gst;
    
    $camt = $amount - ($amount * $payin_comm_total);
    $camt = floor($camt * 100) / 100;
    

    // Prepare data for insertion into the payin_v6 table
    $insert_query = "INSERT INTO bharatpayments (usr_id,mid, orderId,  amount,commission, pay_bal,gst,paylink) VALUES (?, ?, ?,?,?,?,?,?)";
    $stmt = $conn->prepare($insert_query);
    if ($stmt) {
        // Bind parameters to the prepared statement
        $stmt->bind_param("ssssssss", $usr_id, $mid, $orderId, $camt, $payin_comm,$amount,$payin_comm_gst, $url);

        // Execute the statement
        if ($stmt->execute()) {
   echo "<script type='text/javascript'>
        var orderId = '$orderId';
        var amount = '$amount';
        var mid = '$mid';
        var url = '$url';

        // Show the modal when the page is ready
        $(document).ready(function() {
            $('#paymentModal_payinv1').modal('show');
        });
    </script>";
}

        else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>


<!-- Modal to show payment URL in iframe -->
<!-- Payment Modal -->
<div class="modal fade" id="paymentModal_payinv1" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered modal-medium" role="document">
    <div class="modal-content border-0 shadow-lg rounded-3">

      <!-- Header -->
      <div class="modal-header bg-warning text-dark py-2 px-3">
        <h6 class="mb-0">
          <i class="bi bi-exclamation-triangle-fill"></i> Warning
        </h6>
        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close" onclick="redirectToPanel()">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Body -->
      <div class="modal-body p-3">

        <!-- Alert -->
        <div class="alert alert-warning small py-2 mb-3 mb-2">
          Do not close this window until the payment is complete.
        </div>

        <!-- Payment Info -->
        <div class="d-flex justify-content-between mb-2">
          <small><strong>Order ID:</strong></small>
          <small id="modalOrderId"><?php echo $orderId; ?></small>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <small><strong>Amount:</strong></small>
          <small id="modalAmount">₹<?php echo $amount; ?></small>
        </div>

        <!-- Payment Iframe -->
        <div class="border rounded overflow-hidden">
          <iframe id="paymentIframe"
            src="<?php echo $url; ?>"
            width="100%"
            height="300"
            style="border:none;"
            title="Payment Gateway"></iframe>
        </div>

      </div>

    </div>
  </div>
</div>

<!-- Redirect Script -->
<script>
function redirectToPanel() {
  window.location.href = "usrpanel.php"; // Change this to your desired redirect
}
</script>


<style>
@media (min-width: 768px) {
  .modal-dialog.modal-medium {
    max-width: 650px;
  }
}
</style>


