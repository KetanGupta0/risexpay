<?php include'header.php' ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">Change Credential</div>
                 <div class="card-body">
                     
                     
                       <form name="form1" action="" method="post">
                            <?php
                            include('connection.php');
                            $user_id = $_SESSION['id'];
                            
                            $query=mysqli_query($conn,"select * from newusr WHERE id='$user_id' ");
                            while ($row=mysqli_fetch_array($query)) {
                            
                            $email=$row['email'];
                            $name=$row['uname'];
                            
                            }?>
                            
                            <input class="form-control" type="number" value="<?php echo $user_id ?>" name="uid" hidden>
                            <input class="form-control" type="email" value="<?php echo $email ?>" name="email" hidden>
                            <input class="form-control" type="text" value="<?php echo $name ?>" name="name" hidden>
                            <div class="form-group">
                                <label class="col-lg-3 control-label">Enter New Password:</label>
                                <div class="col-lg-8">
                                    <input class="form-control border border-primary" name="password" placeholder="Enter New passowrd" type="text"  required>
                                </div>
                            </div>
                            <input type="submit" class="btn btn-default btn-primary" name="submit" value="Reset Password">
                            
                        </form> <hr>
                        
                        
                        <!-- pin  -->
                        
                        <form name="form1" action="" method="post">
                            <?php
                            include('connection.php');
                            $user_id = $_SESSION['id'];
                            
                            $query=mysqli_query($conn,"select * from newusr WHERE id='$user_id' ");
                            while ($row=mysqli_fetch_array($query)) {
                            
                            $email=$row['email'];
                            
                            }?>
                            
                            <input class="form-control" type="number" value="<?php echo $user_id ?>" name="uid" hidden>
                            <input class="form-control" type="email" value="<?php echo $email ?>" name="email" hidden>
                            <div class="form-group">
                                <label class="col-lg-3 control-label">Enter New Pin:</label>
                                <div class="col-lg-8">
                                   <input class="form-control border border-primary" name="pin" id="pin" placeholder="Enter New Pin" type="number" required maxlength="4">
                                </div>
                            </div>
                            <input type="submit" class="btn btn-default btn-primary" name="pin_chang" value="Reset Pin">
                            
                        </form> <hr>
                        
                        
                        <?php
                        include 'connection.php'; // Ensure database connection is included
                        // Function to send email (simplified)
                        function sendConfirmationEmail($email, $subject, $message) {
                        $headers = "MIME-Version: 1.0" . "\r\n";
                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                        $headers .= "From: credentials@bharat4utech.com" . "\r\n";
                        // In production, use a real email sending service like PHPMailer
                        return mail($email, $subject, $message, $headers);
                        }
                        if (isset($_POST['submit'])) {
                        $uid = $_POST['uid'];
                        // $pwd = md5($_POST['password']); // Uncomment if using hashed passwords
                        $pwd = $_POST['password'];
                        $email = $_POST['email'];
                        $name = $_POST['name'];
                        
                        $query1 = mysqli_query($conn, "UPDATE newusr SET pass='$pwd' WHERE id='$uid'");
                        if ($query1) {
                        // Prepare email details
                        $subject = "Password Change Confirmation";
                        $message = "
                        <html>
                            <head>
                                <title>Password Changed</title>
                            </head>
                            <body>
                                <p>Dear $name,</p>
                                <p>Your password has been successfully changed for your Bhart4u account.</p>
                                <p><strong>New Password:</strong> $pwd</p>
                                <p>If you did not request this change, please contact our support team immediately.</p>
                                <p>Best regards,</p>
                                <p>The Bhart4u Team</p>
                                <p><small>This is an automated message. Please do not reply.</small></p>
                            </body>
                        </html>
                        ";
                        
                        if (sendConfirmationEmail($email, $subject, $message)) {
                        echo "<script>alert('Password Changed and Confirmation sent to your mail.');</script>";
                        } else {
                        echo "<script>alert('Password Changed but failed to send confirmation email.');</script>";
                        }
                        } else {
                        echo "Not updated";
                        }
                        }
                        if (isset($_POST['pin_chang'])) {
                        $uid = $_POST['uid'];
                        $pin = $_POST['pin'];
                        $email = $_POST['email'];
                        $query1 = mysqli_query($conn, "UPDATE newusr SET pin='$pin' WHERE id='$uid'");
                        if ($query1) {
                        // Prepare email details
                        $subject = "PIN Change Confirmation";
                        $message = "
                        <html>
                            <head>
                                <title>PIN Changed</title>
                            </head>
                            <body>
                                <p>Dear $name,</p>
                                <p>Your PIN has been successfully changed for your Bhart4u account.</p>
                                <p><strong>New PIN:</strong> $pin</p>
                                <p>If you did not request this change, please contact our support team immediately.</p>
                                <p>Best regards,</p>
                                <p>The Bhart4u Team</p>
                                <p><small>This is an automated message. Please do not reply.</small></p>
                            </body>
                        </html>
                        ";
                        
                        if (sendConfirmationEmail($email, $subject, $message)) {
                        echo "<script>alert('PIN Changed and confirmation sent to your mail.');</script>";
                        } else {
                        echo "<script>alert('PIN Changed but failed to send confirmation email.');</script>";
                        }
                        } else {
                        echo "Not updated";
                        }
                        }
                        ?>
                        
                        
            
                 </div>
                
            </div>
            
        </div>
        
<?php include'footer.php' ?>

<script>
    // Get the input element
    const pinInput = document.getElementById('pin');
    
    // Event listener for input validation
    pinInput.addEventListener('input', function() {
        // Ensure the input length is exactly 4 digits
        if (pinInput.value.length > 4) {
            pinInput.value = pinInput.value.slice(0, 4);  // Trim to 4 digits if exceeded
        }

        // Ensure the input is exactly 4 digits
        if (pinInput.value.length < 4) {
            pinInput.setCustomValidity('Please enter exactly 4 digits.');
        } else {
            pinInput.setCustomValidity('');
        }
    });
</script>

