<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
            <div class="card mb-4">
                 <div class="card-header">Payment Link</div>
                
                   <?php
                        include('connection.php');
                        date_default_timezone_set('Asia/Kolkata'); // Set timezone to Asia/Kolkata
                        
                        $user_id = $_SESSION['id'];
                        
                        // Current timestamp for comparison
                        $currentTime = date('Y-m-d H:i:s');
                        
                        // Query to check and update status for Pending transactions
                        $query = "
                            SELECT 
                                glp.*, 
                                CASE 
                                    WHEN pv.status = 'Pending' AND TIMESTAMPDIFF(MINUTE, glp.addedat, ?) > 5 THEN 'Failed' 
                                    ELSE pv.status 
                                END AS status, 
                                pv.utr AS utr
                            FROM generate_link_payinv6 glp
                            LEFT JOIN payin_v6 pv ON glp.orderId = pv.orderId
                            WHERE glp.usr_id = ?
                            ORDER BY glp.addedat DESC;
                        ";
                        
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("si", $currentTime, $user_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        ?>

      
        <div class="card-header"><div style="color: red; font-weight: bold;">
          <i class="fas fa-exclamation-triangle" style="color: red;"></i>
          Warning: Every Payment Link will be valid for 6 minutes only 
        </div>
        </div>

        <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
    <table class="table table-bordered">
              
              <thead>
                <tr>
                  <th>#</th>
                  <th>Txn_date</th>
                  <th>orderId</th>
                  <th>Reciver name</th>
                  <th>Amount</th>
                  <!--<th>utr_number</th>-->
                  <th>Status</th>
                  <th>Paylink</th>
                  
                  
                </tr>
              </thead>
              <tbody>
                <?php
                $serial = 1;
                while($row=$result->fetch_assoc()){ ?>
        
                <tr>
                  <td><?= $serial++; ?></td>
                  <td><?= $row['addedat']; ?></td> 
                  <td><?= $row['orderId']; ?></td>
                  <td><?= $row['recivername']; ?></td>
                   <td><?= $row['amount']; ?></td>
                   <!--<td><?= $row['utr']; ?></td>-->
               <td style="color: 
                <?php 
                    if ($row['status'] == 'SUCCESS') echo 'green';
                    elseif ($row['status'] == 'Pending') echo 'blue'; // 'info' often means blue
                    elseif ($row['status'] == 'Failed') echo 'red';
                ?>">
                <?= $row['status']; ?>
            </td>
  <td style="word-wrap: break-word; white-space: nowrap; overflow-x: auto; max-width: 300px; scrollbar-width: none; -ms-overflow-style: none;">
    <style>
        /* Hide the scrollbar for WebKit browsers (Chrome, Safari, etc.) */
        td::-webkit-scrollbar {
            display: none;
        }
        .copy-icon {
            cursor: pointer;
            color: #007bff; /* Blue color for the icon */
            margin-left: 5px;
        }
        .copy-icon:hover {
            color: #0056b3; /* Darker blue on hover */
        }
    </style>
    <?php 
    if ($row['status'] === 'SUCCESS') {
        echo 'Payment Complete';
    } elseif ($row['status'] === 'Pending') {
        // Trim the URL for display purposes
        $trimmedPaylink = substr($row['paylink'], 0, 20) . (strlen($row['paylink']) > 20 ? '...' : '');
        
        // Display the trimmed version but include the full URL in a data attribute
        echo '<span id="paylink-display-' . $row['id'] . '">' . htmlspecialchars($trimmedPaylink) . '</span>';
        echo '<span class="copy-icon" data-full-url="' . htmlspecialchars($row['paylink']) . '" onclick="copyFullUrl(this)">📋</span>';
    } elseif ($row['status'] === 'Failed') {
        echo 'Link Expired';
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
        
<?php include'footer.php' ?>

<script>
function copyFullUrl(element) {
    // Get the full URL from the data attribute
    var fullUrl = element.getAttribute("data-full-url");

    // Create a temporary input element to copy the text
    var tempInput = document.createElement("input");
    tempInput.value = fullUrl;
    document.body.appendChild(tempInput);

    // Select and copy the text
    tempInput.select();
    tempInput.setSelectionRange(0, 99999); // For mobile devices
    document.execCommand("copy");

    // Remove the temporary input element
    document.body.removeChild(tempInput);

    // Optionally alert or indicate success
    alert("Full URL copied to clipboard!");
}


</script>