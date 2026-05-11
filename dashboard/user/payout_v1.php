<?php include'header.php' ?>
    <div class="main-panel">
 <?php
     include('connection.php');
    // Assuming you have a database connection established
    $user_id = $_SESSION['id']; // Or wherever you store the user ID
    
    $query = "SELECT payout_version FROM newusr WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($payout_version);
    $stmt->fetch();
    $stmt->close();
    ?>

 
                
        <div class="content-wrapper">
            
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
            COALESCE(bharatpayments.amount, 0)+
            COALESCE(load_wallet.amount, 0) +
            COALESCE(imb_orders.amount, 0)
        ) - (
            COALESCE(deduct_money.total_amt, 0) +
            COALESCE(manual_settle_acn_txn.amount, 0) +
            COALESCE(tpipay.amt, 0) +
            COALESCE(anv_payout.amt, 0) +
            COALESCE(verification.amt, 0)
        )  - COALESCE(newusr.hold_amount, 0) AS final_amount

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

$stmt_pay_link = $conn->prepare($query_pay_link);
if ($stmt_pay_link) {
    $stmt_pay_link->bind_param("i", $user_id);
    $stmt_pay_link->execute();
    $result_pay_link = $stmt_pay_link->get_result();
    $row_pay_link = $result_pay_link->fetch_assoc();

    $total_balance = isset($row_pay_link['final_amount']) ? (float)$row_pay_link['final_amount'] : 0.0;
} else {
    echo "Error preparing statement: " . $conn->error;
}

