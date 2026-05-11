<?php
include('header.php');
?>

      <!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Change Password</h1>

    <div class="element">

        <div class="element-main" style="margin-top: 20px; max-width: 600px; margin-left: auto; margin-right: auto;">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Reset Admin Password</h6>
                </div>
                <div class="card-body">

                    <form name="form1" action="" method="post" onsubmit="return validatePassword()">

                        <?php
                        $query = mysqli_query($con, "select * from admin");
                        while ($row = mysqli_fetch_array($query)) {
                            $name = $row['username'];
                        }
                        ?>

                        <!-- Admin Name -->
                        <div class="form-group">
                            <!--<label for="name" class="font-weight-bold">Admin Name:</label>-->
                            <input class="form-control" type="hidden" value="<?php echo $name ?>" name="name" id="name" readonly>
                        </div>

                        <!-- Enter New Password -->
                        <div class="form-group">
                            <label for="password" class="font-weight-bold">Enter New Password:</label>
                            <input class="form-control" name="password" id="password" type="password" required>
                        </div>

                        <!-- Re-enter New Password -->
                        <div class="form-group">
                            <label for="repassword" class="font-weight-bold">Re-enter New Password:</label>
                            <input class="form-control" name="repassword" id="repassword" type="password" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block" name="submit">Reset Password</button>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['submit'])) {
                        $name = $_POST['name'];
                        $pwd = $_POST['password'];

                        $query1 = mysqli_query($con, "update admin set password='$pwd' where username='$name'");

                        if ($query1) {
                            echo "<script>alert('Password Updated Successfully');</script>";
                        } else {
                            echo "<script>alert('Password Update Failed');</script>";
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
// JavaScript function to check if passwords match
function validatePassword() {
    var password = document.getElementById("password").value;
    var repassword = document.getElementById("repassword").value;

    if (password != repassword) {
        alert("Passwords do not match. Please re-enter the same password.");
        return false;
    }
    return true;
}
</script>

        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

  <?php include('footer.php') ?>