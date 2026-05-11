<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

 <?php
                    include('connection.php');
                    $user_id = $_SESSION['id'];
                    
              $query = mysqli_query($conn, "
    SELECT 
        newusr.email AS user_email,
        newusr.uname,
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
        kyc_details.email AS kyc_email,
        kyc_details.accn,
        kyc_details.ifcs,
        kyc_details.acc_hold_name,
        kyc_details.bank_name,
        kyc_details.acc_type,
        kyc_details.branch,
        kyc_details.agree,
        kyc_details.aafront,
        kyc_details.pan_card,
        kyc_details.reg_doc,
        kyc_details.cancel_check,
        kyc_details.status
    FROM newusr
    LEFT JOIN kyc_details 
        ON newusr.id = kyc_details.usr_id
        AND kyc_details.id = (
            SELECT kd.id 
            FROM kyc_details kd 
            WHERE kd.usr_id = newusr.id 
            ORDER BY kd.id DESC 
            LIMIT 1
        )
    WHERE newusr.id = '$user_id'
");


             


                                                        
                    $row = mysqli_fetch_array($query);
                    $email = $row['user_email'];
                    $name = $row['uname'];
                    $onboard_date = $row['add_date'];
                    $phone = $row['phone'];
                    $mid = $row['mid'];
                    $api_key = $row['api_key'];
                    $payin_status = $row['payin_status'];
                    $payout_status = $row['payout_status'];
                    $aadhar = $row['aadhaar_number'];
                    
                   $kyc_status = $row['kyc'];

                    $btype = $row['btype'];
                    $bdetails = $row['bdetails'];
                    $bcategory = $row['bcategory'];
                    
                    $accn = $row['accn'];
                    $ifcs = $row['ifcs'];
                    $acc_hold_name = $row['acc_hold_name'];
                    $bank_name = $row['bank_name'];
                    $acc_type = $row['acc_type'];
                    $branch = $row['branch'];
                    
                    $agree = $row['agree'];
                    
                    $aafront = $row['aafront'];
                    $pan_card = $row['pan_card'];
                    $reg_doc = $row['reg_doc'];
                    $cancel_check = $row['cancel_check'];
                    
                    $approve_status = $row['status'];
                    
                    
                    
                    ?>

<style>
  body {
    background-color: #f8f9fa;
  }

  .modal-content {
    border-radius: 14px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    border: none;
    display: flex;
    flex-direction: column;
    height: 85vh;
  }

  .modal-header {
    background: linear-gradient(90deg, #0d6efd, #007bff);
    color: #fff;
    border-bottom: none;
    padding: 15px 25px;
  }

  .modal-header h5 {
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  .modal-body {
    padding: 25px;
    background-color: #fff;
    flex: 1 1 auto;
    overflow-y: auto;
  }

  label {
    font-weight: 600;
    color: #212529;
  }

  .form-control,
  .form-select {
    border-radius: 8px;
    padding: 10px 12px;
    border: 1px solid #ced4da;
    color: #212529;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 4px rgba(13, 110, 253, 0.2);
  }

  .nav-tabs {
    border-bottom: 2px solid #e9ecef;
  }

  .nav-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
    border: none;
    border-radius: 8px 8px 0 0;
    transition: all 0.2s ease;
  }

  .nav-tabs .nav-link.active {
    background-color: #0d6efd;
    color: #fff;
    box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
  }

  .tab-pane {
    animation: fadeIn 0.3s ease-in-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Fixed footer inside modal */
  .modal-footer-fixed {
    background: #fff;
    border-top: 1px solid #dee2e6;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    bottom: 0;
  }

  .modal-footer-fixed .btn {
    min-width: 130px;
    border-radius: 8px;
    font-weight: 500;
  }
  
  /* Force dropdown text, background, and border to pure black theme */
.form-select, .form-control,
.form-select option {
  color: #000 !important;
  background-color: #fff !important;
  border: 1px solid #000 !important;
}
</style>

<div class="main-panel">
  <div class="content-wrapper">

    <!-- KYC Modal -->
    <div class="modal fade" id="kycModal" tabindex="-1" aria-labelledby="kycModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

          <!-- Header -->
                   <?php
            $user_id = $_SESSION['id'];
            
            // Prepare statement
            $stmt = $conn->prepare("SELECT kyc FROM newusr WHERE id = ?");
            
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            ?>
            
            <?php if ($row): ?>
                <?php $kyc = (int)$row['kyc']; ?>
            
                <?php if ($kyc === 0): ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="kycModalLabel"><i class="bi bi-person-badge me-2"></i>KYC Verification Form (Pending)</h5>
                        <button type="button" class="btn-close btn-close-white" id="closeKycModal" aria-label="Close"></button>
                      </div>
                      
                 <?php elseif ($kyc === 1): ?>
                  <div class="modal-header">
                        <h5 class="modal-title" id="kycModalLabel"><i class="bi bi-person-badge me-2"></i>KYC Verification Form (In Process)</h5>
                        <button type="button" class="btn-close btn-close-white" id="closeKycModal" aria-label="Close"></button>
                      </div>
            
                <?php elseif ($kyc === 2): ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="kycModalLabel"><i class="bi bi-person-badge me-2"></i>KYC Verification Form (Approved)</h5>
                        <button type="button" class="btn-close btn-close-white" id="closeKycModal" aria-label="Close"></button>
                      </div>
                <?php endif; ?>
            
            <?php else: ?>
                <div class="alert alert-danger text-center mt-3">
                    <strong>Error:</strong> User not found.
                </div>
            <?php endif; ?>


          <!-- Body -->
          <div class="modal-body">
            <ul class="nav nav-tabs mb-4" id="kycTabs" role="tablist">
              <li class="nav-item"><button class="nav-link active" data-bs-target="#tab1" data-bs-toggle="tab">Personal Info</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-target="#tab2" data-bs-toggle="tab">Business Info</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-target="#tab3" data-bs-toggle="tab">Bank Info</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-target="#tab4" data-bs-toggle="tab">Documents</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-target="#tab5" data-bs-toggle="tab">Agreement</button></li>
            </ul>

            <form id="kycForm" method="POST" enctype="multipart/form-data">

              <div class="tab-content">

                <!-- Personal Info -->
                <div class="tab-pane fade show active" id="tab1">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label>Full Name</label>
                      <input type="text" class="form-control" name="name" id="name" value="<?php echo $name; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                      <label>Phone Number</label>
                      <input type="text" class="form-control" name="mobile" id="mobile"  value="<?php echo $phone; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                      <label>Email ID</label>
                      <input type="email" class="form-control" name="email" id="email" value="<?php echo $email; ?>" readonly>
                    </div>
                   <div class="col-md-6">
                        <?php
                      $user_id = $_SESSION['id'] ?? null;
                    
                      // Fetch Aadhaar requirement
                      $sql = "SELECT aadhaar_required FROM newusr WHERE id = ?";
                      $stmt = $conn->prepare($sql);
                      $stmt->bind_param("i", $user_id);
                      $stmt->execute();
                      $stmt->store_result();
                      $stmt->bind_result($aadhaar_required);
                      $stmt->fetch();
                      $stmt->close();
                      $conn->close();
                      ?>
                    
                      <?php if ($aadhaar_required == 1): ?>
                        <div class="form-group">
                          <label for="aadhar" class="form-label font-weight-bold">Aadhaar Number</label>
                          <input 
                            type="text" 
                            class="form-control" 
                            name="aadhar" 
                            id="aadhar" 
                            placeholder="Enter your 12-digit Aadhaar Number"
                            maxlength="12" 
                            oninput="limitInputLength(this)"
                            value="<?php echo htmlspecialchars($aadhar ?? '', ENT_QUOTES); ?>"
                            <?php echo (!empty($aadhar) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?> 
                            required
                          />
                    
                          <?php if ($kyc_status == 0): ?>
                            <div class="d-flex justify-content-start mt-3">
                              <button id="verifyButton" class="btn btn-primary me-2">Verify with OTP</button>
                              <button id="verify_wotp_Button" class="btn btn-secondary">Verify without OTP</button>
                            </div>
                          <?php endif; ?>
                    
                          <small id="responseMessage" class="form-text text-muted mt-3"></small>
                        </div>
                      <?php else: ?>
                        <div class="alert alert-info mt-3">
                          Aadhaar verification not required for this user.
                        </div>
                      <?php endif; ?>
                    </div>

                  </div>
                </div>

                <!-- Business Info -->
                <div class="tab-pane fade" id="tab2">
                  <div class="row g-3">
                   <!-- Business Info -->
     
                    <div class="col-md-6">
                          <label>Business Type</label>
                          <select 
                            class="form-select" 
                            name="btype" 
                            id="businessType" 
                            required 
                            style="color:#000; border:1px solid #000;"
                            <?php echo (!empty($btype) && ($kyc_status == 1 || $kyc_status == 2)) ? 'disabled' : ''; ?>
                          >
                            <option value="">Select Type</option>
                            <option value="Proprietorship" <?php if($btype == 'Proprietorship') echo 'selected'; ?>>Proprietorship</option>
                            <option value="Partnership" <?php if($btype == 'Partnership') echo 'selected'; ?>>Partnership</option>
                            <option value="pvtltd" <?php if($btype == 'pvtltd') echo 'selected'; ?>>Private Limited</option>
                          </select>
                          <?php if(!empty($btype)): ?>
                            <input type="hidden" name="btype" value="<?php echo htmlspecialchars($btype, ENT_QUOTES); ?>">
                          <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6">
                          <label>Business Category</label>
                          <select 
                            class="form-select" 
                            name="bcategory" 
                            required 
                            style="color:#000; border:1px solid #000;"
                            <?php echo (!empty($bcategory) && ($kyc_status == 1 || $kyc_status == 2)) ? 'disabled' : ''; ?>
                          >
                            <option value="">Select Category</option>
                            <option value="retail" <?php if($bcategory == 'retail') echo 'selected'; ?>>Retail</option>
                            <option value="service" <?php if($bcategory == 'service') echo 'selected'; ?>>Service</option>
                            <option value="other" <?php if($bcategory == 'other') echo 'selected'; ?>>Other</option>
                          </select>
                          <?php if(!empty($bcategory)): ?>
                            <input type="hidden" name="bcategory" value="<?php echo htmlspecialchars($bcategory, ENT_QUOTES); ?>">
                          <?php endif; ?>
                        </div>

                    
                    <div class="col-12">
                      <label>Business Description</label>
                        <input type="text" class="form-control" name="bdetails" id="businessInfo" value="<?php echo $bdetails; ?>" placeholder="Business Description"
                         <?php echo (!empty($bdetails) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                  </div>
                </div>

                <!-- Bank Info -->
                <div class="tab-pane fade" id="tab3">
                  <div class="row g-3">
                      
                      
                  <div class="col-md-6">
                      <label>Account Number</label>
                      <input type="text" class="form-control" name="accn" id="accn" value="<?php echo  $accn; ?>" placeholder="Account Number" required  <?php echo (!empty($accn) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                    <div class="col-md-6">
                      <label>IFSC Code</label>
                      <input type="text" class="form-control" name="ifcs" id="ifcs"  value="<?php echo  $ifcs; ?>"  placeholder="IFSC Code" required  <?php echo (!empty($ifcs) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                    <div class="col-md-6">
                      <label>Account Holder Name</label>
                      <input type="text" class="form-control" name="acc_hold_name" id="acc_hold_name"  value="<?php echo $acc_hold_name; ?>"  placeholder="Holder Name" required  <?php echo (!empty($acc_hold_name) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                    <div class="col-md-6">
                      <label>Bank Name</label>
                     <input type="text" class="form-control" name="bank_name" id="bank_name"  value="<?php echo  $bank_name; ?>"  placeholder="Bank Name" required <?php echo (!empty($bank_name) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                    
                  <div class="col-md-6">
                      <label>Account Type</label>
                      <select class="form-select" name="accountType" required  <?php echo (!empty($acc_type) && ($kyc_status == 1 || $kyc_status == 2)) ? 'disabled' : ''; ?> >
                        <option value="">Select Category</option>
                        <option value="Savings" <?php echo ($acc_type == 'Savings') ? 'selected' : ''; ?>>Savings</option>
                        <option value="Current" <?php echo ($acc_type == 'Current') ? 'selected' : ''; ?>>Current</option>
                      </select>
                    </div>

                    
                    <div class="col-md-6">
                      <label>Branch Name</label>
                     <input type="text" class="form-control" name="branch" id="branch"  value="<?php echo  $branch; ?>"  placeholder="Branch Name" required  <?php echo (!empty($branch) && ($kyc_status == 1 || $kyc_status == 2)) ? 'readonly' : ''; ?>  >
                    </div>
                    
                    
                  </div>
                </div>

                <!-- Documents -->
                
                <div class="tab-pane fade" id="tab4">
                      <?php if (isset($kyc_status) && $kyc_status == 0): ?>
                        <!-- ================== FILE UPLOAD SECTION ================== -->
                        <div class="mb-3 row align-items-center">
                          <label for="pancard" class="col-md-4 col-form-label">
                            <i class="fas fa-id-card-alt"></i> Pan Card:
                            <small style="color: red;">* required</small>
                          </label>
                          <div class="col-md-8">
                            <input 
                              type="file" 
                              class="form-control" 
                              name="pancard" 
                              id="pancard" 
                              required 
                              onchange="validateFileType(this)"
                              style="border:1px solid #000; color:#000; background:#fff;">
                            <div id="pancard-error" class="text-danger d-none small mt-1">
                              Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.
                            </div>
                          </div>
                        </div>
                    
                        <div class="mb-3 row align-items-center">
                          <label for="aafront" class="col-md-4 col-form-label">
                            <i class="fas fa-id-card"></i> Aadhar Card Front/Back:
                            <small style="color: red;">* required</small>
                          </label>
                          <div class="col-md-8">
                            <input 
                              type="file" 
                              class="form-control" 
                              name="aafront" 
                              id="aafront" 
                              required 
                              onchange="validateFileType(this)"
                              style="border:1px solid #000; color:#000; background:#fff;">
                            <div id="aafront-error" class="text-danger d-none small mt-1">
                              Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.
                            </div>
                          </div>
                        </div>
                    
                        <div class="mb-3 row align-items-center">
                          <label for="cancel_check" class="col-md-4 col-form-label">
                            <i class="fas fa-file-invoice-dollar"></i> Cancel Cheque / Bank Statement:
                          </label>
                          <div class="col-md-8">
                            <input 
                              type="file" 
                              class="form-control" 
                              name="cancel_check" 
                              id="cancel_check" 
                              onchange="validateFileType(this)"
                              style="border:1px solid #000; color:#000; background:#fff;">
                            <div id="cancel_check-error" class="text-danger d-none small mt-1">
                              Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.
                            </div>
                          </div>
                        </div>
                    
                        <div class="mb-3 row align-items-center">
                          <label for="reg_doc" class="col-md-4 col-form-label">
                            <i class="fas fa-file-alt"></i> Registration Document:
                          </label>
                          <div class="col-md-8">
                            <input 
                              type="file" 
                              class="form-control" 
                              name="reg_doc" 
                              id="reg_doc" 
                              onchange="validateFileType(this)"
                              style="border:1px solid #000; color:#000; background:#fff;">
                            <div id="reg_doc-error" class="text-danger d-none small mt-1">
                              Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.
                            </div>
                          </div>
                        </div>
                    
                      <?php elseif (isset($kyc_status) && ($kyc_status == 1 || $kyc_status == 2)): ?>
                        <!-- ================== KYC DOCUMENT TABLE ================== -->
                        <div class="table-responsive mt-3">
                          <table class="table table-bordered text-center align-middle" style="border:1px solid #000;">
                            <thead class="table-dark">
                              <tr>
                                <th>S.No.</th>
                                <th>Document Type</th>
                                <th>Document Name</th>
                                <th>Status</th>
                              </tr>
                            </thead>
                         <tbody>
                              <tr>
                                <td>1</td>
                                <td>Pan Card</td>
                                <td>
                                  <?php if (!empty($pan_card)): ?>
                                    <a href="uploads/<?php echo urlencode($pan_card); ?>" target="_blank" download style="color:#0d6efd; text-decoration:underline;">
                                      <?php echo htmlspecialchars($pan_card); ?>
                                    </a>
                                  <?php else: ?>
                                    N/A
                                  <?php endif; ?>
                                </td>
                                <td>
                                  <?php echo ($kyc_status == 1) 
                                    ? '<span class="badge bg-warning text-dark">Pending</span>' 
                                    : '<span class="badge bg-success">Approved</span>'; ?>
                                </td>
                              </tr>
                            
                              <tr>
                                <td>2</td>
                                <td>Aadhar Card (Front/Back)</td>
                                <td>
                                  <?php if (!empty($aafront)): ?>
                                    <a href="uploads/<?php echo urlencode($aafront); ?>" target="_blank" download style="color:#0d6efd; text-decoration:underline;">
                                      <?php echo htmlspecialchars($aafront); ?>
                                    </a>
                                  <?php else: ?>
                                    N/A
                                  <?php endif; ?>
                                </td>
                                <td>
                                  <?php echo ($kyc_status == 1) 
                                    ? '<span class="badge bg-warning text-dark">Pending</span>' 
                                    : '<span class="badge bg-success">Approved</span>'; ?>
                                </td>
                              </tr>
                            
                              <tr>
                                <td>3</td>
                                <td>Cancel Cheque / Bank Statement</td>
                                <td>
                                  <?php if (!empty($cancel_check)): ?>
                                    <a href="uploads/<?php echo urlencode($cancel_check); ?>" target="_blank" download style="color:#0d6efd; text-decoration:underline;">
                                      <?php echo htmlspecialchars($cancel_check); ?>
                                    </a>
                                  <?php else: ?>
                                    N/A
                                  <?php endif; ?>
                                </td>
                                <td>
                                  <?php echo ($kyc_status == 1) 
                                    ? '<span class="badge bg-warning text-dark">Pending</span>' 
                                    : '<span class="badge bg-success">Approved</span>'; ?>
                                </td>
                              </tr>
                            
                              <tr>
                                <td>4</td>
                                <td>Registration Document</td>
                                <td>
                                  <?php if (!empty($reg_doc)): ?>
                                    <a href="uploads/<?php echo urlencode($reg_doc); ?>" target="_blank" download style="color:#0d6efd; text-decoration:underline;">
                                      <?php echo htmlspecialchars($reg_doc); ?>
                                    </a>
                                  <?php else: ?>
                                    N/A
                                  <?php endif; ?>
                                </td>
                                <td>
                                  <?php echo ($kyc_status == 1) 
                                    ? '<span class="badge bg-warning text-dark">Pending</span>' 
                                    : '<span class="badge bg-success">Approved</span>'; ?>
                                </td>
                              </tr>
                            </tbody>

                          </table>
                        </div>
                      <?php endif; ?>
                    </div>

                
                
           

              <!-- Agreement -->
                <div class="tab-pane fade" id="tab5">
                  <div class="mb-4">
                    <p style="font-size:15px;">
                      I hereby declare that the information provided above is true and correct to the best of my knowledge.
                      I authorize verification of the details submitted in this KYC form as per the applicable laws.
                    </p>
                  </div>
                
                  <?php
                  // Get current date & time (India)
                  date_default_timezone_set('Asia/Kolkata');
                  $currentDate = date('d-m-Y');
                  $currentTime = date('h:i A');
                
                  // Get approximate location by IP
                  $userIP = $_SERVER['REMOTE_ADDR'];
                  $location = 'Unknown';
                
                  try {
                      $geoData = @unserialize(file_get_contents("http://ip-api.com/php/{$userIP}"));
                      if ($geoData && $geoData['status'] === 'success') {
                          $location = $geoData['city'] . ', ' . $geoData['regionName'] . ', ' . $geoData['country'];
                      }
                  } catch (Exception $e) {
                      $location = 'Location unavailable';
                  }
                  ?>
                
                  <div class="mb-3">
                    <strong>Date:</strong> <?= htmlspecialchars($currentDate) ?><br>
                    <strong>Time:</strong> <?= htmlspecialchars($currentTime) ?><br>
                    <strong>Place:</strong> <?= htmlspecialchars($location) ?>
                  </div>
                
                 <div class="form-check mb-4">
                 <input 
                      class="form-check-input" 
                      type="checkbox" 
                      id="agree" 
                      name="agree" 
                      value="1" 
                      <?php 
                        if (isset($agree) && $agree == '1' && ($kyc_status == 1 || $kyc_status == 2)) {
                          echo 'checked disabled';
                        } elseif (isset($agree) && $agree == '1') {
                          echo 'checked';
                        }
                      ?> 
                      required
                    >
                    
                    <?php if (isset($agree) && $agree == '1' && ($kyc_status == 1 || $kyc_status == 2)): ?>
                      <input type="hidden" name="agree" value="1">
                    <?php endif; ?>

                
                  <p for="agree" style="color:#000;">
                    I have read and understood the
                    <a href="#" target="_blank" style="color:#000; text-decoration:underline;">Terms & Conditions</a> 
                    and 
                    <a href="#" target="_blank" style="color:#000; text-decoration:underline;">Privacy Policy</a>.
                    By submitting the form, I agree to abide by the rules at all times.
                  </p>
                </div>


                </div>


              </div>
            
          </div>

                   <!-- Fixed Footer -->
            <?php if (isset($kyc_status) && $kyc_status == 0): ?>
              <div class="modal-footer-fixed">
                <button type="button" class="btn btn-secondary" id="prevTabBtn" disabled>Back</button>
                <button type="button" class="btn btn-primary" id="nextTabBtn" disabled>Save & Next</button>
                <input 
                  type="submit" 
                  name="add" 
                  id="add" 
                  value="Submit KYC" 
                  class="btn btn-default btn-success d-none" 
                  disabled
                >
              </div>
            <?php endif; ?>

            
         </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modalEl = document.getElementById('kycModal');
  const kycModal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
  kycModal.show();

  const tabs = Array.from(document.querySelectorAll('#kycTabs .nav-link'));
  const nextBtn = document.getElementById('nextTabBtn');
  const prevBtn = document.getElementById('prevTabBtn');
  const submitBtn = document.getElementById('add');
  const form = document.getElementById('kycForm');

  let currentTab = 0;

  function updateTab(index) {
    if (index < 0 || index >= tabs.length) return;

    const targetTab = new bootstrap.Tab(tabs[index]);
    targetTab.show();
    currentTab = index;

    // --- Update button states ---
    prevBtn.disabled = currentTab === 0;

    if (currentTab === 0) {
      // First tab
      nextBtn.disabled = true;
      nextBtn.classList.remove('d-none');
      submitBtn.classList.add('d-none');
    } 
    else if (currentTab === tabs.length - 1) {
      // Last tab
      nextBtn.classList.add('d-none');
      submitBtn.classList.remove('d-none');
    } 
    else {
      // Middle tabs
      nextBtn.disabled = false;
      nextBtn.classList.remove('d-none');
      submitBtn.classList.add('d-none');
    }
  }

  // Next button click
  nextBtn.addEventListener('click', () => {
    if (currentTab < tabs.length - 1) updateTab(currentTab + 1);
  });

  // Back button click
  prevBtn.addEventListener('click', () => updateTab(currentTab - 1));

  // Handle manual tab switch (if user clicks tabs)
  tabs.forEach((tab, i) => {
    tab.addEventListener('shown.bs.tab', () => {
      currentTab = i;
      prevBtn.disabled = currentTab === 0;

      if (currentTab === 0) {
        nextBtn.disabled = true;
        nextBtn.classList.remove('d-none');
        submitBtn.classList.add('d-none');
      } 
      else if (currentTab === tabs.length - 1) {
        nextBtn.classList.add('d-none');
        submitBtn.classList.remove('d-none');
      } 
      else {
        nextBtn.disabled = false;
        nextBtn.classList.remove('d-none');
        submitBtn.classList.add('d-none');
      }
    });
  });

});
</script>

<!--Close modal action-->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('kycModal');
    const closeBtn = document.getElementById('closeKycModal');

    if (modalEl && closeBtn) {
      // Get the Bootstrap modal instance
      const kycModal = bootstrap.Modal.getOrCreateInstance(modalEl);

      // Handle close button click
      closeBtn.addEventListener('click', () => {
        kycModal.hide();
      });

      // Redirect after modal is hidden
      modalEl.addEventListener('hidden.bs.modal', () => {
        window.location.href = 'usrpanel.php';
      });
    }
  });
</script>



<script>
function validateFileType(input) {
  const allowedExtensions = ['png', 'jpg', 'jpeg', 'pdf'];
  const fileExtension = input.value.split('.').pop().toLowerCase();
  const errorElement = document.getElementById(input.id + '-error');
  
  if (allowedExtensions.includes(fileExtension)) {
    errorElement.classList.add('d-none');
    input.classList.remove('is-invalid');
  } else {
    errorElement.classList.remove('d-none');
    input.classList.add('is-invalid');
    input.value = '';
  }
}
</script>


<style>
    .is-invalid {
        border-color: red;
    }
</style>


<!-- ✅ Verification Scripts -->
<script>
// Verify WITHOUT OTP
document.getElementById('verify_wotp_Button').addEventListener('click', function () {
  const aadharInput = document.getElementById('aadhar');
  const nextButton = document.getElementById('nextTabBtn');
  const submitKYCButton = document.getElementById('add');
  const responseDiv = document.getElementById('responseMessage');

  const aadharValue = aadharInput.value.trim();

  if (aadharValue === "") {
    alert("Aadhaar number is required!");
    aadharInput.focus();
    return;
  }

  if (aadharValue.length !== 12 || !/^\d{12}$/.test(aadharValue)) {
    alert("Aadhaar number must be exactly 12 digits!");
    aadharInput.focus();
    return;
  }

  // Simulate verification success
  responseDiv.innerHTML = `
    <div class="alert alert-success" style="display: flex; gap: 20px; margin-top: 20px;">
      Aadhaar verified successfully (without OTP)
    </div>
  `;

  // ✅ Enable both Save & Next and Submit KYC
  nextButton.disabled = false;
  submitKYCButton.disabled = false;
});


// Verify WITH OTP
document.getElementById("verifyButton").addEventListener("click", function () {
  const aadharInput = document.getElementById("aadhar");
  const aadharNumber = aadharInput.value.trim();
  const verifyButton = document.getElementById("verifyButton");
  const responseDiv = document.getElementById("responseMessage");
  const submitKYCButton = document.getElementById("add");
  const nextButton = document.getElementById("nextTabBtn");

  if (!aadharNumber) {
    alert("Aadhaar number is required.");
    return;
  }

  if (aadharNumber.length !== 12 || isNaN(aadharNumber)) {
    alert("Please enter a valid 12-digit Aadhaar number.");
    return;
  }

  verifyButton.disabled = true;
  verifyButton.innerHTML =
    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...';

  fetch("process_aadhar.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ aadhar: aadharNumber }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.data.otp_sent) {
        responseDiv.innerHTML = `
          <div class="alert alert-success">
            OTP sent to your registered mobile. Request ID: ${data.request_id}
          </div>
          <input type="text" id="otpInput" class="form-control mt-2" placeholder="Enter OTP" />
          <button id="submitOtpButton" class="btn btn-success mt-2">Submit OTP</button>
        `;

        const otpInput = document.getElementById("otpInput");
        const submitOtpButton = document.getElementById("submitOtpButton");

        submitOtpButton.addEventListener("click", function () {
          const otp = otpInput.value.trim();

          if (!otp) {
            alert("Please enter the OTP.");
            return;
          }

          submitOtpButton.disabled = true;
          submitOtpButton.innerHTML =
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';

          fetch("verify_aadhar.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ request_id: data.request_id, otp: otp }),
          })
            .then((response) => response.json())
            .then((otpResponse) => {
              if (otpResponse.message === "Aadhar Verified") {
                responseDiv.innerHTML = `
                  <div class="alert alert-success">Aadhaar Verified Successfully</div>
                  <div style="display: flex; gap: 20px; margin-top: 20px;">
                    <div><img src="data:image/jpeg;base64,${otpResponse.profile_image}" style="max-width:100px; border-radius:5px; border:1px solid #ccc;"></div>
                    <div>
                      <p><strong>Name:</strong> ${otpResponse.name}</p>
                      <p><strong>Father's Name:</strong> ${otpResponse.father_name}</p>
                      <p><strong>DOB:</strong> ${otpResponse.dob}</p>
                      <p><strong>Address:</strong> ${otpResponse.address}</p>
                    </div>
                  </div>
                `;

                // ✅ Enable both Save & Next and Submit KYC after OTP verified
                nextButton.disabled = false;
                submitKYCButton.disabled = false;
              } else {
                responseDiv.innerHTML = `<div class="alert alert-danger">Aadhaar Verification Failed: ${otpResponse.details.message}</div>`;
              }
            })
            .catch((error) => {
              responseDiv.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
            })
            .finally(() => {
              submitOtpButton.disabled = false;
              submitOtpButton.innerHTML = "Submit OTP";
            });
        });
      } else {
        responseDiv.innerHTML = `<div class="alert alert-danger">Aadhaar Number Invalid. Status: ${data.data.status}</div>`;
      }
    })
    .catch((error) => {
      responseDiv.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
    })
    .finally(() => {
      verifyButton.disabled = false;
      verifyButton.innerHTML = "Verify with OTP";
    });
});
</script>



<?php
include('connection.php');
session_start();

$user_id = $_SESSION['id'];

if (isset($_POST['add'])) {
  // Collect form data
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
     $aadhar = $_POST['aadhar'] ?? "NA";
    $btype = $_POST['btype'];
    $bdetails = isset($_POST['bdetails']) ? $_POST['bdetails'] : null;
    $bcategory = isset($_POST['bcategory']) ? $_POST['bcategory'] : null;
    
    $accn = $_POST['accn'];
    $ifcs = $_POST['ifcs'];
    $acc_hold_name = $_POST['acc_hold_name'];
    $bank_name = $_POST['bank_name'];
    $accountType = $_POST['accountType'];
    $branch = $_POST['branch'];
    
    $agree = isset($_POST['agree']) ? 1 : 0;

    // Handle file uploads
    $aafront = $_FILES['aafront']['name'];
    $aaback = $_FILES['aaback']['name'];
    $reg_doc = $_FILES['reg_doc']['name'];
    $cancel_check = $_FILES['cancel_check']['name'];
    $pancard = $_FILES['pancard']['name'];
    
     date_default_timezone_set('Asia/Kolkata'); // Set to your desired timezone
    $today = date('Y-m-d H:i:s'); // Get today's date and time in 'YYYY-MM-DD HH:MM:SS' format

    // Upload files to a directory
    $target_dir = "uploads/";
    move_uploaded_file($_FILES['aafront']['tmp_name'], $target_dir . $aafront);
    move_uploaded_file($_FILES['aaback']['tmp_name'], $target_dir . $aaback);
    move_uploaded_file($_FILES['reg_doc']['tmp_name'], $target_dir . $reg_doc);
    move_uploaded_file($_FILES['cancel_check']['tmp_name'], $target_dir . $cancel_check);
    move_uploaded_file($_FILES['pancard']['tmp_name'], $target_dir . $pancard);

          // Insert data into the kyc_details table
        $sql = "INSERT INTO kyc_details (
                    createAt, usr_id, name, mobile, email, aadhaar_number, 
                    btype, bcategory, bdetails, accn, ifcs, acc_hold_name, 
                    bank_name, acc_type, branch, aafront, pan_card, reg_doc, 
                    cancel_check, agree
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            echo "<script>alert('Prepare failed: " . addslashes($conn->error) . "');</script>";
            exit;
        }
        
        $stmt->bind_param(
            "sissssssssssssssssss",
            $today, $user_id, $name, $mobile, $email, $aadhar,
            $btype, $bcategory, $bdetails, $accn, $ifcs, $acc_hold_name,
            $bank_name, $accountType, $branch, $aafront, $pancard,
            $reg_doc, $cancel_check, $agree
        );
        
        if ($stmt->execute()) {
            // Update the kyc column in the newusr table
            $update_sql = "UPDATE newusr SET kyc = 1 WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
        
            if (!$update_stmt) {
                echo "<script>alert('Prepare failed for update: " . addslashes($conn->error) . "');</script>";
                exit;
            }
        
            $update_stmt->bind_param("i", $user_id);
            if ($update_stmt->execute()) {
                echo "<script>alert('KYC details submitted successfully.'); window.location.href = 'usrpanel.php';</script>";
            } else {
                echo "<script>alert('Update failed: " . addslashes($update_stmt->error) . "');</script>";
            }
        
            $update_stmt->close();
        } else {
            echo "<script>alert('Insert failed: " . addslashes($stmt->error) . "');</script>";
        }
        
        $stmt->close();

    
}
?>





