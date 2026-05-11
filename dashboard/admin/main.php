<?php
include('header.php');
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
   <!-- Begin Page Content -->
                <div class="container-fluid">




                   <!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
   <!-- Dashboard Title Section -->
<div class="d-flex justify-content-between align-items-center">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

    <!--<div id="valid-till-box" class="px-3 py-2 rounded shadow-sm d-flex align-items-center"-->
    <!--     style="background:#f8faff; border-left:4px solid #0d6efd;">-->
    <!--    <div>-->
    <!--        <div id="valid-till-text" class="fw-bold text-primary" style="font-size:15px;"></div>-->
            <!--<div id="valid-days-left" class="small text-muted"></div>-->
    <!--    </div>-->
    <!--</div>-->
</div>

    <a href="#" id="generate-report-btn" 
       class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
    </a>
</div>


    
   <script>
    function updateButtonDateTime() {
        const button = document.getElementById('generate-report-btn');
        const now = new Date();
        const options = { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        const dateTimeString = now.toLocaleDateString('en-US', options).replace(',', ' '); // Format as "MM/DD/YYYY HH:MM:SS"
        button.innerHTML = dateTimeString;
    }

    // Update button text when the page loads and every second
    document.addEventListener('DOMContentLoaded', function() {
        updateButtonDateTime(); // Update immediately
        setInterval(updateButtonDateTime, 1000); // Update every second
    });
</script>





                    <!-- Content Row -->
                    <div class="row">
                        
                          <!-- Total TXN -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                             <a href="all_txn.php"> Total TXN Till Date </a></div>
                                        <?php
                                        include 'connection.php';
                                        date_default_timezone_set('Asia/Kolkata');
                                        
                                        // Modify the queries to fetch transactions for all users
                                        $query = "
                                                  SELECT am.usr_id, n.uname, n.email, DATE_FORMAT(am.add_date, '%Y-%m-%d %H:%i:%s') AS date, am.total_amt AS amt, am.txn_id AS txn_id, reason AS reason, NULL AS commission, 'add_money' AS operation_type
                                                    FROM add_money am
                                                    JOIN newusr n ON am.usr_id = n.id
                                                    
                                                    
                                                     UNION
                                                    
                                                   
                                                    
                                                     SELECT c.usr_id, n.uname, n.email, DATE_FORMAT(c.claim_date, '%Y-%m-%d %H:%i:%s') AS date, c.total_amount AS amt, c.txn_id AS txn_id, 'claim_payin' AS reason, NULL AS commission, 'claim_sabpaisa' AS operation_type
                                                    FROM claim_sabpaisa c
                                                    JOIN newusr n ON c.usr_id = n.id
                                                    
                                                    UNION
                                            
                                                    
                                                    SELECT bp.usr_id, n.uname, n.email, DATE_FORMAT(bp.date_at, '%Y-%m-%d %H:%i:%s') AS date, bp.amount AS amt, bp.orderId AS txn_id, 'payin_v1' AS reason, NULL AS commission, 'bharatpayments' AS operation_type
                                                    FROM bharatpayments bp
                                                    JOIN newusr n ON bp.usr_id = n.id
                                                    WHERE bp.status = 'SUCCESS'
                                                    
                                                     UNION
                                                    
                                            
                                                    SELECT aat.usr_id, n.uname, n.email, DATE_FORMAT(aat.date_at, '%Y-%m-%d %H:%i:%s') AS date, aat.amt AS amt, aat.txnid, 'payin_admin_accn' AS reason, NULL AS commission, 'admin_account_txn' AS operation_type
                                                    FROM admin_account_txn aat
                                                    JOIN newusr n ON aat.usr_id = n.id
                                                    WHERE aat.status != 'Failed'
                                                    
                                                    UNION
        

                                                        SELECT lw.usr_id, n.uname, n.email, DATE_FORMAT(lw.add_at, '%Y-%m-%d %H:%i:%s') AS date, lw.amount AS amt, lw.refno AS txnid , 'load_wallet' AS reason, NULL AS commission, 'load_wallets' AS operation_type
                                                        FROM  load_wallet lw
                                                        JOIN newusr n ON lw.usr_id = n.id
                                                        WHERE lw.status != 'Failed'
                                                    
                                                    
                                                    -- For payout section
                                                    UNION
                                                    
                                                    SELECT d.usr_id, n.uname, n.email, DATE_FORMAT(d.add_date, '%Y-%m-%d %H:%i:%s') AS date, d.total_amt AS amt, d.txn_id AS txn_id, d.reason AS reason, NULL AS commission, 'deduct_money_admin' AS operation_type
                                                    FROM deduct_money d
                                                    JOIN newusr n ON d.usr_id = n.id
                                                    
                                                   
                                                    
                                                    UNION
                                                    
                                                   
                                                    
                                                    SELECT msat.usr_id, n.uname, n.email, DATE_FORMAT(msat.txn_date, '%Y-%m-%d %H:%i:%s') AS date, msat.amount AS amt,msat.txn_id, reason AS reason, NULL AS commission, 'manual_settle_acn_txn' AS operation_type
                                                    FROM manual_settle_acn_txn msat
                                                    JOIN newusr n ON msat.usr_id = n.id
                                                    WHERE msat.reason = reason AND (msat.status = 'SUCCESS' OR msat.status = 'Processing')
                                                    
                                                     UNION
                                                    
                                                    -- tpipay: Include commission for tpipay api_payout
                                                    SELECT tpay.usr_id, n.uname, n.email, DATE_FORMAT(tpay.addedAt, '%Y-%m-%d %H:%i:%s') AS date, tpay.amt AS amt, tpay.txn_id, tpay.reason AS reason, tpay.commsion AS commission, 'api_payout_tpay' AS operation_type
                                                    FROM tpipay tpay
                                                    JOIN newusr n ON tpay.usr_id = n.id
                                                    WHERE tpay.reason = 'api_payout' AND tpay.status = 'success'
                                                    
                                                     UNION
                                                    
                                                    -- tpipay: Include commission for tpipay
                                                    SELECT tpay.usr_id, n.uname, n.email, DATE_FORMAT(tpay.addedAt, '%Y-%m-%d %H:%i:%s') AS date, tpay.amt AS amt, tpay.txn_id, tpay.reason AS reason, tpay.commsion AS commission, 'payout_tpay' AS operation_type
                                                    FROM tpipay tpay
                                                    JOIN newusr n ON tpay.usr_id = n.id
                                                    WHERE tpay.reason = 'payout' AND tpay.status = 'success'
                                                    
                                                    UNION
                                                    
                                                    -- tpipay: Include commission for tpipay
                                                    SELECT tpay.usr_id, n.uname, n.email, DATE_FORMAT(tpay.addedAt, '%Y-%m-%d %H:%i:%s') AS date, tpay.amt AS amt, tpay.txn_id, tpay.reason AS reason, tpay.commsion AS commission, 'payout_tpay' AS operation_type
                                                    FROM tpipay tpay
                                                    JOIN newusr n ON tpay.usr_id = n.id
                                                    WHERE tpay.reason = 'bulk_payout' AND tpay.status = 'success'
                                                    
                                                     UNION
                                                    
                                                    -- tpipay: Include commission for tpipay api_payout
                                                    SELECT apay.usr_id, n.uname, n.email, DATE_FORMAT(apay.addedAt, '%Y-%m-%d %H:%i:%s') AS date, apay.amt AS amt, apay.txn_id, apay.reason AS reason, apay.commsion AS commission, 'api_payout_apay' AS operation_type
                                                    FROM anv_payout apay
                                                    JOIN newusr n ON apay.usr_id = n.id
                                                    WHERE apay.reason = 'api_payout' AND apay.status = 'success'
                                                    
                                                     UNION
                                                    
                                                    -- tpipay: Include commission for tpipay
                                                    SELECT apay.usr_id, n.uname, n.email, DATE_FORMAT(apay.addedAt, '%Y-%m-%d %H:%i:%s') AS date, apay.amt AS amt, apay.txn_id, apay.reason AS reason, apay.commsion AS commission, 'payout_apay' AS operation_type
                                                    FROM anv_payout apay
                                                    JOIN newusr n ON apay.usr_id = n.id
                                                    WHERE apay.reason = 'payout' AND apay.status = 'success'
                                                    
                                                    
                                                     UNION
                                                    
                                                    -- tpipay: Include commission for tpipay
                                                    SELECT vfe.usr_id, n.uname, n.email, DATE_FORMAT(vfe.addAt, '%Y-%m-%d %H:%i:%s') AS date, vfe.amt AS amt, vfe.txn_id, vfe.reason AS reason, NULL AS commission, 'account_verification' AS operation_type
                                                    FROM verification vfe
                                                    JOIN newusr n ON vfe.usr_id = n.id
                                                    WHERE vfe.reason = 'account_verification'
                                                    
                                                    
                                                    ORDER BY date DESC;

                                        ";
                                        
                                        // Execute the query
                                        $result = $con->query($query);
                                        
                                        // Initialize an array to store transactions
                                        $transactions = [];
                                        
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $transactions[] = $row;
                                            }
                                        }
                                        ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($transactions); ?></div>
                                        </div>
                                        <div class="col-auto">
                                         <i class="fas fa-coins fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        

                        <!-- Total User Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                             <a href="viewuser.php"> Total User </a></div>
                                                <?php
              $sql=mysqli_query($con,"select * from newusr");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $a; ?></div>
                                        </div>
                                        <div class="col-auto">
                                          <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                     
                        
                  
                        
                        
                        
                        <!-- Total Payout -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Payout</div>
                    
                                        <?php
                                       
                                        
                                        $query = "SELECT SUM(amt) AS total_balance_apitpipay FROM tpipay WHERE reason = 'api_payout' AND status='success' ";
                                        $stmt = $con->prepare($query);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        $row = $result->fetch_assoc();
                                        $total_balance_apitpipay= isset($row['total_balance_apitpipay']) ? (float)$row['total_balance_apitpipay'] : 0.0; // If no result, default to 0
                                        
                                        $query = "SELECT SUM(amt) AS total_balance_dashtpipay FROM tpipay WHERE reason = 'payout' AND status='success' ";
                                        $stmt = $con->prepare($query);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        $row = $result->fetch_assoc();
                                        $total_balance_dashtpipay= isset($row['total_balance_dashtpipay']) ? (float)$row['total_balance_dashtpipay'] : 0.0; // If no result, default to 0
                                        
                                            
                                        $combined_balance = $total_balance_apitpipay+$total_balance_dashtpipay ;
                                        
                                        ?>  
                    
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"
                                             data-toggle="tooltip" 
                                             data-html="true" 
                                             title="<strong>Payout:</strong> ₹ <?php echo htmlspecialchars(number_format(($total_balance_dashtpipay), 2)); ?><br><strong>API Payout:</strong> ₹ <?php echo htmlspecialchars(number_format(($total_balance_apitpipay), 2)); ?>" 
                                             style="cursor: pointer;">
                                            ₹ <?php echo htmlspecialchars(number_format($combined_balance, 2)); ?>
                                           
                                        </div>
                                        
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add this script to initialize tooltips -->
                    <script>
                        $(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    </script>


                    <div class="col-xl-3 col-md-6 mb-4">
                      <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                          <div class="row no-gutters align-items-center">
                            <?php
                            date_default_timezone_set('Asia/Kolkata');
                            $today = date('Y-m-d');
                    
                            // Query 1: API Payouts
                            $query = "SELECT SUM(amt) AS total_api_payout FROM tpipay WHERE reason = 'api_payout' AND DATE(addedAt) = ? AND status='success' ";
                            $stmt = $con->prepare($query);
                            $stmt->bind_param("s", $today);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $row = $result->fetch_assoc();
                            $total_api_payout = (float)($row['total_api_payout'] ?? 0);
                            $stmt->close();
                    
                            // Query 2: Regular Payouts
                            $query = "SELECT SUM(amt) AS total_regular_payout FROM tpipay WHERE reason = 'payout' AND DATE(addedAt) = ? AND status='success'";
                            $stmt = $con->prepare($query);
                            $stmt->bind_param("s", $today);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $row = $result->fetch_assoc();
                            $total_regular_payout = (float)($row['total_regular_payout'] ?? 0);
                            $stmt->close();
                    
                            // Combined total
                            $total_combined_payout = $total_api_payout + $total_regular_payout;
                            ?>
                    
                            <div class="col mr-2">
                              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Today's Total Payout
                              </div>
                              <div class="h5 mb-0 font-weight-bold text-gray-800"
                                   data-toggle="tooltip"
                                   data-html="true"
                                   title="<strong>Payout:</strong> ₹ <?php echo number_format($total_regular_payout, 2); ?><br><strong>API Payout:</strong> ₹ <?php echo number_format($total_api_payout, 2); ?>"
                                   style="cursor: pointer;">
                                ₹ <?php echo number_format($total_combined_payout, 2); ?>
                              </div>
                            </div>
                            <div class="col-auto">
                              <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Include Bootstrap JS and jQuery if not already included -->
                    
                    <script>
                        $(document).ready(function(){
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    </script>
                    

                    <!-- Include Bootstrap JS and jQuery if not already included -->
                    
                    <script>
                        $(document).ready(function(){
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    </script>


               
                       
                        
                        
  <!--                  </div>-->
                    
                    
  <!---  2nd row --->

                    <!-- Content Row -->
  <!--                  <div class="row">-->

                    

                         <!--Sabpaisa Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4" style="display:none">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Today Payin Sabpaisa</div>
                                      <?php
                                // Set the default timezone to ensure the date comparison is accurate
                                date_default_timezone_set('Asia/Kolkata'); // Set to your desired timezone
                                $today = date('Y-m-d'); // Get today's date in 'YYYY-MM-DD' format
                                
                                $query = "SELECT SUM(amt) AS total_balance_sabpaisa FROM sabpaisa WHERE DATE(txn_date) = ? AND status='SUCCESS'";
                                $stmt = $con->prepare($query);
                                $stmt->bind_param("s", $today);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $row = $result->fetch_assoc();
                                
                                $total_balance_today_sabpaisa = isset($row['total_balance_sabpaisa']) ? (float)$row['total_balance_sabpaisa'] : 0.0; // If no result, default to 0
                                ?>                                                      
               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹ <?php echo htmlspecialchars(number_format($total_balance_today_sabpaisa, 2)); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                      
                        
                

            
                <!--admin money-->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                              <a href="viewacc.php">Load Wallet Request </a> </div>
                                              <?php
                                        // Set the default timezone to ensure the date comparison is accurate
                                        date_default_timezone_set('Asia/Kolkata'); // Set to your desired timezone
                                        $today = date('Y-m-d'); // Get today's date in 'YYYY-MM-DD' format
                                        
                                        $query = "SELECT SUM(amount) AS total_balance_admin FROM load_wallet WHERE DATE(add_at) = ? AND status = 'Pending' ";
                                        $stmt = $con->prepare($query);
                                        $stmt->bind_param("s", $today);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        $row = $result->fetch_assoc();
                                        
                                        $total_balance_today_admin = isset($row['total_balance_admin']) ? (float)$row['total_balance_admin'] : 0.0; // If no result, default to 0
                                        ?>                                                      
               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹ <?php echo htmlspecialchars(number_format($total_balance_today_admin, 2)); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                         <!--settlement money-->
                           <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                              <a href="unclaimed_payout.php">Today Manual Settlemnt </a> </div>
                                              <?php
                                       // Set the default timezone to ensure the date comparison is accurate
                                            date_default_timezone_set('Asia/Kolkata'); // Set to your desired timezone
                                            $today = date('Y-m-d'); // Get today's date in 'YYYY-MM-DD' format
                                            
                                            // Query to fetch individual transaction data
                                            $query = "SELECT amount, commission FROM manual_settle_acn_txn WHERE DATE(txn_date) = ? AND status = 'Processing' ";
                                            $stmt = $con->prepare($query);
                                            $stmt->bind_param("s", $today);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            
                                            $total_actual_amount = 0; // Initialize the sum of actual amounts
                                            
                                            while ($row = $result->fetch_assoc()) {
                                                // Extract amount and commission
                                                $amount = isset($row['amount']) ? $row['amount'] : 0;
                                                $commission = isset($row['commission']) ? $row['commission'] : 0.0062; // Default commission rate if not set
                                            
                                                // Calculate additional value for the transaction
                                                $additional_value = 1 + $commission;
                                            
                                                // Calculate the actual amount for the transaction
                                                $actual_amount = $amount / $additional_value;
                                            
                                                // Add the actual amount to the total sum
                                                $total_actual_amount += $actual_amount;
                                            }

                                        ?>                                                      
               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹ <?php echo htmlspecialchars(number_format($total_actual_amount, 2)); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                       
                        
                            <!--Total Account verification-->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                              <a href="benificary_accn.php"> Total Account verification </a> </div>
                                             <?php
                                                $sql = mysqli_query($con, "SELECT * FROM verification WHERE usr_id NOT IN (2, 20)");
                                                $count = mysqli_num_rows($sql);
                                                $a = $count;
                                                ?>
                                                                             
               
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $a; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                      
                      

                         
                        <!-- <div class="col-xl-3 col-md-6 mb-4">-->
                        <!--<div class="card border-left-warning shadow h-100 py-2">-->
                        <!--    <div class="card-body">-->
                        <!--        <div class="row no-gutters align-items-center">-->
                                   <?php
                                    // date_default_timezone_set('Asia/Kolkata');
                                    // $today = date('Y-m-d');
                                    
                                    // // Query for fetching all 'amt' and 'commsion' from 'payout_v4' for today's date
                                    // $query = "SELECT amt, commsion FROM payout_v4 WHERE DATE(addedAt) = ?";
                                    // $stmt = $con->prepare($query);
                                    // $stmt->bind_param("s", $today); // Bind the date parameter
                                    // $stmt->execute();
                                    // $result = $stmt->get_result();
                                    
                                    // // Initialize total income
                                    // $total_income_today = 0.0;
                                    
                                    // // Iterate over each row
                                    // while ($row = $result->fetch_assoc()) {
                                    //     $amt = isset($row['amt']) ? (float)$row['amt'] : 0.0; // Fetch amt, default to 0
                                    //     $commsion = isset($row['commsion']) && $row['commsion'] ? (float)$row['commsion'] : 0.0062; // Fetch commsion, default to 0.0062
                                    
                                    //     // Calculate additional value for the current row
                                    //     $additional_value = 1 + $commsion;
                                        
                                    //     $actual_amount = $amt / $additional_value;
                                        
                                    //     $additional_amount_display = $amt - $actual_amount;
                                        
                                    //     // Add the current amt * additional_value to the total income
                                    //     $total_income_today += $additional_amount_display;
                                        
                                    //     // echo $actual_amount;
                                    // }
                                    ?>

                    
                    <!--                <div class="col mr-2">-->
                    <!--                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">-->
                    <!--                        Today's Income-->
                    <!--                    </div>-->
                    <!--                    <div class="h5 mb-0 font-weight-bold text-gray-800">-->
                    <!--                        ₹ <?php echo htmlspecialchars(number_format($total_income_today, 2)); ?>-->
                    <!--                    </div>-->
                    <!--                </div>-->
                    <!--                <div class="col-auto">-->
                    <!--                    <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>-->
                    <!--                </div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    <!-- Include Bootstrap JS and jQuery if not already included -->
                    
                    <script>
                        $(document).ready(function(){
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    </script>
                    
                    
                        
                        
                        

                        <!-- Earnings (Monthly) Card Example -->
                        <!--<div class="col-xl-3 col-md-6 mb-4">-->
                        <!--    <div class="card border-left-info shadow h-100 py-2">-->
                        <!--        <div class="card-body">-->
                        <!--            <div class="row no-gutters align-items-center">-->
                        <!--                <div class="col mr-2">-->
                        <!--                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Today's collection-->
                        <!--                    </div>-->

                        <!--                </div>-->
                        <!--                <div class="col-auto">-->
                        <!--                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->

                        <!-- Pending Requests Card Example -->
                        <!--<div class="col-xl-3 col-md-6 mb-4">-->
                        <!--    <div class="card border-left-warning shadow h-100 py-2">-->
                        <!--        <div class="card-body">-->
                        <!--            <div class="row no-gutters align-items-center">-->
                                       

                        <!--                <div class="col mr-2">-->
                        <!--                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">-->
                        <!--                        Today's Payout</div>-->
                        <!--                    <div class="h5 mb-0 font-weight-bold text-gray-800">₹ </div>-->
                        <!--                </div>-->
                        <!--                <div class="col-auto">-->
                        <!--                    <i class="fas fa-comments fa-2x text-gray-300"></i>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>
                    
                    


                    <!-- Content Row -->
                    <div class="row">


                    
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

<?php include('footer.php') ?>
