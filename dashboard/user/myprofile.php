<?php include 'header.php'; ?>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="card shadow-sm">
      <div class="card-header fw-bold">My Profile</div>
      <div class="card-body">
        <?php
        include('connection.php');
        session_start();
        $user_id = $_SESSION['id'];

        $query = mysqli_query($conn, "
          SELECT 
            newusr.email AS user_email,
            newusr.uname,
            newusr.usr_type,
            newusr.add_date,
            newusr.phone,
            newusr.mid,
            newusr.api_key,
            newusr.payin_status,
            newusr.payout_status,
            newusr.kyc,
            kyc_details.btype,
            kyc_details.bdetails,
            kyc_details.bcategory,
            kyc_details.aadhaar_number,
            kyc_details.email AS kyc_email
          FROM newusr
          LEFT JOIN kyc_details ON newusr.id = kyc_details.usr_id
          WHERE newusr.id = '$user_id'
        ");

        $row = mysqli_fetch_array($query);
        $email = $row['user_email'];
        $usr_type = $row['usr_type'];
        $name = $row['uname'];
        $onboard_date = $row['add_date'];
        $phone = $row['phone'];
        $mid = $row['mid'];
        $api_key = $row['api_key'];
        $payin_status = $row['payin_status'];
        $payout_status = $row['payout_status'];
        $aadhar = $row['aadhaar_number'];
        $kyc_status_val = $row['kyc'];
        $btype = $row['btype'];
        $bdetails = $row['bdetails'];

        // readable KYC status
        if ($kyc_status_val == 0 || $kyc_status_val == 1) {
          $kyc_status = "Pending";
        } elseif ($kyc_status_val == 2) {
          $kyc_status = "Approved";
        } else {
          $kyc_status = "Not Submitted";
        }
        ?>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profile Details</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="kyc-tab" data-bs-toggle="tab" data-bs-target="#kyc" type="button" role="tab">KYC Details</button>
          </li>
        
       <?php if ($usr_type === 'api' && $user_id != 17): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="api-tab" data-bs-toggle="tab" data-bs-target="#api" type="button" role="tab">
                    API Credentials
                </button>
            </li>
        <?php endif; ?>

        
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">Status</button>
          </li>
        </ul>


        <!-- Tab Content -->
        <div class="tab-content" id="profileTabsContent">
          <!-- Profile Details -->
          <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="row mb-3">
              <div class="col-md-4">
                <label>Your Name</label>
               <input type="text" class="form-control" value="<?= $name . ' (' . $usr_type . ')'; ?>" disabled>
              </div>
              <div class="col-md-4">
                <label>Email ID</label>
                <input type="email" class="form-control" value="<?= $email; ?>" disabled>
              </div>
              <div class="col-md-4">
                <label>Phone Number</label>
                <input type="text" class="form-control" value="<?= $phone; ?>" disabled>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <label>Onboard Date & Time</label>
                <input type="text" class="form-control" value="<?= $onboard_date; ?>" disabled>
              </div>
            </div>
          </div>

          <!-- KYC Details -->
          <div class="tab-pane fade" id="kyc" role="tabpanel">
            <div class="row mb-3">
              <div class="col-md-4">
                <label>Aadhaar Number</label>
                <div class="input-group mb-2">
                  <div class="input-group-prepend">
                    <div class="input-group-text" style="background-color: <?= !empty($aadhar) ? 'green' : 'red'; ?>; color: white;">
                      <?= !empty($aadhar) ? '✓' : 'X'; ?>
                    </div>
                  </div>
                  <input type="text" class="form-control" value="<?= !empty($aadhar) ? $aadhar : 'NA'; ?>" disabled>
                </div>
              </div>
              <div class="col-md-4">
                <label>Business Type</label>
                <input type="text" class="form-control" value="<?= $btype ?: 'NA'; ?>" disabled>
              </div>
              <div class="col-md-4">
                <label>Business Details</label>
                <input type="text" class="form-control" value="<?= $bdetails ?: 'NA'; ?>" disabled>
              </div>
            </div>
          </div>

          <!-- API Credentials -->
          <div class="tab-pane fade" id="api" role="tabpanel">
            <div class="row mb-3">
              <div class="col-md-6">
                <label>Merchant ID</label>
                <input type="text" class="form-control text-white bg-success" value="<?php 
                    if ($kyc_status == 'Approved') echo $mid;
                    elseif ($kyc_status == 'Pending') echo 'It\'s Processing';
                    else echo 'Please fill KYC first';
                ?>" disabled>
              </div>
              <div class="col-md-6">
                <label>API Key</label>
                <input type="text" class="form-control text-white bg-success" value="<?php 
                    if ($kyc_status == 'Approved') echo $api_key;
                    elseif ($kyc_status == 'Pending') echo 'It\'s Processing';
                    else echo 'Please fill KYC first';
                ?>" disabled>
              </div>
            </div>
          </div>

          <!-- Status -->
          <div class="tab-pane fade" id="status" role="tabpanel">
            <div class="row mt-3">
              <div class="col-md-3">
                <p>KYC Status: <span class="badge bg-info"><?= $kyc_status; ?></span></p>
                
              </div>
              <div class="col-md-3">
                  <?php if ($usr_type == 'api'): ?>
               <p>Pay-In Status: 
                      <span class="badge <?= $payin_status == 'active' ? 'bg-success' : 'bg-danger'; ?>">
                        <?= ucfirst($payin_status); ?>
                      </span>
                    </p>
              <?php endif; ?>
               
              </div>
              <div class="col-md-3">
                <p>Payout Status:
                  <span class="badge <?= $payout_status == 'active' ? 'bg-success' : 'bg-danger'; ?>">
                    <?= ucfirst($payout_status); ?>
                  </span>
                </p>
              </div>
            </div>
          </div>
        </div>

        <style>
          .nav-tabs .nav-link {
            font-weight: 600;
          }
          .nav-tabs .nav-link.active {
            background-color: #0d6efd;
            color: white;
          }
          .tab-pane {
            padding: 15px 5px;
          }
        </style>
      </div>
    </div>
  </div>

<?php include 'footer.php'; ?>
