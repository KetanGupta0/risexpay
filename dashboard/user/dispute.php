<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
               <?php
      include('connection.php');
       $user_id = $_SESSION['id'];
     
      
      $query="SELECT * FROM dispute_transaction WHERE usr_id=? ORDER BY inert_date DESC";
      $stmt=$conn->prepare($query);
      $stmt->bind_param("i", $user_id); 
      $stmt->execute();
      $result=$stmt->get_result();
      ?>
      
      <div class="card mb-4">
        <div class="card-header">Dispute Transactions </div>
        <div class="card-body">
          
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              
              <thead>
                <tr>
                  <th>#</th>
                  <th>Created</th>
                  <th>Recived from</th>
                  <th>txn_date</th>
                  <th>txn_id</th>
                  <th>utr_number</th>
                  <th>Amount</th>
                  <th>Status</th>
                  
                  
                </tr>
              </thead>
              <tbody>
                <?php
                $serial = 1;
                while($row=$result->fetch_assoc()){ ?>
        
                <tr>
                  <td><?= $serial++; ?></td>
                  <td><?= $row['inert_date']; ?></td> 
                  <td><?= $row['dispute_name']; ?></td>
                  <td><?= $row['txn_date']; ?></td>
                  <td><?= $row['txn_id']; ?></td>
                   <td><?= $row['utr']; ?></td>
                  <td><?php echo htmlspecialchars(number_format($row['amt'], 2)); ?></td>
                <td>
                <?php 
                if ($row['status'] == 'Pending') {
                    echo '<span class="badge badge-danger">Pending</span>';
                } elseif ($row['status'] == 'reject') {
                    echo '<span class="badge badge-danger">Reject</span>';
                } elseif ($row['status'] == 'money refunded') {
                   echo '<span class="badge badge-success">Refund ' . htmlspecialchars(number_format($row['amt'], 2)) . '</span>';

                } else {
                    echo $row['status'];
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
        <!-- /.container-fluid -->
            
            
        </div>
        
<?php include'footer.php' ?>