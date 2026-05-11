<?php
include('header.php');
?>

<style>
    input[type="password"] {
        width: 200px; /* Adjust width as needed 
    }

    i.fas {
        cursor: pointer;
        margin-left: 10px;
        color: #007bff; /* Adjust color as needed */
    }
</style>
    
    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">View/Add User</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
          <?php
              $sql=mysqli_query($con,"select * from newusr");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <h6 class="m-0 font-weight-bold text-primary">
                <a href="#" data-toggle="modal" data-target="#addUserModal">
                    <i class="fas fa-user-plus"></i> Add New User
                </a>
            </h6>
  </div>
  <div class="col-md-6 text-right">
     <h6 class="m-0 font-weight-bold text-info">Total User: <?= $a; ?></h6>
  </div>
</div>

    </div>
    

    <?php
$query = "
    SELECT * from newusr ORDER BY add_date desc
";



    $stmt=$con->prepare($query);
    $stmt->execute();
    $result=$stmt->get_result();
    ?>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>#</th>
              <th>Created</th>
              <th>User Id</th>
              <th>User MId</th>
              <th>User Name</th>
              <th>User Phone</th>
              <th>User Email</th>
              <th>User APIkey</th>
              <th>Password</th>
              <th>Pin</th>
              <th>Edit</th>
              
              
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
            
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['add_date']; ?></td>
              <td><?= $row['usr_id']; ?></td>
               <td><?= $row['mid']; ?></td>
              <td><?= $row['uname']; ?></td>
               <td><?= $row['phone']; ?></td>
              <td><?= $row['email']; ?></td>
               
                 <td>
                <div class="input-container">
                    <input type="password" id="api_key-<?= $row['id'] ?>" value="<?= $row['api_key'] ?>" readonly>
                    <i class="fas fa-eye" onclick="toggleVisibility('api_key-<?= $row['id'] ?>', this)"></i>
                </div>
            </td>
              
              <td>
                <div class="input-container">
                    <input type="password" id="pass-<?= $row['id'] ?>" value="<?= $row['pass'] ?>" readonly>
                    <i class="fas fa-eye" onclick="toggleVisibility('pass-<?= $row['id'] ?>', this)"></i>
                </div>
            </td>
            <td>
                <div class="input-container">
                    <input type="password" id="pin-<?= $row['id'] ?>" value="<?= $row['pin'] ?>" readonly>
                    <i class="fas fa-eye" onclick="toggleVisibility('pin-<?= $row['id'] ?>', this)"></i>
                </div>
            </td>


              <!--<td><?= number_format((float)$row['total_amount_final'], 2, '.', '') ?></td>-->

              <!--<td>-->
                
              <!--  <a href="edituser.php?edit=<?= $row['id'] ?>" class="badge badge-info" >Edit</a>-->
              <!--</td>-->
              <td>
    <button 
        class="btn btn-sm btn-primary"
        data-toggle="modal"
        data-target="#editUserModal"
        data-id="<?= $row['id'] ?>"
        data-name="<?= htmlspecialchars($row['uname']) ?>"
        data-email="<?= htmlspecialchars($row['email']) ?>"
        data-phone="<?= htmlspecialchars($row['phone']) ?>">
        Edit
    </button>
</td>
            </tr>
            <?php } ?>
            
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->



<!-- Footer -->
<?php include'footer.php' ?>

