<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">Activity Log</div>
                 <div class="card-body">
                     
                      <?php
            include'connection.php';
        
            $user_id = $_SESSION['id'];
        
            // Prepare the SQL query with a placeholder for the user ID
            $query = "SELECT * FROM activity_log WHERE usr_id = ? ORDER BY entry_id DESC";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $user_id); // "i" means the parameter is an integer
            $stmt->execute();
            $result = $stmt->get_result();
            ?>
           
              <div style="overflow-y: auto; height: 340px">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  
                  <thead>
                    <tr>
                        <th>#</th>
                        <th>Last Login Date</th>
                        <th>Last Login Time</th>
                        <th>Device Type</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $displayCounter = 1; // Initialize the counter
                    while($row=$result->fetch_assoc()){ ?>
                    <tr>
                      <td><?= $displayCounter; ?></td>
                      <td><?= $row['datee']; ?></td>
                      <td><?= $row['entry_time']; ?></td>
                      <td><?= $row['deviceType']; ?></td>
                    </tr>
                    
                    <?php 
                    $displayCounter++;
                } ?>
                    
                  </tbody>
                </table>
            </div>
                 </div>
                
            </div>
            
        </div>
        
<?php include'footer.php' ?>