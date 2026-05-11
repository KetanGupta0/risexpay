<?php
session_start();
include('connection.php');

// Check if the user is logged in
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    // Redirect to index.php
    header("Location: index.php");
    exit;
}

$name = $_SESSION['uname'];
$user_id = $_SESSION['id'];

// Fetch the KYC value from the database
$sql = "SELECT kyc,aadhaar_required FROM newusr WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($kyc,$aadhaar_required);
$stmt->fetch();
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>KYC PAGE</title>
</head>
<body>
    
    <?php
include('connection.php');
session_start();

$user_id = $_SESSION['id'];

// Fetch the KYC value from the database
$sql = "SELECT status FROM kyc_details WHERE usr_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($status);
$stmt->fetch();
$stmt->close();
?>

 <?php if ($status == 'Pending'): ?>
 
   <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f9;
        }

        .container {
            text-align: center;
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            font-size: 24px;
            color: #333333;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            color: #555555;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            text-decoration: none;
            color: #ffffff;
            background-color: #dc3545;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #c82333;
        }
    </style>
    
    
    <div class="container">
        <h1>Hello, <?php echo $name; ?></h1>
        <p>Your KYC is in processing by our admin. Please wait a while and login after some time.</p>
        <a href="logout.php" class="btn">Logout</a>
    </div>
    
