<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RiseXPay Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#0f2f56,#1fa2ff);
    overflow:hidden;
}

/* Background floating circles */
/* body::before, body::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
} */

body::before{
    top:-50px;
    left:-50px;
}

body::after{
    bottom:-50px;
    right:-50px;
}

/* Side Images */
.left-img{
    position:absolute;
    left:50px;
    bottom:50px;
    width:180px;
    opacity:0.9;
}

.right-img{
    position:absolute;
    right:50px;
    top:80px;
    width:200px;
    opacity:0.9;
    filter: drop-shadow(0 0 15px #00e0ff);
}

/* Glass Card */
.login-box{
    width:360px;
    padding:40px 30px;
    border-radius:5px;
    background-color: white;
    backdrop-filter:blur(15px);
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Logo */
.logo{
    width:170px;
    margin-bottom:15px;
}

/* Heading */
.login-box h2{
    color:black;
    margin-bottom:20px;
}

/* Inputs */
.input-group{
    position:relative;
    margin-bottom:18px;
}

.input-group input{
    width:100%;
    padding:12px 40px;
    border:1px solid gray;
    border-radius:8px;
    outline:none;
    font-size:14px;
}

.input-group i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#555;
}

/* Button */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:linear-gradient(45deg,#12417f,#1fa2ff);
    color:#fff;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* Links */
.links{
    margin-top:15px;
    font-size:13px;
    color:#eee;
}

.links a{
    color:#fff;
    text-decoration:none;
}

.links a:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<!-- Side Images -->
<!-- <img src="left.png" class="left-img">
<img src="right.png" class="right-img"> -->

<div class="login-box">

    <!-- Logo -->
    <a href="index.php" class="navbar-brand d-flex align-items-center mb-md-0 text-decoration-none">
                        <span class="company-logo fw-bold fs-20" style="letter-spacing: 1px;"><img class="logo"
                                src="assets/img/rlogo.jpeg"></span>

                    </a>

    <h2>Register Here!</h2>

    <form action="send.php" method="POST">

<div class="input-group">
    <i class="fa fa-user"></i>
    <input type="text" name="fname" placeholder="Enter First Name" required>
</div>
<div class="input-group">
    <i class="fa fa-user"></i>
    <input type="text" name="lname" placeholder="Enter Last Name" required>
</div>

<div class="input-group">
    <i class="fa fa-envelope"></i>
    <input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="input-group">
    <i class="fa fa-phone"></i>
    <input type="number" name="mobile" placeholder="Enter Mobile" required>
</div>

<div class="input-group">
    <i class="fa fa-lock"></i>
    <input type="password" name="password" placeholder="Enter Password" required>
</div>

<button class="btn" type="submit">
    Register <i class="fa fa-arrow-right"></i>
</button>

</form>
    <div class="links">
        
        <p style="color:black">Account already created ? <a href="sign-in.php" style="color:black">Sign-in</a></p>
    </div>

</div>

</body>
</html>