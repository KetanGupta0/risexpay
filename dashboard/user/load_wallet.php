<?php include'header.php' ?>

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
             <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
    <div>
       Load Wallet
    </div>
</div>


    <?php
include('connection.php');

// Fetch the admin account details
$query = "SELECT bank_name, ifsc, accno,accname,qr_code FROM admin_account where status='Active'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $bank_name = htmlspecialchars($row['bank_name']);
    $ifsc = htmlspecialchars($row['ifsc']);
    $accno = htmlspecialchars($row['accno']);
     $accname = htmlspecialchars($row['accname']);
     $qr_code = htmlspecialchars($row['qr_code']);
?>
    <style>
      /* Responsive card width */
      .bank-card {
        width: 25%;
        min-width: 280px;
      }

      /* Modal header color */
      .modal-header {
        background-color: #007bff;
        color: white;
      }

      @media (max-width: 768px) {
        .bank-card {
          width: 90%;
          margin: 0 auto;
        }
      }
    </style>

 <div class="card mb-4 mx-2 mt-2 bank-card">
    <div class="card-body">

        <h5 class="card-title mb-3">Account Name: <?= $accname; ?></h5>
        <p class="card-text mb-1"><strong>Account No:</strong> <?= $accno; ?></p>
        <p class="card-text mb-1"><strong>IFSC:</strong> <?= $ifsc; ?></p>
        <p class="card-text mb-1"><strong>Bank Name:</strong> <?= $bank_name; ?></p>

        <!-- ✅ QR CODE Section -->
        <div class="text-center mt-3">

            <?php if (!empty($qr_code)) : ?>
                <!-- QR Image -->
                <img src="../admin/uploads/qr/<?= htmlspecialchars($qr_code); ?>"
                     alt="QR Code"
                     style="width:150px; height:150px; object-fit:contain; border:2px solid #ddd; padding:5px; border-radius:10px; background:#fff;">
                
                <!-- Pay Using QR Button -->
                <a href="../admin/uploads/qr/<?= htmlspecialchars($qr_code); ?>"
                   target="_blank"
                   class="btn btn-outline-primary fw-bold mt-3 px-4 py-2 rounded-pill">
                    📲 Pay Using QR
                </a>

            <?php else : ?>
                <span class="text-danger fw-bold mt-2 d-block">QR Not Available</span>
            <?php endif; ?>

        </div>
        <!-- END QR SECTION -->

    </div>

    <div class="card-footer text-center">
        <?php
        date_default_timezone_set('Asia/Kolkata');
        $currentTime = date('H:i');
        $startOff = '23:00';
        $endOn = '09:00';
        $isOffTime = ($currentTime >= $startOff || $currentTime < $endOn);

        if ($isOffTime): ?>
            <div class="alert alert-warning fw-bold m-0 p-3">
                🚫 Load Wallet is now <span class="text-danger">OFF</span> till morning 9:00 AM.
            </div>
        <?php else: ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#walletModal">
                Click here to load wallet
            </button>
        <?php endif; ?>
    </div>

</div>


    <!-- Wallet Load Modal -->
    <div class="modal fade" id="walletModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="walletModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <form method="POST" enctype="multipart/form-data">
            <div class="modal-header">
              <h5 class="modal-title" id="walletModalLabel">Load Wallet</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
              <div class="container-fluid">
                
                <!-- Row 1 -->
                <div class="row g-3">
                    
                  <div class="col-md-4">
                    <label class="form-label">Deposit Bank</label>
                    <input type="text" name="depositbank" class="form-control" value="<?php echo $accno; ?>" readonly>
                  </div>
                  
                  <div class="col-md-4">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Pay Mode</label>
                    <select name="paymode" class="form-select" required>
                      <option value="">Select</option>
                      <option value="IMPS">IMPS</option>
                      <option value="NEFT">NEFT</option>
                      <option value="UPI">UPI</option>
                    </select>
                  </div>
                </div>

                <!-- Row 2 -->
                <div class="row g-3 mt-2">
                  <div class="col-md-4">
                    <label class="form-label">Pay Date</label>
                    <input type="date" name="paydate" class="form-control" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Ref No</label>
                    <input type="text" name="refno" class="form-control" placeholder="Ref No" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Payslip (Optional)</label>
                    <input type="file" name="payslip" class="form-control" accept="image/*,.pdf">
                  </div>
                </div>

                <!-- Row 3 -->
                <div class="row g-3 mt-2">
                  <div class="col-12">
                    <label class="form-label">Remark</label>
                    <textarea name="remark" class="form-control" rows="2"></textarea>
                  </div>
                </div>

              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" name="submit_wallet" class="btn btn-success">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>

