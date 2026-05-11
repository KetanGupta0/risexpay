<?php include'header.php' ?>

<style>
    input[type="password"] {
        width: 200px; /* Adjust width as needed 
    }

    i.fas {
        cursor: pointer;
        margin-left: 10px;
        color: #007bff; /* Adjust color as needed */
    }
    
    .switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 34px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: #4CAF50;
}

input:checked + .slider:before {
    transform: translateX(26px);
}

</style>


      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
               
                <div class="card-header"> <a class="badge badge-danger" href="manual_settlement.php">Back</a> Manual Settlements</div>
                 <div class="p-4">
                     <?php
                     $accno = $_GET['accno'];
                     ?>
                      <h4>TXN Details For <?php echo $accno ?> </h4>
                
                  <?php
  session_start();
$user_id = $_SESSION['id'];
$accno = $_GET['accno'];

$query = " SELECT * FROM manual_settle_acn_txn WHERE usr_id = ? and accn=? order by txn_date desc";

$stmt = $conn->prepare($query);
$stmt->bind_param("is", $user_id, $accno);
$stmt->execute();
$result = $stmt->get_result();
    ?>
    
     <div class="table-responsive pt-3">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>#</th>
              <th>TXN Date</th>
              <th>TXN ID</th>
              <!--<th>Amount</th>-->
              <th>Deduct Amount</th>
              <!--<th>TXN Commsion</th>-->
              <th>Status</th>
              
              
            </tr>
          </thead>
             <?php 
            $serial = 1;
            while ($row = $result->fetch_assoc()) {
                $additional_value = 1 + (isset($row['commission']) && $row['commission'] ? $row['commission'] : 0.0062); // Default 0.0062
                $actual_amount = $row['amount'] / $additional_value;
            ?>
                <tr>
                    <td><?= $serial++; ?></td>
                    <td><?= $row['txn_date']; ?></td>
                    <td><?= $row['txn_id']; ?></td>
                    <!--<td><?= $actual_amount; ?></td>-->
                    <td><?= $row['amount']; ?></td>
                    <!--<td><?= $row['commission']; ?></td>-->
                    <td>
                        <?php 
                        $status = $row['status'];
                        
                        // Determine the button class based on status
                        if ($status == 'Processing') {
                            echo '<button class="badge badge-info">Processing</button>';
                        } elseif ($status == 'SUCCESS') {
                            echo '<button class="badge badge-success">Success</button>';
                        } elseif ($status == 'FAILED') {
                            echo '<button class="badge badge-danger">Failed</button>';
                        } else {
                            echo '<button class="badge badge-secondary">Unknown</button>'; // Default if status is unexpected
                        }
                        ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
        
        </table>
        </div>
        
            
                 </div>
                
            </div>
            
        </div>
        
<?php include'footer.php' ?>





    
    
    