<script>
    function toggleVisibility(inputId, icon) {
        var input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>



<!-- Add user Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" class="form-box" style="margin-top: 20px;">
                    <div class="form-group">
                            <input class="form-control" type="text" name="name" placeholder="Enter User Name" required>
                    </div>
                    <div class="form-group">
                            <input type="email" name="email" placeholder="Enter User EmailID" class="form-control" required>
                    </div>
                    <div class="form-group">
                            <input type="tel" name="phone" class="form-control" placeholder="Enter User Phone Number" maxlength="10" required>
                    </div>
                    
                  <div class="form-group">
                    <label style="display: inline-block; margin-right: 10px;">Aadhaar Required:</label>
                    <div style="display: inline-block;">
                        <label style="margin-right: 10px;">
                            <input type="radio" name="aadhaar_required" value="1" required> Yes
                        </label>
                        <label>
                            <input type="radio" name="aadhaar_required" value="0" required> No
                        </label>
                    </div>
                </div>
                
                 <div class="form-group">
                    <label style="display: inline-block; margin-right: 10px;">User Type:</label>
                    <div style="display: inline-block;">
                        <label style="margin-right: 10px;">
                            <input type="radio" name="usr_type" value="api" required> Api
                        </label>
                        <label>
                            <input type="radio" name="usr_type" value="dashboard" required> Dashboard
                        </label>
                    </div>
                </div>
                
                 <div class="form-group">
                    <label style="display: inline-block; margin-right: 10px;">Bulk Payout:</label>
                    <div style="display: inline-block;">
                        <label style="margin-right: 10px;">
                            <input type="radio" name="bulk_payout" value="Yes" required> Yes
                        </label>
                        <label>
                            <input type="radio" name="bulk_payout" value="No" required> No
                        </label>
                    </div>
                </div>
                
                  <div class="form-group">
                    <label style="display: inline-block; margin-right: 10px;">Ip_whitelist:</label>
                    <div style="display: inline-block;">
                        <label style="margin-right: 10px;">
                            <input type="radio" name="ip_whitelist" value="Yes" required> Yes
                        </label>
                        <label>
                            <input type="radio" name="ip_whitelist" value="No" required> No
                        </label>
                    </div>
                </div>


                  <div class="form-row">
                    <div class="form-group col-md-6">
                        <input type="text" name="passw" class="form-control" id="passw" placeholder="Enter User Password" readonly>
                        <small id="emailHelp" class="form-text text-muted text-left">Client's Password.</small>
                    </div>
                    <div class="form-group col-md-6">
                        <input type="text" name="pin" class="form-control" id="pin" placeholder="Enter User Password" readonly>
                        <small id="emailHelp" class="form-text text-muted text-left">Client's Pin code.</small>
                    </div>
                </div>

                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit" name="add" value="Add User" class="btn btn-default btn-primary">
                  </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Custom JS for password and PIN generation -->
     <!-- Custom JS for password and PIN generation -->
    <script>
        function generatePassword(length) {
            var charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
            var password = "";
            for (var i = 0; i < length; i++) {
                var randomIndex = Math.floor(Math.random() * charset.length);
                password += charset[randomIndex];
            }
            return password;
        }

        function generatePIN() {
            var pin = "";
            for (var i = 0; i < 4; i++) {
                pin += Math.floor(Math.random() * 10); // Generate a random digit (0-9)
            }
            return pin;
        }

        $('#addUserModal').on('shown.bs.modal', function () {
            var passwordField = document.getElementById('passw');
            var generatedPassword = generatePassword(10); // Generate a 10-character password
            passwordField.value = generatedPassword;

            var pinField = document.getElementById('pin');
            var generatedPIN = generatePIN(); // Generate a 4-digit PIN
            pinField.value = generatedPIN;
        });
    </script>


    <?php
    include 'connection.php';

    if (isset($_POST['add'])) {
        $fullname = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $pass = $_POST['passw'];
        $pin = $_POST['pin'];
        $aadhaar_required = $_POST['aadhaar_required'];
        
        $usr_type = $_POST['usr_type'];
        $bulk_payout = $_POST['bulk_payout'];
        $ip_whitelist = $_POST['ip_whitelist'];
        
        // Set the timezone to Asia/Kolkata
        date_default_timezone_set('Asia/Kolkata');
        
        // Get the current date and time
        $current_date = date('Y-m-d H:i:s');
        
        $randomNumber = mt_rand(1000000000, 9999999999);

            // Create the ID with the prefix "BAHARAT"
            $mid = "RPAYZ" . $randomNumber;
        
        
        $key = generateApiKey();
        $status = 'active';

        $usr_id = generateRandomString(10);

        $check_query = "SELECT * FROM newusr WHERE email = ? OR usr_id = ?";
        $check_stmt = $con->prepare($check_query);
        $check_stmt->bind_param("ss", $email, $usr_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            echo "<script>alert('User with this email or user ID already exists.');</script>";
        } else {
            $query = "INSERT INTO newusr(usr_id, usr_type, add_date, uname, email, pass, phone, pin,status, mid, api_key,aadhaar_required,bulk_pay, ip_add_required) VALUES (?, ?, ?, ?, ?, ?, ?,?, ?,?,?,?,?,?)";
            $stmt = $con->prepare($query);
            $stmt->bind_param("ssssssssssssss", $usr_id,$usr_type, $current_date, $fullname, $email, $pass, $phone, $pin,$status, $mid, $key,$aadhaar_required,$bulk_payout,$ip_whitelist);
            $stmt->execute();
            
                            // Prepare the email details
        $to = $email;
        $subject = 'Registration Notification';
        $message = '
        <html>
        <body style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
                <h2 style="color: #623fee; text-align: left;">Welcome to Risexpay!</h2>
                <p>Dear ' . $fullname . ',</p>
                <p>Welcome aboard to Risexpay! We are delighted to have you as part of our team. This email contains your account details to access our systems.</p>
                
                <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 20px;">
                    <p><strong>Username:</strong> ' . $email . '</p>
                    <p><strong>Password:</strong> ' . $pass . '</p>
                    <p><strong>Pin:</strong> ' . $pin . '</p>
                    <p>Please keep this information secure and do not share it with anyone. We recommend changing your password upon your first login for added security.</p>
                </div>
                
                <p>To get started, please follow these steps:</p>
                <ol>
                    <li>Access the Login Page: Go to <a href="https://risexpay.in/dashboard/user/index.php" style="color: #4CAF50;">https://risexpay.in/dashboard/user/index.php</a></li>
                    <li>Enter Your Credentials: Use the username and password provided in this email to log in.</li>
                    <li>Explore Our Systems: Once logged in, you will have access to our various systems and tools to support you in your role.</li>
                </ol>
                
                <p>Our team is here to assist you with any questions or technical support you may need. If you encounter any issues or have any questions during the onboarding process, please don’t hesitate to reach out to our support team at <a href="mailto:official@risexpay.in" style="color: #4CAF50;">official@rockypayz.shop</a>.</p>
                <p>Once again, welcome to Risexpay! We are confident that you will make a valuable contribution to our team.</p>
                <p>Best regards,</p>
                <p>Risexpay <br>Onboarding Team<br>Risexpay<br><a href="mailto:official@risexpay.in" style="color: #4CAF50;">official@risexpay.in</a></p>
                <div style="text-align: left;">
                    <img src="https://risexpay.in/logo3.png" alt="Risexpay" style="max-width: 150px; margin-bottom: 20px;">
                </div>
            </div>
        </body>
        </html>
        ';
        
        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
        $headers .= 'From: onboard@risexpay.in' . "\r\n";
        $headers .= 'Return-Path: onboard@risexpay.shop' . "\r\n";
        $headers .= 'X-Mailer: PHP/' . phpversion();
        
    // Send the email
    // mail($to, $subject, $message, $headers);
        // $mail = new PHPMailer(true);

        // $mail->isSMTP();
        // $mail->Host       = 'smtp.hostinger.com';
        // $mail->SMTPAuth   = true;
        // $mail->Username   = 'onboard@rockypayz.shop';
        // $mail->Password   = 'f/T9L;vV&$8@'; 
        // $mail->SMTPSecure = 'tls';
        // $mail->Port       = 465;
    
        // $mail->setFrom('onboard@rockypayz.shop', 'RockyPayz Onboarding');
        // $mail->addAddress($email, $fullname);
    
        // $mail->isHTML(true);
        // $mail->Subject = $subject;
        // $mail->Body    = $message;
    
        // $mail->send();


            
            

            echo "<script>alert('User Added');</script>";
            echo '<script>window.location="viewuser.php"</script>';
        }
    }

    function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    
    function generateApiKey() {
    $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';  // Define available characters (lowercase letters only)
    $key = '';  // Initialize the key string
    $length = 16;  // Define the desired length of the key

    // Generate the key by randomly picking characters
    for ($i = 0; $i < $length; $i++) {
        $key .= $characters[random_int(0, strlen($characters) - 1)];
    }

    return $key;
}


    ?>
    
    

<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="edit_id" id="edit_id">

                <div class="form-group">
                    <label>User Name</label>
                    <input type="text" name="edit_name" id="edit_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>User Email</label>
                    <input type="email" name="edit_email" id="edit_email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>User Phone</label>
                    <input type="text" name="edit_phone" id="edit_phone" class="form-control" maxlength="10" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" name="update_user" class="btn btn-success">
                    Update
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$('#editUserModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    $('#edit_id').val(button.data('id'));
    $('#edit_name').val(button.data('name'));
    $('#edit_email').val(button.data('email'));
    $('#edit_phone').val(button.data('phone'));
});
</script>
    
    

<?php  

if (isset($_POST['update_user'])) {

    $id    = $_POST['edit_id'];
    $name  = $_POST['edit_name'];
    $email = $_POST['edit_email'];
    $phone = $_POST['edit_phone'];

    $update = $con->prepare(
        "UPDATE newusr SET uname=?, email=?, phone=? WHERE id=?"
    );
    $update->bind_param("sssi", $name, $email, $phone, $id);
    $update->execute();
    
    $update2 = $con->prepare(
        "UPDATE kyc_details SET name=?, email=?, mobile=? WHERE usr_id=?"
    );
    $update2->bind_param("sssi", $name, $email, $phone, $id);
    $update2->execute();

    echo "<script>
        alert('User Updated Successfully');
        window.location='viewuser.php';
    </script>";
}

?>