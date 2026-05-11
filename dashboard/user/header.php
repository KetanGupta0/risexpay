<?php
session_start();

// // Auto logout after 5 minutes (300 seconds) of inactivity
// $inactive = 20; // seconds

// if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $inactive) {
//     // Session expired — clear and redirect
//     session_unset();
//     session_destroy();
//     header("Location: index.php");
//     exit();
// }

// // Update last activity time
// $_SESSION['last_activity'] = time();

if($_SESSION['is_login']){
      $name = $_SESSION['uname'];
}else{
    header("Location: index.php");
}

include 'activity_log_function.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <title>Dashboard | RiseXpay </title>
  <!-- base:css -->
  <link rel="stylesheet" href="assets/vendors/typicons/typicons.css">
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

   <script>
    // Disable right-click on the entire page
    document.addEventListener('contextmenu', function(e) {
      e.preventDefault();
    });
  </script>
  
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- endinject -->
  <link rel="icon" type="image/png" href="assets/images/favicon_io/favicon.png">

  

   <style>
     body {
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    color: #222; /* darker text for good contrast */
  }

  h1, h2, h3, h4, h5, h6 {
    font-weight: 700; /* bolder for headings */
    letter-spacing: 0.5px;
  }

  p, label, span, a, button {
    font-weight: 500;
  }
  /* Navbar styles */
  .navbar-breadcrumb {
    background-color: #890cff; /* Add a professional color */
    color: #ff0c17;
    padding: 10px 15px;
    overflow: hidden;
  }
  
  /* Fixed marquee bar at the top */
/*.fixed-marquee {*/
/*  position: fixed;*/
  /*z-index: 1200; */
/*  font-weight: 600;*/
/*  text-align: center;*/
/*}*/

  /* Marquee container styles */
  .marquee-container {
    width: 100%;
    overflow: hidden;
    position: relative;
  }

  /* Marquee text styles */
  .marquee {
    display: inline-block;
    white-space: nowrap;
    animation: marquee 25s linear infinite;
    font-size: 16px;
    color: #f0edf3;
    font-weight: bold;
    text-transform: capitalize;
  }

  /* Keyframes for the marquee animation */
  @keyframes marquee {
    0% {
      transform: translateX(100%);
    }
    100% {
      transform: translateX(-100%);
    }
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .marquee {
      font-size: 14px;
    }
  }
  
   .dropdown-item:focus, .dropdown-item:hover {
            background-color: transparent !important;
            color: inherit !important;
        }
        
        .navbar-dropdown {
  padding: 8px !important;
}

.navbar-dropdown .dropdown-item {
  padding: 5px 10px;
  font-size: 14px;
}

.navbar-dropdown .dropdown-header {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
}

.navbar-dropdown hr {
  margin: 5px 0;
}

/* Container */
.top-info {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 6px 12px;
  font-family: 'Poppins', sans-serif;
  color: #222;
}

/* Greeting text */
#greeting {
  font-size: 1rem;
  font-weight: 600;
  margin-bottom: 2px;
}

/* Date and time */
#datetime {
  font-size: 0.9rem;
  color: #555;
}

#datetime span {
  margin: 0 2px;
}

