<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">Manual Settlement Report</div>
                 <div class="p-3">
                     
                     
                
                  <?php
              session_start();
            $user_id = $_SESSION['id'];
            
            $query = " SELECT * FROM manual_settle_acn_txn WHERE usr_id = ? order by txn_date desc";
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
                ?>
    
     <div class="table-responsive pt-1">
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