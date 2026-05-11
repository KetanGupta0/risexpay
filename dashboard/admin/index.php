
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(to right, #4e54c8, #8f94fb);
    }

    .login-container {
        width: 400px;
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0px 15px 25px rgba(0,0,0,0.3);
        text-align: center;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .login-container p {
        margin-bottom: 30px;
        color: #555;
    }

    .login-container .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .login-container label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        transition: all 0.3s ease;
    }

    .login-container input[type="text"]:focus,
    .login-container input[type="password"]:focus {
        border-color: #4e54c8;
        box-shadow: 0 0 8px rgba(78, 84, 200, 0.3);
    }

    .login-container input[type="submit"] {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #4e54c8;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login-container input[type="submit"]:hover {
        background: #3b40a4;
    }

    .login-image {
        text-align: center;
        margin-bottom: 25px;
    }

    /*.login-image img {*/
    /*    width: 100px;*/
    /*}*/

    @media (max-width: 450px){
        .login-container {
            width: 90%;
            padding: 30px;
        }
    }
</style>
<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
</head>
<body>
    
   <?php
include "connection.php";

session_start();

if(isset($_POST['but_submit'])){

    $uname = mysqli_real_escape_string($con,$_POST['txt_uname']);
    $password = mysqli_real_escape_string($con,$_POST['txt_pwd']);

    if ($uname != "" && $password != ""){

        $sql_query = "select count(*) as cntUser from admin where username='".$uname."' and password='".$password."'";
        $result = mysqli_query($con,$sql_query);
        $row = mysqli_fetch_array($result);

        $count = $row['cntUser'];

        if($count > 0){

          
          $_SESSION['is_login']=true;
          
            $_SESSION['uname'] = $uname;
             echo '<script language="javascript">';
        echo 'swal({
  title: "Success!",
  type: "success",
  timer: 500,
  showConfirmButton: false
}, function(){
      window.location.href = "main.php";
});';
        echo '</script>';
       }else{
             echo '<script language="javascript">';
        echo 'swal("Opps!", "InCorrect Email And Password!", "error");';
        echo '</script>';
        }

    }

}
?>


<div class="login-container">
   
        
         <?php
        // fetch latest logo
        $sql = "SELECT logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $con->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        $logoPath = $row ? "uploads/logos/" . htmlspecialchars($row['logo_name']) : "../assets/default-logo.png";
        ?>
        
        <img src="<?= $logoPath ?>" alt="Rockypayz Logo" class="logo big-logo" style="width:200px !important; height:60px;">
        
        <!--<img src="https://rockypayz.shop/logo.png" alt="Login">-->
        
 
    <h2>Admin Dashboard</h2>
    <p>Welcome! Please login to continue.</p>
    <form method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="txt_uname" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="txt_pwd" required>
        </div>
        <input type="submit" name="but_submit" value="Log In">
    </form>
</div>

</body>
</html>