<?php
} else {
    echo '<div class="card mb-4"><div class="card-body text-muted">No bank details found.</div></div>';
}

// Handle form submission
if (isset($_POST['submit_wallet'])) {
    
    $usr_id = $_SESSION['id'];
    $depositbank = $_POST['depositbank'];
    $amount = $_POST['amount'];
    $paymode = $_POST['paymode'];
    $paydate = $_POST['paydate'];
    $refno = $_POST['refno'];
    $remark = $_POST['remark'];
    
    date_default_timezone_set('Asia/Kolkata');
    $add_at = date('Y-m-d H:i:s');

    // 1. Check duplicate refno for the same user
    $check = $conn->prepare("SELECT id FROM load_wallet WHERE usr_id = ? AND refno = ?");
    $check->bind_param("ss", $usr_id, $refno);
    $check->execute();
    $check->store_result();

   if ($check->num_rows > 0) {
    echo "<script>
            alert('This reference number is already used. Please enter a unique ref no.');
            window.location.href = window.location.href;
          </script>";
        exit;
    }

    // Handle file upload
    $payslip_path = '';
    if (!empty($_FILES['payslip']['name'])) {
        $target_dir = "../admin/payslip/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES['payslip']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['payslip']['tmp_name'], $target_file)) {
            $payslip_path = $file_name;
        }
    }

    // Insert into load_wallet table
    $insert = "INSERT INTO load_wallet (usr_id, add_at, deposit_bank, amount, paymode, paydate, refno, payslip, remark)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert);
    $stmt->bind_param("sssssssss", $usr_id, $add_at, $depositbank, $amount, $paymode, $paydate, $refno, $payslip_path, $remark);

    if ($stmt->execute()) {
        echo "<script>alert('Request completed successfully!');</script>";
    } else {
        echo "<script>alert('Error submitting request.');</script>";
    }
}

?>


<?php
include('connection.php');
session_start(); // make sure session is active
date_default_timezone_set('Asia/Kolkata');

$user_id = $_SESSION['id']; // get user ID from session

// Fetch data from load_wallet table for the logged-in user
$query = "SELECT id,usr_id, deposit_bank, amount, paymode, paydate, refno, status, add_at 
          FROM load_wallet 
          WHERE usr_id = '$user_id'
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<div class="card">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">Wallet Load Request</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-light">
          <tr>
            <th># / Date</th>
            <th>Deposit Bank</th>
            <th>Reference Details</th>
            <th>Amount</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result && mysqli_num_rows($result) > 0) {
              $count = 1;
              while ($row = mysqli_fetch_assoc($result)) {
                  $add_at = htmlspecialchars($row['add_at']);
                  $deposit_bank = htmlspecialchars($row['deposit_bank']);
                  $refno = htmlspecialchars($row['refno']);
                  $paydate = htmlspecialchars($row['paydate']);
                  $paymode = htmlspecialchars($row['paymode']);
                  $amount = htmlspecialchars($row['amount']);
                  $status = htmlspecialchars($row['status'] ?? 'Pending');
                 $status_raw = strtolower(trim($row['status'] ?? ''));
                    switch ($status_raw) {
                        case 'success':
                            $status = 'Approved';
                            $badge_class = 'bg-success';
                            break;
                        case 'failed':
                            $status = 'Rejected';
                            $badge_class = 'bg-danger';
                            break;
                        default:
                            $status = 'Pending';
                            $badge_class = 'bg-warning text-dark';
                            break;
                    }
                
          ?>
              <tr>
                <td>
                  <strong><?php echo $count++; ?></strong><br>
                  <small class="text-muted"><?php echo $add_at; ?></small>
                </td>
                <td><?php echo $deposit_bank; ?></td>
                <td>
                  <div><strong>Ref No:</strong> <?php echo $refno; ?></div>
                  <div><strong>Pay Date:</strong> <?php echo $paydate; ?></div>
                  <div><strong>Pay Mode:</strong> <?php echo $paymode; ?></div>
                </td>
                <td><strong>₹<?php echo number_format($amount, 2); ?></strong></td>
               <td>
                  <span class="badge <?php echo $badge_class; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
          <?php
              }
          } else {
              echo '<tr><td colspan="5" class="text-muted">No wallet load requests found.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>







</div>
            
 
        </div>
        
<?php include'footer.php' ?>


    


