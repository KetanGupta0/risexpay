<?php
session_start();

include 'connection.php';

if($_SESSION['is_login']){
      $uname = $_SESSION['uname'];
}else{
    header("Location: index.php");
}



?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Dashboard</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.6.0/js/bootstrap.min.js"></script>

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">
 

</head>


<body id="page-top">

<!-- Expiry Warning Modal -->
<div class="modal fade" id="expiryWarningModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-top: 5px solid #dc3545;">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>Important Notice
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <h5 class="text-danger fw-bold mb-2" id="expiry-warning-days"></h5>
        <p class="mb-0">Buy the full package now and get your own website soon!</p>
      </div>

      <div class="modal-footer justify-content-center">
        <a href="https://rockypayz.shop/" class="btn btn-danger px-4">Buy Package</a>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>



  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="main.php">
        <div class="sidebar-brand-icon rotate-n-15">
        <i class="fas fa-credit-card"></i>
        </div>
           <?php

        // Fetch the latest company name
        $sql = "SELECT company_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $con->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        
        $companyName = $row ? htmlspecialchars($row['company_name']) : 'Your Company';
        ?>
        
        <div class="sidebar-brand-text mx-3"><?= $companyName ?></sup></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item active">
        <a class="nav-link" href="main.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <!-- <hr class="sidebar-divider"> -->

    

      <!-- Divider -->
     

      <!-- Heading -->
      <div class="sidebar-heading">
      </div>
        
      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">
        
    
      
       <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse_view_txn"
                    aria-expanded="true" aria-controls="collapse_view_add">
                   <i class="fas fa-money-check-alt"></i>
                    <span>Transaction</span>
                </a>
                <div id="collapse_view_txn" class="collapse" aria-labelledby="heading_collapse_service_user" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Transaction:</h6>
                        <a class="collapse-item" href="all_txn.php">ALL TXN</a>
                         <a class="collapse-item" href="usr_txn.php">User TXN</a>
                         <a class="collapse-item" href="usr_total_money.php">User Mainbalance</a>
                         <!--<a class="collapse-item" href="usr_track_txn.php">User Each Day track</a>-->
                    </div>
                </div>
            </li>
            
            
            
        
        <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse_view_add"
                    aria-expanded="true" aria-controls="collapse_view_add">
                   <i class="fas fa-user"></i>
                    <span>View/Add</span>
                </a>
                <div id="collapse_view_add" class="collapse" aria-labelledby="heading_collapse_service_user" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">View/Add:</h6>
                        <a class="collapse-item" href="viewuser.php">View/Add User</a>
                          <a class="collapse-item" href="viewacc.php">View/Add Account</a>
                    </div>
                </div>
            </li>
            
            
          
            
           
            
            

      
      <!--<li class="nav-item">-->
      <!--  <a class="nav-link" href="request_money.php">-->
      <!--    <i class="fas fa-user-plus"></i>-->
      <!--    <span>Request Money</span></a>-->
      <!--</li>-->
      

       <!--Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse_service_user"
                    aria-expanded="true" aria-controls="collapse_service_user">
                   <i class="fas fa-cogs"></i>
                    <span>User_Service</span>
                </a>
                <div id="collapse_service_user" class="collapse" aria-labelledby="heading_collapse_service_user" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">User_Service:</h6>
                        <!--<a class="collapse-item" href="usr_commision.php">User Commison</a>--> 
                        <a class="collapse-item" href="view_user_commission.php">User Commison</a>
                         <!--<a class="collapse-item" href="usr_hold.php">User Hold amount</a>-->
                          <a class="collapse-item" href="usr_utils.php">User Utils</a>
                         <a class="collapse-item" href="unclaimed_payin.php">Unclaimed</a>
                          <a class="collapse-item" href="unclaimed_payout.php">Unclaimed Payout</a>
                    </div>
                </div>
            </li>
            
            
      
       <!--Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse_service"
                    aria-expanded="true" aria-controls="collapse_service">
                   <i class="fas fa-cogs"></i>
                    <span>Service</span>
                </a>
                <div id="collapse_service" class="collapse" aria-labelledby="heading_collapse_service" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Service:</h6>
                          <a class="collapse-item" href="viewuserstatus.php">User Status</a>
                        <a class="collapse-item" href="kyc.php">KYC Details</a>
                         <a class="collapse-item" href="dispute.php">Dispute</a>
                    </div>
                </div>
            </li>
            
            <!--Nav Item - IMB Payment Gateway -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse_imb_gateway"
                    aria-expanded="true" aria-controls="collapse_imb_gateway">
                   <i class="fas fa-credit-card"></i>
                    <span>IMB Payment Gateway</span>
                </a>
                <div id="collapse_imb_gateway" class="collapse" aria-labelledby="heading_collapse_imb_gateway" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">IMB Gateway:</h6>
                        <a class="collapse-item" href="imb_settlement.php">Settlement Management</a>
                        <a class="collapse-item" href="imb_settlement.php">View All Orders</a>
                    </div>
                </div>
            </li>
            
      
      <!--<li class="nav-item">-->
      <!--  <a class="nav-link" href="viewuserstatus.php">-->
      <!--    <i class="fas fa-user-plus"></i>-->
      <!--    <span>User Status</span></a>-->
      <!--</li>-->
      
      <!--<li class="nav-item">-->
      <!--  <a class="nav-link" href="kyc.php">-->
      <!--    <i class="fas fa-user-plus"></i>-->
      <!--    <span>KYC Details</span></a>-->
      <!--</li>-->

      

      <!--     <li class="nav-item">-->
      <!--  <a class="nav-link" href="viewnotice.php">-->
      <!--    <i class="fas fa-bell"></i>-->
      <!--    <span>Send Notie</span></a>-->
      <!--</li>-->
      
             <!--Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                   <i class="fas fa-money-bill-alt"></i>
                    <span>Money</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Money Components:</h6>
                          <a class="collapse-item" href="add_money.php">Add Money</a>
                        <a class="collapse-item" href="deduct_money.php">Dedut Money</a>
                    </div>
                </div>
            </li>
      
      <!-- <li class="nav-item">-->
      <!--  <a class="nav-link" href="add_money.php">-->
      <!--    <i class="fas fa-fw fa-table"></i>-->
      <!--    <span>Add Money</span></a>-->
      <!--</li>-->
      
      <!--<li class="nav-item">-->
      <!--  <a class="nav-link" href="deduct_money.php">-->
      <!--    <i class="fas fa-fw fa-table"></i>-->
      <!--    <span>Dedut Money</span></a>-->
      <!--</li>-->
      
      <!--<li class="nav-item">-->
      <!--  <a class="nav-link" href="dispute.php">-->
      <!--   <i class="fas fa-exclamation-triangle"></i>-->
      <!--    <span>Dispute</span></a>-->
      <!--</li>-->
      
      
        <!--Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo_utills"
                    aria-expanded="true" aria-controls="collapseTwo_utills">
                   <i class="fas fa-money-bill-alt"></i>
                    <span>Utills</span>
                </a>
                <div id="collapseTwo_utills" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Utills Components:</h6>
                         <a class="collapse-item" href="website_utils.php">Website Utills</a>
                       <a class="collapse-item" href="changepwd.php">Change Password</a>
                    </div>
                </div>
            </li>

   
     
      
      <!--   <li class="nav-item">-->
      <!--  <a class="nav-link" href="changepwd.php">-->
      <!--    <i class="fas fa-key"></i> -->
      <!--    <span>Change Password</span></a>-->
      <!--</li>-->
      
       <li class="nav-item">
       <a  class="nav-link"href="logout.php" data-toggle="modal" data-target="#logoutModal">  <i class="fas fa-sign-out-alt"></i> </i><span>Logout</span></a>
         </li>

       

      <!--     <li class="nav-item">-->
      <!--  <a class="nav-link" href="viewpopup.php">-->
      <!--    <i class="fas fa-fw fa-table"></i>-->
      <!--    <span>Send Popup</span></a>-->
      <!--</li>-->

           

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

     <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
             <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                            </button>
      <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">
              
              <?php
            
            $mid = 'RPAYZ5799011704';
            $apikey = 'ceq9qd8jui4ct45i';
            
             $api_url = 'https://api.rockypayz.shop/api/v1/CheckBalance';
            
            // Define the payload for create_order
            $data = array(
                "mid" => $mid,
                "apikey" => $apikey
            );
            
            // Initialize cURL
            $ch = curl_init();
            
            
            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, $api_url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($data))
            ));
            
            // Execute cURL request
            $response = curl_exec($ch);
            curl_close($ch);
            $response_data = json_decode($response, true);
            //  echo json_encode($response_data);
             
             $balance = $response_data['data']['Main_Balance']
            ?>

              
                  <!-- Nav Item - Lara Wallet -->
                      <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link">
                                <i class="fas fa-wallet fa-fw"></i>
                                <span id="wallet-balance" class="ml-1 badge badge-danger" style="font-weight:600;"> <?php echo $balance ?></span>
                            </a>
                        </li>
                        
                        
              
              
                           <?php
                          $sql=mysqli_query($con,"select * from website_lead where view='0' ");
                          $count=mysqli_num_rows($sql);
                          $a=$count;
                          ?>
                         
              
                            <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                           
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                
                              
                                <!-- Counter - Messages -->
                              <?php if ($a > 0): ?>
                                <span class="badge badge-danger badge-counter"><?= $a; ?></span>
                            <?php endif; ?>
                            </a>
                            
                             
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                   <?= $a; ?> Unread Message
                                </h6>
                                
                
                                 <?php
                                $query = "SELECT * from website_lead where view='0'  ORDER BY createdat desc limit 2";
                                $stmt=$con->prepare($query);
                                $stmt->execute();
                                $result=$stmt->get_result();
                                ?>
                                     <?php 
                                $serial = 1;
                                
                                if ($result->num_rows > 0) { 
                                    while ($row = $result->fetch_assoc()) { 
                                        $leadId = $row['id'];
                                
                                        // Generate the link
                                        $link = "update_view_and_redirect.php?id=" . urlencode($leadId);
                                        ?>
                                        
                                        <a class="dropdown-item d-flex align-items-center" href="<?= $link; ?>">
                                            <div class="font-weight-bold">
                                                <div class="text-truncate"><?= htmlspecialchars($row['msg'], ENT_QUOTES, 'UTF-8'); ?>.</div>
                                                <div class="small text-gray-500"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?> · <?= htmlspecialchars($row['createdat'], ENT_QUOTES, 'UTF-8'); ?></div>
                                            </div>
                                        </a>
                                        
                                    <?php 
                                    } 
                                } else { 
                                    ?>
                                    <div class="dropdown-item text-center">
                                        <div class="font-weight-bold">
                                            <div class="text-truncate">No new messages available.</div>
                                        </div>
                                    </div>
                                <?php 
                                } 
                                ?>

                                
                                <a class="dropdown-item text-center small text-gray-500" href="website_lead.php">Read More Messages</a>
                            </div>
                        </li>

           


   <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
               <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
              data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <span class="mr-2 d-none d-lg-inline text-gray-600 small" style="text-transform:capitalize;"><?php echo $name ?></span>
              <img class="img-profile rounded-circle"
              src="https://raw.githubusercontent.com/StartBootstrap/startbootstrap-sb-admin-2/f0309881ef82794a1bd6257cd321801bc38a0f3d/img/undraw_profile.svg">
          </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <!--<a class="dropdown-item" href="#">-->
                <!--  <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>-->
                <!--  Profile-->
                <!--</a>-->
                <!--<a class="dropdown-item" href="#">-->
                <!--  <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>-->
                <!--  Settings-->
                <!--</a>-->
               <a class="dropdown-item" href="changepwd.php">
                    <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                    Change Password
                </a>
                <a class="dropdown-item" href="bulksms.php">
                    <i class="fas fa-envelope fa-sm fa-fw mr-2 text-gray-400"></i>
                    Bulk SMS
                </a>
                <a class="dropdown-item" href="viewnotice.php">
                    <i class="fas fa-bullhorn fa-sm fa-fw mr-2 text-gray-400"></i>
                    Notice
                </a>
                
              
               

                <div class="dropdown-divider"></div>

                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
                
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->

          <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>
  
  
                  <script>
    // Get the sidebar toggle button
    const sidebarToggle = document.getElementById("sidebarToggleTop");
    // Get the date/time container
    const dateTimeContainer = document.getElementById("dateTimeContainer");

    // Add event listener to the sidebar toggle button
    sidebarToggle.addEventListener("click", function() {
        // Toggle the visibility of the date/time container
        dateTimeContainer.classList.toggle("d-none");
    });
</script>




<!--side bar close-->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Only run on mobile screens
    if (window.innerWidth < 768) {
        document.body.classList.add('sidebar-toggled');
        const sidebar = document.getElementById('accordionSidebar');
        if (sidebar) sidebar.classList.add('toggled');
    }
});
</script>

<script>
document.addEventListener('click', function (event) {

    // Only apply on mobile (below 768px)
    if (window.innerWidth >= 768) {
        return; // do nothing on tablet/laptop/desktop
    }

    const sidebar = document.getElementById('accordionSidebar');
    const toggleBtn = document.getElementById('sidebarToggleTop');

    // Safety check
    if (!sidebar || !toggleBtn) return;

    // If user taps outside sidebar AND outside toggle button
    if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
        document.body.classList.add('sidebar-toggled');
        sidebar.classList.add('toggled');
    }
});
</script>