@keyframes sparkle {
    0% { text-shadow: 0 0 5px #ff0000, 0 0 10px #ff0000, 0 0 15px #ff0000, 0 0 20px #ff9900, 0 0 30px #ff9900; }
    50% { text-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00, 0 0 15px #00ff00, 0 0 20px #00cc99, 0 0 30px #00cc99; }
    100% { text-shadow: 0 0 5px #0000ff, 0 0 10px #0000ff, 0 0 15px #0000ff, 0 0 20px #cc33cc, 0 0 30px #cc33cc; }
}

.sparkle-text {
    font-weight: bold;
    text-align: center;
    color: #fff;
    background: linear-gradient(to left, #ff6600, #ff0000, #33cc33, #0033cc, #cc33cc);
    background-clip: text;
    -webkit-background-clip: text;
    animation: sparkle 1.5s infinite alternate;
}
   .navbar .navbar-brand-wrapper .navbar-brand-inner-wrapper {
    margin-right: 1.3rem;
    margin-left: 0.4rem;
}

/*sidebar fixed*/

.sidebar {
  position: fixed;
  z-index: 1000;      /* keep it above other elements */
  overflow-y: scroll;
  height: calc(100vh - 80px); /* if your header is 80px tall 
  /*top:100px;*/
  scrollbar-width: thin;             /* Firefox */
  scrollbar-color: #999 transparent; /* Firefox */
}
/* Push main content to the right */
.main-panel {
  margin-left: 250px; /* match sidebar width */
}

/* Responsive behavior (mobile & tablet) */
@media (max-width: 991px) {
  
  .main-panel {
    margin-left: 0;
  }
}



.nav-link .fa-bell {
  transition: transform 0.2s ease;
}

.nav-link:hover .fa-bell {
  transform: scale(1.1);
}

.dropdown-menu h6 {
  font-weight: 600;
  color: #222;
}

.preview-item {
  padding: 10px 15px;
  border-bottom: 1px solid #eee;
  transition: background 0.2s;
}

.preview-item:last-child {
  border-bottom: none;
}

.preview-item:hover {
  background: #f9f9f9;
}

.count {
  position: absolute;
  top: 8px;
  right: 10px;
  height: 8px;
  width: 8px;
  border-radius: 50%;
  background-color: #dc3545;
}


</style>


</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
            
 <?php
//           include 'connection.php';
//     $sql = "SELECT id, logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";  // Change query if needed
//     $result = $conn->query($sql);
    
//     if ($result->num_rows > 0) {
//         // Fetch the first row (assuming there's only one logo name you want)
//         $row = $result->fetch_assoc();
//         $logo_name = $row['logo_name'];  // Store the logo name
//     } else {
//         echo "No logo found.";
//         $logo_name = '';  // Optional: Set an empty string if no logo is found
//     }
?>

<a class="navbar-brand brand-logo" href="usrpanel.php">

     <?php
        // fetch latest logo
        $sql = "SELECT logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        $logoPath = $row ? "../admin/uploads/logos/" . htmlspecialchars($row['logo_name']) : "../assets/default-logo.png";
        ?>
        
        <img src="<?= $logoPath ?>" alt="RiseXpay Logo" class="logo big-logo" style="width:400px !important; height:60px;">
    
    <!--<img src="https://rockypayz.shop/logo.png" alt="brand-logo" style="width:400px !important; height:60px;">-->
    
</a>

          
          
          <a class="navbar-brand brand-logo-mini" href="usrpanel.php"><img src="assets/images/logo-mini.svg" alt="logo"/></a>
          
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav me-lg-2">
            
          <!-- <li class="nav-item nav-profile dropdown">
           <a class="nav-link" href="#" data-bs-toggle="dropdown" id="profileDropdown">
             <img src="assets/images/faces/face1.jpg" alt="profile"/>
             <span class="nav-profile-name"><?php echo $_SESSION['uname'];?></span>
           </a>
           <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
             <a class="dropdown-item">
               <i class="typcn typcn-cog-outline text-primary"></i>
               Settings
             </a>
             <a class="dropdown-item" href='logout.php'>
               <i class="typcn typcn-eject text-primary"></i>
               Logout
             </a>
           </div>
          </li> -->
          
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const greetingElement = document.querySelector("#greeting");
        const currentTime = new Date();
        const hours = currentTime.getHours();

        let greetingMessage = "";
        let greetingIcon = "";

        if (hours >= 0 && hours < 12) {
            greetingMessage = "Good Morning";
            greetingIcon = "🌅"; // Sunrise icon
        } else if (hours >= 12 && hours < 17) {
            greetingMessage = "Good Afternoon";
            greetingIcon = "☀️"; // Full sun icon
        } else {
            greetingMessage = "Good Evening";
            greetingIcon = "🌇"; // Sunset icon
        }
        
         <?php 
    // Get the username and trim it to 5 words
    $uname = $_SESSION['uname'];
      $trimmed_uname = substr($uname, 0, 15);
  ?>

    greetingElement.innerHTML = `${greetingIcon} ${greetingMessage}, <span class="sparkle-text"><?php echo $trimmed_uname; ?></span>`;
    });
</script>

<script>
    function updateButtonDateTime() {
        const button = document.getElementById('current-time');
        const now = new Date();

        // Create a formatter for the Asia/Kolkata timezone
        const options = {
            day: '2-digit',
            month: 'short',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true, // 12-hour format
            timeZone: 'Asia/Kolkata'
        };
        const formattedDateTime = new Intl.DateTimeFormat('en-US', options).formatToParts(now);

        // Extract parts of the date and time
        const day = formattedDateTime.find(part => part.type === 'day').value;
        const month = formattedDateTime.find(part => part.type === 'month').value;
        const year = formattedDateTime.find(part => part.type === 'year').value;
        const hour = formattedDateTime.find(part => part.type === 'hour').value;
        const minute = formattedDateTime.find(part => part.type === 'minute').value;
        const ampm = formattedDateTime.find(part => part.type === 'dayPeriod').value; // AM/PM

        // Combine hour and minute with AM/PM
        const updatedTime = `${hour}:${minute} ${ampm}`;

        // Combine into the desired format
        const updatedDateTimeString = `${day} ${month} ${year} ${updatedTime}`;
        button.innerHTML = updatedDateTimeString;
    }

    // Update button text when the page loads and every second
    document.addEventListener('DOMContentLoaded', function() {
        updateButtonDateTime(); // Update immediately
        setInterval(updateButtonDateTime, 1000); // Update every second
    });
</script>


          <li class="nav-item nav-user-status text-center top-info">
          <div id="greeting"></div>
          <div id="datetime">
            <span id="current-date"></span>
            <span id="current-time"></span>
          </div>
        </li>

        
        </ul>
        
        
        <ul class="navbar-nav navbar-nav-right">
            
        <!--     <li class="nav-item dropdown">-->
        <!--  <a class="nav-link count-indicator dropdown-toggle d-flex justify-content-center align-items-center" -->
        <!--     href="lock_screen.php">-->
        <!--       <i onclick="goToLockScreen()" style="cursor: pointer;">-->
        <!--     <img src="images/lock_scrn.png" alt="Lock Screen Icon" width="20">-->
        <!--</i>-->
        
        <!--  </a>-->
         
        <!--</li>-->
        
                    <?php
            include 'connection.php';
            
            // Fetch latest notices
            $query = "SELECT notice FROM notice ORDER BY id DESC LIMIT 5"; // latest 5
            $result = $conn->query($query);
            
            $notices = [];
            while ($row = $result->fetch_assoc()) {
                $notices[] = htmlspecialchars($row['notice']);
            }
            ?>
            
            <!-- Notice Dropdown -->
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator dropdown-toggle d-flex justify-content-center align-items-center" 
                 id="noticeDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-bell" style="font-size: 20px; color: #333;"></i>
                <?php if (count($notices) > 0): ?>
                  <span class="count bg-danger"></span> <!-- red dot if new notices -->
                <?php endif; ?>
              </a>
            
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="noticeDropdown" style="width: 280px;">
                <h6 class="p-3 mb-0 border-bottom">Notices</h6>
            
                <?php if (count($notices) > 0): ?>
                  <?php foreach ($notices as $notice): ?>
                    <a class="dropdown-item preview-item">
                      <div class="preview-item-content">
                        <p class="preview-subject mb-1"><?php echo $notice; ?></p>
                      </div>
                    </a>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="dropdown-item text-center text-muted p-3">No new notices</div>
                <?php endif; ?>
              </div>
            </li>

            
            
        





      <li class="nav-item dropdown">
          <a class="nav-link count-indicator dropdown-toggle d-flex justify-content-center align-items-center" 
             id="messageDropdown" href="#" data-bs-toggle="dropdown">
            <i class="typcn typcn-user mx-0"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right navbar-dropdown" 
               aria-labelledby="messageDropdown" style="padding: 10px;">
            <p class="mb-2 fw-normal dropdown-header" style="margin: 0; font-size: 14px;">
              <?php 
               $uname =  $_SESSION['uname'];
                $trimmed_uname = substr($uname, 0, 10); // Limit to first 5 characters
                $usr_type = $_SESSION['usr_type'];
                echo $trimmed_uname . " (" . $usr_type . ")";
              ?>
            </p>

            <a class="dropdown-item preview-item" href="changepwd.php" style="padding: 5px 10px;">
              <i class="typcn typcn-cog-outline text-primary"></i>
              Change Password
            </a>
            <a class="dropdown-item preview-item" href="activitylog.php" style="padding: 5px 10px;">
              <i class="typcn typcn-cog-outline text-primary"></i>
              Activity Log
            </a>
            <a class="dropdown-item preview-item" href="myprofile.php" style="padding: 5px 10px;">
              <i class="typcn typcn-user-add-outline text-primary"></i>
              My Profile
            </a>
            <hr style="margin: 5px 0;">
            <a class="dropdown-item preview-item" href="#" data-bs-toggle="modal" 
               data-bs-target="#logoutModal" style="padding: 5px 10px;">
              <i class="typcn typcn-eject text-primary"></i>
              Logout
            </a>
          </div>
        </li>


          
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="typcn typcn-th-menu"></span>
        </button>
      </div>
    </nav>
    
     <?php

        // Fetch the latest company name
        $sql = "SELECT company_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        
        $companyName = $row ? htmlspecialchars($row['company_name']) : 'Your Company';
        ?>
        
  <!-- marquee text -->
<!-- Fixed marquee notice -->
<nav class="navbar-breadcrumb col-12 p-0 fixed-marquee">
  <div class="marquee-container">
    <div class="marquee">
      Urgent Notice: Never Share Your Login OTP / PIN or Any Confidential Information with Anyone. 
      Always Keep Your Transactional Security PIN Safe While Making Online Payments. 
      Thank You || <?= $companyName ?>
    </div>
  </div>
</nav>

    
    
    
    <div class="container-fluid page-body-wrapper">      
      <!-- partial:partials/_sidebar.html -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
      <ul class="nav">
          
        <li class="nav-item">
          <a class="nav-link" href="usrpanel.php">
            <i class="typcn typcn-device-desktop menu-icon"></i>
            <span class="menu-title">Dashboard</span>
          </a>
        </li> 
        
        
         <li class="nav-item">
          <a class="nav-link" href="fill_kyc.php">
            <i class="typcn typcn-starburst-outline menu-icon"></i>
            <span class="menu-title">KYC Verification</span>
          </a>
        </li>
        
        <!--<li class="nav-item">-->
        <!--  <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#kycModal">-->
        <!--    <i class="typcn typcn-document-text menu-icon"></i>-->
        <!--    <span class="menu-title">Your KYC</span>-->
        <!--  </a>-->
        <!--</li>-->
          

          
          
          <li class="nav-item">
            <a class="nav-link" href="leisure.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">Wallet Ledger</span>
            </a>
          </li>
          
          <!-- <li class="nav-item">-->
          <!--  <a class="nav-link" href="dispute.php">-->
          <!--    <i class="typcn typcn-warning menu-icon"></i>-->
          <!--    <span class="menu-title">All Dispute</span>-->
          <!--  </a>-->
          <!--</li>-->
          
          <li class="nav-item">
            <a class="nav-link" href="all_txn.php">
              <i class="typcn typcn-arrow-sorted-down menu-icon"></i>
              <span class="menu-title">All Txn</span>
            </a>
          </li>
          
          <!--<li class="nav-item">-->
          <!--  <a class="nav-link" href="">-->
          <!--    <i class="typcn typcn-mortar-board menu-icon"></i>-->
          <!--    <span class="menu-title">Payment Link</span>-->
          <!--  </a>-->
          <!--</li>-->
          
           <?php
             include('connection.php');
            // Assuming you have a database connection established
            $user_id = $_SESSION['id']; // Or wherever you store the user ID
            
            $query = "SELECT payin_status, payout_status,usr_type,payout_version,bulk_pay,kyc,ip_add_required FROM newusr WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($payin_status, $payout_status, $usr_type,$payout_version,$bulk_pay,$kyc,$ip_add_required);
            $stmt->fetch();
            $stmt->close();
            ?>
            
             <?php if ($kyc == 0 or 1): ?>
             
             <?php endif; ?>
          
           <?php if ($kyc == 2): ?>
           
              <li class="nav-item">
            <a class="nav-link" href="load_wallet.php">
              <i class="fa-solid fa-wallet menu-icon"></i>
              <span class="menu-title">Load Wallet</span>
            </a>
          </li>
          
          
          <?php if ($payin_status == 'active'): ?>
              
              
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#payin" aria-expanded="false" aria-controls="ui-basic">
              <i class="typcn typcn-credit-card menu-icon"></i>
              <span class="menu-title">Payin</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="payin">
              <ul class="nav flex-column sub-menu">
                <!-- <li class="nav-item"> <a class="nav-link" href="load_wallet.php">Load Wallet</a></li>
                <li class="nav-item"> <a class="nav-link" href="payment_link.php">Payment Link</a></li>
                <li class="nav-item"> <a class="nav-link" href="imbpayout.php">Payment Intent</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="imb_payin.php"><i class="fa-solid fa-wallet" style="margin-right: 5px;"></i>Payin V1</a></li>
                <li class="nav-item"> <a class="nav-link" href="imb_transactions.php"><i class="fa-solid fa-history" style="margin-right: 5px;"></i>Transactions</a></li>
                <li class="nav-item"> <a class="nav-link" href="imb_settlement.php"><i class="fa-solid fa-file-invoice" style="margin-right: 5px;"></i>Settlement</a></li>
              </ul>
            </div>
          </li>  
          
            <?php endif; ?>
            
              <?php if ($payout_status == 'active'): ?>
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#payout" aria-expanded="false" aria-controls="ui-basic">
              <i class="typcn typcn-briefcase menu-icon"></i>
              <span class="menu-title">Payout</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="payout">
              <ul class="nav flex-column sub-menu">
                  
                  
               <?php if ($payout_version == 'v1' && $user_id != 17): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="payout_v1.php">Payout V1</a>
                    </li>
                <?php elseif ($payout_version == 'v2' && $user_id != 17): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="payout_v2.php">Payout V2</a>
                    </li>
                <?php endif; ?>
                
                  <?php if ($bulk_pay== 'Yes'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="bulk_txn.php">Bulk Pay</a>
                    </li>
                <?php elseif ($bulk_pay == 'No'): ?>
                    <!--<li class="nav-item">-->
                    <!--    <a class="nav-link" href="payout_v2.php">Payout V2</a>-->
                    <!--</li>-->
                <?php endif; ?>
                
                 <?php endif; ?>

                 
                 
                   <li class="nav-item"> <a class="nav-link" href="manual_settlement.php">Manual Settlements</a></li>
                <!--<li class="nav-item"> <a class="nav-link" href="pages/ui-features/dropdowns.html">Dropdowns</a></li>              -->
                <!--<li class="nav-item"> <a class="nav-link" href="pages/ui-features/typography.html">Typography</a></li>-->
              </ul>
            </div>
          </li>  
          
            <?php endif; ?>
          
            <li class="nav-item">
            <a class="nav-link" href="settlement_record_payout.php">
              <i class="typcn typcn-time menu-icon"></i>
              <span class="menu-title">Settlement Records</span>
            </a>
          </li>
          
          
            <?php if ($usr_type == 'api'): ?>
                         <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#dsec" aria-expanded="false" aria-controls="ui-basic">
                      <i class="typcn typcn-code menu-icon"></i>
                      <span class="menu-title">Developer Section</span>
                      <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse" id="dsec">
                      <ul class="nav flex-column sub-menu">
                        <!--<li class="nav-item"> <a class="nav-link" href="https://documenter.getpostman.com/view/36968084/2sB3WnvMMi" target="_blank">API Docs</a></li>-->
                        
                        
                        <li class="nav-item"> <a class="nav-link" href="https://ik5n4ooq2z.apidog.io" target="_blank">API Docs</a></li>
                        <li class="nav-item"> <a class="nav-link" href="https://risexpay.in/dashboard/user/payinDoc1.php" target="_blank">PaymentLink API Docs</a></li>
                        <li class="nav-item"> <a class="nav-link" href="https://risexpay.in/dashboard/user/payinDoc2.php" target="_blank">Payment Intent API Docs</a></li>
                        
                         <?php if ($ip_add_required== 'Yes' && $user_id != 17): ?>
                             <li class="nav-item"> <a class="nav-link" href="ip_whitelisting.php">IP whitelist </a></li>  
                        <?php elseif ($bulk_pay == 'No'): ?>
                            <!--<li class="nav-item">-->
                            <!--    <a class="nav-link" href="payout_v2.php">Payout V2</a>-->
                            <!--</li>-->
                        <?php endif; ?>
                
                                   
                        <li class="nav-item"> <a class="nav-link" href="webhhok_url.php">Webhool URL</a></li>
                      </ul>
                    </div>
                  </li> 
              <?php endif; ?>
              
          

          
          
                  
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="typcn typcn-user-add-outline menu-icon"></i>
              <span class="menu-title">User Pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="changepwd.php">Change Credential</a></li>
                <li class="nav-item"> <a class="nav-link" href="myprofile.php"> Profile </a></li>
                <!--<li class="nav-item"> <a class="nav-link" href="lock_screen.php"> Lock Screen </a></li>-->
                <li class="nav-item"> <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                  Logout
                </a></li>
                
              </ul>
            </div>
          </li> 
          

        </ul>
      </nav>
      
      
      
     <!-- Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-black" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to log out?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="logout.php" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </div>
</div>