<?php endif; ?>



 <?php if ($status == 'Reject' || $kyc == 0): ?>
    
    <div class="container-fluid">
        
        <?php if ($status == 'Reject'): ?>
     <p>Opps! Your KYC is Rejected. Please again submit the below form.</p>
    <?php endif; ?>

       
 <style>
    /* Fullscreen Background */
    body {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      color: #333;
      font-family: 'Arial', sans-serif;
    }

    .container-fluid {
      max-width: 50%;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    h1 {
      text-align: center;
      margin: 20px 0;
      font-weight: bold;
    }

    /* Navigation Menu */
    .nav-menu {
      background-color: #f8f9fa;
      padding: 1.5rem;
      height: 100%;
    }

    .nav-menu a {
      display: block;
      padding: 15px;
      margin-bottom: 10px;
      text-decoration: none;
      color: #333;
      border-radius: 6px;
      font-weight: bold;
      text-align: left;
      transition: all 0.3s ease;
    }

    .nav-menu a.active,
    .nav-menu a:hover {
      background-color: #007bff;
      color: #fff;
      box-shadow: 0px 4px 10px rgba(0, 123, 255, 0.5);
    }

    /* Form Section */
    .content-section {
      display: none;
      padding: 2rem;
    }

    .content-section.active {
      display: block;
    }

    .form-group label {
      font-weight: bold;
    }

    .btn-group {
      margin-top: 20px;
      text-align: center;
    }

    .btn {
      font-size: 1rem;
      padding: 10px 20px;
    }

    /* Full Height */
    .row {
      height: 100%;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .nav-menu {
        text-align: center;
        height: auto;
      }

      .nav-menu a {
        display: inline-block;
        width: 45%;
        margin: 5px 2.5%;
      }
      .container-fluid {
      max-width: 100%;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }
    }
  </style>
  
         <!--<div class="container-fluid my-2">-->
             <div style="display: flex; align-items: center;margin-bottm:0" class="mt-0">
                <!-- Image -->
                <img src="https://rockypayz.shop/logo.png" alt="Logo" height="40px">
                
                <!-- Text -->
                <h1>Complete Your KYC</h1>
            </div>

            <form id="kycForm" method="POST" enctype="multipart/form-data" action="">

  <div class="row">
    <!-- Left Navigation -->
    <div class="col-12 col-md-3 nav-menu">
      <a href="#basicDetails" class="active" onclick="showSection('basicDetails')"><i class="fas fa-user"></i> Basic Details</a>
      <a href="#businessDetails" onclick="showSection('businessDetails')"><i class="fas fa-building"></i> Business Details</a>
      <a href="#bankDetails" onclick="showSection('bankDetails')"><i class="fas fa-university"></i> Bank Details</a>
      <a href="#documentUpload" onclick="showSection('documentUpload')"><i class="fas fa-file-upload"></i> Documents</a>
      <a href="#agreement" onclick="showSection('agreement')"><i class="fas fa-check-circle"></i> Agreement</a>
    </div>

    <!-- Right Content -->
    <div class="col-12 col-md-9">
      <!-- Basic Details -->
      <div id="basicDetails" class="content-section active">
        <h5><i class="fas fa-user"></i> Basic Details</h5>
        <div class="form-row">
          <div class="col mb-3">
            <label for="name">Name</label>
            <input type="text" class="form-control" name="name" id="name" value="<?php echo $_SESSION['uname']; ?>" readonly>
          </div>
          <div class="col mb-3">
            <label for="mobile">Phone</label>
            <input type="text" class="form-control" name="mobile" id="mobile" value="<?php echo $_SESSION['phone']; ?>" readonly>
          </div>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" class="form-control" name="email" id="email" value="<?php echo $_SESSION['email']; ?>" readonly>
        </div>
        
                  <?php
            if ($aadhaar_required == 1) {
                // If Aadhaar is required, show the Aadhaar number input field and verification button
                ?>
               <div class="form-group">
    <label for="aadhar" class="form-label font-weight-bold">Aadhaar Number</label>
    <input 
        type="number" 
        class="form-control" 
        name="aadhar" 
        id="aadhar" 
        placeholder="Enter your 12-digit Aadhaar Number" 
        maxlength="12" 
        oninput="limitInputLength(this)" 
        required 
    />
    <div class="d-flex justify-content-start mt-3">
        <button id="verifyButton" class="btn btn-primary mr-2">Verify with OTP</button>
        <button id="verify_wotp_Button" class="btn btn-secondary">Verify without OTP</button>
    </div>
    <small id="responseMessage" class="form-text text-muted mt-3"></small>
</div>

            
                <div class="modal-footer">
                    <small style="color: red;">Note: To enable Button you have to verify your Aadhaar first. Do not refresh the page.</small><br>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                    <button type="button" class="btn btn-primary" id="next_button" onclick="validateAndNext('basicDetails', 'businessDetails')" disabled>Next</button>
                </div>
                </div>
                
                
                <?php
            } else {
                // If Aadhaar is not required, show the modal footer only
                ?>
                <div class="modal-footer">
                    <!--<small style="color: red;">Note: To enable Button you have to verify your Aadhaar first. Do not refresh the page.</small><br>-->
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                    <button type="button" class="btn btn-primary" id="next_button" onclick="validateAndNext('basicDetails', 'businessDetails')">Next</button>
                </div>
                </div>
                <?php
            }
            ?>

      <!-- Business Details -->
      <div id="businessDetails" class="content-section">
        <h5><i class="fas fa-building"></i> Business Details</h5>
        <div class="form-group">
          <label for="businessType">Business Type</label>
          <select class="form-control" name="btype" id="businessType" required>
            <option value="#">Select Business Type</option>
            <option value="Individual">Individual</option>
            <option value="Business">Business</option>
            <option value="Startup">Startup</option>
          </select>
        </div>
        <div class="form-group" id="businessDetailss" style="display: none;">
          <label for="businessInfo">Business Details</label>
          <input type="text" class="form-control" name="bdetails" id="businessInfo" placeholder="Business Name">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="showSection('basicDetails')">Previous</button>
          <button type="button" class="btn btn-primary" onclick="validateAndNext('businessDetails', 'bankDetails')">Next</button>
        </div>
      </div>

      <!-- Bank Details -->
      <div id="bankDetails" class="content-section">
        <h5><i class="fas fa-university"></i> Bank Details</h5>
        <small style="color: red;">* Please fill the all fileds.</small>
        
            <div class="form-row">
              <div class="col mb-3">
                <label for="accn"><i class="fas fa-university"></i> Account Number</label>
                <input type="text" class="form-control" name="accn" id="accn" placeholder="Account Number" required>
              </div>
              <div class="col mb-3">
                <label for="ifcs"><i class="fas fa-code"></i> IFSC Code</label>
                <input type="text" class="form-control" name="ifcs" id="ifcs" placeholder="IFSC Code" required>
              </div>
            </div>
            <div class="form-row">
              <div class="col mb-3">
                <label for="acc_hold_name"><i class="fas fa-user-circle"></i> Holder Name</label>
                <input type="text" class="form-control" name="acc_hold_name" id="acc_hold_name" placeholder="Holder Name" required>
              </div>
              <div class="col mb-3">
                <label for="bank_name"><i class="fas fa-university"></i> Bank Name</label>
                <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="Bank Name" required>
              </div>
            </div>
            <div class="form-group">
              <label for="branch"><i class="fas fa-location-arrow"></i> Branch Name</label>
              <input type="text" class="form-control" name="branch" id="branch" placeholder="Branch Name" required>
            </div>
        
        

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="showSection('businessDetails')">Previous</button>
          <button type="button" class="btn btn-primary" onclick="validateAndNext('bankDetails', 'documentUpload')">Next</button>
        </div>
      </div>

      <!-- Document Upload -->
      <div id="documentUpload" class="content-section">
        <h5><i class="fas fa-file-upload"></i> Document Upload</h5>
        
       <div class="form-group">
        <label for="aafront"><i class="fas fa-id-card"></i> Aadhar Card Front: <small style="color: red;">* required</small></label>
        <input type="file" class="form-control-file" name="aafront" id="aafront" required onchange="validateFileType(this)">
        <div id="aafront-error" class="text-danger d-none">Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.</div>
     </div>
        <div class="form-group">
            <label for="aaback"><i class="fas fa-id-card-alt"></i> Aadhar Card Back: <small style="color: red;">* required</small></label>
            <input type="file" class="form-control-file" name="aaback" id="aaback" required onchange="validateFileType(this)">
            <div id="aaback-error" class="text-danger d-none">Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.</div>
        </div>
        <div class="form-group">
            <label for="pancard"><i class="fas fa-id-card-alt"></i> Pan Card: <small style="color: red;">* required</small></label>
            <input type="file" class="form-control-file" name="pancard" id="pancard" required onchange="validateFileType(this)">
             <div id="pancard-error" class="text-danger d-none">Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.</div>
        </div>
        <div class="form-group">
            <label for="reg_doc"><i class="fas fa-file-alt"></i> Registration Document:</label>
            <input type="file" class="form-control-file" name="reg_doc" id="reg_doc" onchange="validateFileType(this)">
             <div id="reg_doc-error" class="text-danger d-none">Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.</div>
        </div>
        <div class="form-group">
            <label for="cancel_check"><i class="fas fa-file-invoice-dollar"></i> Cancel Cheque / Bank Statement:</label>
            <input type="file" class="form-control-file" name="cancel_check" id="cancel_check" onchange="validateFileType(this)">
             <div id="cancel_check-error" class="text-danger d-none">Invalid file type. Only PNG, JPG, JPEG, and PDF are allowed.</div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="showSection('bankDetails')">Previous</button>
          <button type="button" class="btn btn-primary" onclick="validateAndNext('documentUpload', 'agreement')">Next</button>
        </div>
      </div>

      <!-- Agreement -->
      <div id="agreement" class="content-section">
        <h5><i class="fas fa-check-circle"></i> Agreement</h5>
        <div class="form-group">
          <label>
            <input type="checkbox" class="form-check-input" id="agreeTerms" required> I agree to the terms and conditions.
          </label>
        </div>
        
           <?php
            if ($aadhaar_required == 1) {
                // If Aadhaar is required, show the Aadhaar number input field and verification button
                ?>
              
             <div class="modal-footer">
              <button type="button" class="btn btn-secondary" onclick="showSection('documentUpload')">Previous</button>
              <input type="submit" name="add" id="add" value="Submit KYC" class="btn btn-default btn-primary" disabled>
            </div>

                <?php
            } else {
                // If Aadhaar is not required, show the modal footer only
                ?>
              <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="showSection('documentUpload')">Previous</button>
          <input type="submit" name="add" id="add" value="Submit KYC" class="btn btn-default btn-primary">
        </div>
                <?php
            }
            ?>



       
      </div>
    </div>
  </div>
</form>
 
            
    </div>
            
<?php endif; ?>

<?php if ($status == 'Accept' || $kyc == 2): ?>
   <script>
       window.location = "usrpanel.php";
   </script>
<?php endif; ?>


</body>
</html>


 
 <script>
    function validateFileType(input) {
        const allowedExtensions = ['png', 'jpg', 'jpeg', 'pdf'];
        const fileExtension = input.value.split('.').pop().toLowerCase();
        const errorElement = document.getElementById(input.id + '-error');
        
        if (allowedExtensions.includes(fileExtension)) {
            errorElement.classList.add('d-none');  // Hide error message
            input.classList.remove('is-invalid');  // Remove error border
        } else {
            errorElement.classList.remove('d-none');  // Show error message
            input.classList.add('is-invalid');  // Add red border around invalid input
            input.value = '';  // Reset the input field
        }
    }
    
     function limitInputLength(input) {
        // Ensure the value is no more than 12 digits
        if (input.value.length > 12) {
            input.value = input.value.slice(0, 12);
        }
    }
</script>

<style>
    .is-invalid {
        border-color: red;
    }
</style>


  
 <script>
  function showSection(sectionId) {
    document.querySelectorAll('.content-section').forEach(section => {
      section.classList.remove('active');
    });
    document.getElementById(sectionId).classList.add('active');
    document.querySelectorAll('.nav-menu a').forEach(link => {
      link.classList.remove('active');
    });
    document.querySelector(`[href="#${sectionId}"]`).classList.add('active');
  }

  function validateAndNext(currentSection, nextSection) {
    const inputs = document.querySelectorAll(`#${currentSection} input, #${currentSection} select`);
    for (const input of inputs) {
    //   if (!input.value.trim() || (input.type === 'checkbox' && !input.checked)) {
    //     alert('Please fill all fields in the current section.');
    //     return;
    //   }
    }
    showSection(nextSection);
  }
</script>

     <script>
    document.getElementById('businessType').addEventListener('change', function() {
        var businessDetailss = document.getElementById('businessDetailss');
        if (this.value === 'Business' || this.value === 'Startup') {
            businessDetailss.style.display = 'block';
        } else {
            businessDetailss.style.display = 'none';
        }
    });
</script>
 

<script>
    document.getElementById('verify_wotp_Button').addEventListener('click', function () {
        // Get the Aadhaar input field
        const aadharInput = document.getElementById('aadhar');
        const nextButton = document.getElementById('next_button');
         const submitKYCButton = document.getElementById("add");

        // Trim the input value to avoid leading/trailing spaces
        const aadharValue = aadharInput.value.trim();

        // Check if Aadhaar field is empty
        if (aadharValue === "") {
            alert("Aadhaar number is required!");
            aadharInput.focus();
            return;
        }

        // Check if Aadhaar number is exactly 12 digits
        if (aadharValue.length !== 12 || !/^\d{12}$/.test(aadharValue)) {
            alert("Aadhaar number must be exactly 12 digits!");
            aadharInput.focus();
            return;
        }

        // Enable the "Next" button if the Aadhaar number is valid
        nextButton.disabled = false;
        submitKYCButton.disabled = false;
    });
</script>



  
<script>
  document.getElementById("verifyButton").addEventListener("click", function () {
    const aadharInput = document.getElementById("aadhar");
    const aadharNumber = aadharInput.value.trim();
    const verifyButton = document.getElementById("verifyButton");
    const responseDiv = document.getElementById("responseMessage");
    const submitKYCButton = document.getElementById("add");
    const NextButton = document.getElementById("next_button");
    

    // Check if Aadhar number is provided
    if (!aadharNumber) {
      alert("Aadhar number is required.");
      return;
    }

    if (!aadharNumber || aadharNumber.length !== 12 || isNaN(aadharNumber)) {
      alert("Please enter a valid 12-digit Aadhaar number.");
      return;
    }

    // Disable the button and show spinner
    verifyButton.disabled = true;
    verifyButton.innerHTML =
      '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...';

    // Send Aadhar for OTP Generation
    fetch("process_aadhar.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ aadhar: aadharNumber }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.data.otp_sent) {
          // OTP sent successfully
          responseDiv.innerHTML = `
            <div class="alert alert-success">
              OTP sent to your mobile. Request ID: ${data.request_id}
            </div>
            <input type="text" id="otpInput" class="form-control mt-2" placeholder="Enter OTP" />
            <button id="submitOtpButton" class="btn btn-success mt-2">Submit OTP</button>
          `;

          // Enable OTP input and handle OTP submission
          const otpInput = document.getElementById("otpInput");
          const submitOtpButton = document.getElementById("submitOtpButton");

          submitOtpButton.addEventListener("click", function () {
            const otp = otpInput.value.trim();

            if (!otp) {
              alert("Please enter the OTP.");
              return;
            }

            // Disable OTP button and show spinner
            submitOtpButton.disabled = true;
            submitOtpButton.innerHTML =
              '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';

            // Send OTP for verification
            fetch("verify_aadhar.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/json",
              },
              body: JSON.stringify({
                request_id: data.request_id,
                otp: otp,
              }),
            })
            .then((response) => response.json())
            .then((otpResponse) => {
              if (otpResponse.message === "Aadhar Verified") {
                // Build the two-column layout
                responseDiv.innerHTML = `
                  <div class="alert alert-success">
                    Aadhar Verified
                  </div>
                  <div style="display: flex; align-items: flex-start; gap: 20px; margin-top: 20px;">
                    <!-- Left Column: Profile Image -->
                    <div style="flex: 1; text-align: center;">
                      <img 
                        src="data:image/jpeg;base64,${otpResponse.profile_image}" 
                        alt="Aadhar Profile Image" 
                        style="max-width: 100px; max-height: 100px; border: 1px solid #ccc; border-radius: 5px;"
                      />
                    </div>
                    
                    <!-- Right Column: Details -->
                    <div style="flex: 2;">
                      <p><strong>Name:</strong> ${otpResponse.name}</p>
                      <p><strong>Father's Name:</strong> ${otpResponse.father_name}</p>
                      <p><strong>Date of Birth:</strong> ${otpResponse.dob}</p>
                    </div>
                  </div>
            
                  <!-- Address Section -->
                  <div style="margin-top: 20px;">
                    <p><strong>Address:</strong> ${otpResponse.address}</p>
                  </div>
                `;
            
                // Enable Submit KYC Button and Next Button
                submitKYCButton.disabled = false;
                NextButton.disabled = false;
              } else {
                  // Aadhar verification failed
                  responseDiv.innerHTML = `
                    <div class="alert alert-danger">
                      Aadhar Verification Failed: ${otpResponse.details.message}
                    </div>
                  `;
                }
              })
              .catch((error) => {
                responseDiv.innerHTML = `
                  <div class="alert alert-danger">
                    Error: ${error.message}
                  </div>
                `;
              })
              .finally(() => {
                // Re-enable OTP button
                submitOtpButton.disabled = false;
                submitOtpButton.innerHTML = "Submit OTP";
              });
          });
        } else {
          // Invalid Aadhar number
          responseDiv.innerHTML = `
            <div class="alert alert-danger">
              Aadhar Number Invalid. Status: ${data.data.status}
            </div>
          `;
        }
      })
      .catch((error) => {
        responseDiv.innerHTML = `
          <div class="alert alert-danger">
            Error: ${error.message}
          </div>
        `;
      })
      .finally(() => {
        // Re-enable Verify button and reset text
        verifyButton.disabled = false;
        verifyButton.innerHTML = "Verify";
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
    $accn = $_POST['accn'];
    $ifcs = $_POST['ifcs'];
    $acc_hold_name = $_POST['acc_hold_name'];
    $bank_name = $_POST['bank_name'];
    $branch = $_POST['branch'];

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
    $sql = "INSERT INTO kyc_details (createAt, usr_id, name, mobile, email, aadhaar_number, btype, bdetails, accn, ifcs, acc_hold_name, bank_name, branch, aafront, aaback,pan_card, reg_doc, cancel_check)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sissssssssssssssss",$today, $user_id, $name, $mobile, $email,$aadhar, $btype, $bdetails, $accn, $ifcs, $acc_hold_name, $bank_name, $branch, $aafront, $aaback,$pancard, $reg_doc, $cancel_check);

    if ($stmt->execute()) {
        // Update the kyc column in the newusr table
        $update_sql = "UPDATE newusr SET kyc = 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $user_id);
        $update_stmt->execute();
        $update_stmt->close();

       echo "<script>alert('KYC details submitted successfully.'); window.location.href = 'kyc_page.php';</script>";
    } else {
        echo "<script>alert('Failed to submit KYC details.');</script>";
    }

    $stmt->close();
    
}
?>