?>

  <div class="card">
      <div class="card-header">Payout V1</div>
       <div class="card-body p-3">
             <h5 class="card-title">Your total Balance is:
       <span class="">₹<?php echo htmlspecialchars(number_format($total_balance, 2)); ?></span></h5>
           
             <!-- Begin Page Content -->
                <div class="row">
                    <div class="col-12 col-md-5 mb-4">
                        <div class="card p-3">
                        <form name="form1" id="myForm" action="payout_v1_php.php" method="post" onsubmit="return validateAndShowProgressBar()">
                            
                            <input class="form-control" type="email" value="<?php echo $_SESSION['email'] ?>" name="email" hidden>
                            
                            <input class="form-control" type="number" value="<?php echo $user_id ?>" name="uid" hidden>
                            <?php
                            date_default_timezone_set('Asia/Kolkata');
                            // Get current date and time in YYYY-MM-DD HH:MM:SS format
                            $currentDateTime = date('Y-m-d H:i:s');
                            ?>
                            <input class="form-control" type="text" value="<?php echo htmlspecialchars($currentDateTime) ?>" name="timestamp" hidden>
                            
                            <div class="form-group">
                                <div class="col-lg-8">
                                    <input class="form-control" name="name" type="text" value='<?php echo $name ?>' hidden>
                                    
                                    <input class="form-control" name="beni_name" id="beni_name" type="text" hidden>
                                </div>
                                
                                <div class="col-lg-8">
                                    <input class="form-control" name="uid" type="number" value='<?php echo $_SESSION['id'] ?>' hidden>
                                </div>
                                
                            </div>
                            
                            <div class="form-group">
                                <div class="col-lg-8">
                                    <input class="form-control" id="account_number" name="acno" type="number" placeholder="Enter Account Number" inputmode="numeric" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-lg-8">
                                    <input class="form-control" id="ifsc_code" name="ifsc" type="text" placeholder="Enter IFSC" oninput="this.value = this.value.toUpperCase()" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="col-lg-8">
                                    <input class="form-control" name="amt" type="number" placeholder="Enter Amount" required>
                                </div>
                            </div>
                            
                            
                            <input type="submit" class="btn btn-default btn-primary" name="submit" value="Payout">
                        </form>
                        </div>
                        <!-- Full-Screen Progress Bar Overlay -->
                        <div id="progressBarOverlay" class="overlay" style="display: none;">
                            <div class="overlay-content">
                                <h3 class="text-warning text-center" id="progressMessage">Initializing...</h3>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%;"></div>
                                    <div class="turtle" id="turtle"></div>
                                </div>
                            </div>
                        </div>
                        <style>
                        .overlay {
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background-color: rgba(0, 0, 0, 0.5);
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        z-index: 9999;
                        }
                        .overlay-content {
                        width: 80%;
                        max-width: 600px;
                        }
                        .progress {
                        width: 100%;
                        height: 20px;
                        background-color: #f3f3f3;
                        border-radius: 5px;
                        overflow: hidden;
                        position: relative;
                        }
                        .progress-bar {
                        height: 100%;
                        background-color: #007bff;
                        transition: width 1s;
                        }
                        .turtle {
                        width: 20px;
                        height: 20px;
                        background-color: green;
                        border-radius: 50%;
                        position: absolute;
                        top: -5px;
                        left: 0;
                        }
                        @keyframes moveTurtle {
                        0% {
                        left: 0;
                        }
                        100% {
                        left: 100%;
                        }
                        }
                        </style>
                        <script>
                        function validateAndShowProgressBar() {
                        const amtField = document.querySelector('input[name="amt"]');
                        const amtValue = amtField.value.trim();
                        if (amtValue === '') {
                        alert('Please enter an amount.');
                        return false; // Prevent form submission
                        }
                        // If the field is not empty, show the progress bar and allow form submission
                        showProgressBar();
                        return true; // Allow form submission
                        }
                        
                        function showProgressBar() {
                        document.getElementById('progressBarOverlay').style.display = 'flex';
                        document.getElementById('progressMessage').innerText = 'Transaction Initiated..';
                        setTimeout(() => {
                        document.getElementById('progressMessage').innerText = 'Transaction Processing.....';
                        }, 2000);
                        setTimeout(() => {
                        document.getElementById('progressMessage').innerText = 'Please Wait! Transaction Processing.....!';
                        startTurtleAnimation();
                        }, 4000);
                        }
                        function startTurtleAnimation() {
                        const turtle = document.getElementById('turtle');
                        turtle.style.animation = 'moveTurtle 5s linear infinite';
                        }
                        </script>
                   
                            <?php if ($showTable): ?>
                            <h4 class="text-success text-center">Successfully Payout!</h4>
                            
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered" style="max-height: 300px; overflow-y: auto;">
                                <thead>
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>Txn ID</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo htmlspecialchars($timestamp); ?></td>
                                        <td><?php echo htmlspecialchars($txnid); ?></td>
                                        <td><?php echo htmlspecialchars(number_format($amt, 2)); ?></td>
                                        <td>Success</td>
                                    </tr>
                                </tbody>
                            </table>
                              </div>
                            <?php else: ?>
                            <?php endif; ?>
                  
                    </div>
                    <div class="col-12 col-md-7">
                         <div class="card mb-4">
        <div class="card-header"> 
        <a class="btn btn-primary text-white" data-toggle="modal" data-target="#exampleModal"> <i class="fas fa-user-plus"></i> Add Beneficiary</a>
                        
                        </button></div>
                        
                        <?php
                        include('connection.php');
                        $user_id = $_SESSION['id'];
                        $query="SELECT * FROM beneficiary WHERE usr_id=?";
                        $stmt=$conn->prepare($query);
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $result=$stmt->get_result();
                        ?>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    
                                    <thead>
                                        <tr>
                                            <th>Check</th>
                                            <!--<th>Serial</th>-->
                                            <th>Name</th>
                                            <th>acc_number</th>
                                            <th>IFCS</th>
                                            <th>Action</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $serial = 1;
                                        while($row=$result->fetch_assoc()){
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="radio" id="select_row_<?php echo $serial; ?>" name="select_row" onclick="populateForm('<?php echo $row['account_number']; ?>', '<?php echo $row['ifsc']; ?>','<?php echo $row['beneficiary_name']; ?>')">
                                            </td>
                                            <!--<td><?= $serial++; ?></td>-->
                                            <td><?= $row['beneficiary_name']; ?></td>
                                            <td><?= $row['account_number']; ?></td>
                                            <td><?= $row['ifsc']; ?></td>
                                            <td>
                                                <a href="#" class="badge badge-danger" onclick="openDeleteModal(<?= $row['id'] ?>)" data-toggle="modal" data-target="#deleteModal"><i class="fa fa-trash txt-center" aria-hidden="true"></i></a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        </div>
                    </div>   
                </div>    
           
           
      
  </div>
  </div>
 


            
        </div>
        
<?php include'footer.php' ?>



 <!-- Delete Benificiary Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                    <!--<span aria-hidden="true">&times;</span>-->
                    <!--</button>-->
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this beneficiary?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <a href="#" id="confirmDelete" class="btn btn-danger">Delete</a>
                </div>
            </div>
        </div>
    </div>
    
    
   <!-- Add Beneficiary Modal -->
<!-- Add Beneficiary Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Beneficiary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="redirectToPanel()" ></button>
                
                <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                <!--    <span aria-hidden="true">&times;</span>-->
                <!--</button>-->
            </div>
            <div class="modal-body">
                <form method="post" action="add_beneficiary.php">
                    <!-- Hidden input field with a fixed URL -->
                    <input type="hidden" name="redirect" value="https://risexpay.in/dashboard/user/payout_v1.php">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-group">
                           <input class="form-control" type="hidden" id="uid" name="uid" value="<?php echo $_SESSION['id'];  ?>" required>
                        <label for="account_number">Account Number</label>
                        <input type="number" class="form-control" id="accno" name="account_number" inputmode="numeric" required>
                    </div>
                    <div class="form-group">
                        <label for="ifsc_code">IFSC Code</label>
                        <input type="text" class="form-control" id="ifsc" name="ifsc_code" required oninput="this.value = this.value.toUpperCase()">
                    </div>
   
                     <div class="form-group">
                        <label for="beneficiary_name">Beneficiary Name</label>
                        <input type="text" class="form-control" id="beneficiary_name" name="beneficiary_name" required>
                    </div>
        
                    <div class="modal-footer">
                        <!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
                        <button type="submit" name="add" class="btn btn-primary" id="add-btn">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<script>
function redirectToPanel() {
    window.onbeforeunload = null; // Ensure no event listeners trigger the alert
    setTimeout(function() {
        window.location.href = 'payout_v1.php';
    }, 50); // Adding a small delay to ensure all operations are complete
}
</script>

    <script>
    function populateForm(accountNumber, ifsc,beneficiary_name) {
    document.getElementById('account_number').value = accountNumber;
    document.getElementById('ifsc_code').value = ifsc;
    document.getElementById('beni_name').value=beneficiary_name;
    }
    function openDeleteModal(id) {
    var deleteLink = document.getElementById('confirmDelete');
    var currentUrl = window.location.href; // Get the current page URL
    deleteLink.href = 'delete_beneficiary.php?dlt=' + id + '&redirect=' + encodeURIComponent(currentUrl);
}
    </script>

