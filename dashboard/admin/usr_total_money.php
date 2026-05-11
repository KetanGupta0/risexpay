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
              <th>Join Date</th>
              <th>Client Id</th>
              <th>Client Name</th>
              <th>Client Email</th>
              <th>Current Balance</th>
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
              <td><?= $row['add_date']; ?></td>
              <td><?= $row['usr_id']; ?></td>
              <td><?= $row['uname']; ?></td>
              <td><?= $row['email']; ?></td>
              <td><?= number_format((float)$final_amount, 2, '.', '') ?></td>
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
