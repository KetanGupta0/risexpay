
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Risexpay Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<style>
.login-wrapper {
    display: flex;
    height: 100vh;
    width: 100%;
}

.login-right {
    flex: 1;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 40px;
    flex-direction: column;
}
.login-left {
  background: linear-gradient(135deg, #0052d4, #4364f7, #6fb1fc);
  background-size: 400% 400%;
  animation: gradientMove 10s ease infinite;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 60px;
  border-radius: 15px 0 0 15px;
  color: #fff;
}

@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

.welcome-content h1 {
  font-weight: 700;
  font-size: 2.2rem;
  line-height: 1.2;
}
.welcome-content .highlight {
  color: #ffd700;
}

.welcome-content .lead {
  font-size: 1.1rem;
  opacity: 0.9;
  margin-top: 10px;
}

.features {
  margin-top: 30px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 15px;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: 500;
  font-size: 1rem;
  background: rgba(255,255,255,0.1);
  border-radius: 10px;
  padding: 10px 15px;
  transition: transform 0.2s ease, background 0.2s ease;
}

.feature-item i {
  font-size: 1.3rem;
  color: #ffd700;
}

.feature-item:hover {
  transform: translateY(-3px);
  background: rgba(255,255,255,0.15);
}

.trust-note {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.95rem;
  background: rgba(255,255,255,0.1);
  border-radius: 8px;
  padding: 8px 12px;
  width: fit-content;
}

.form-control {
    border-radius: 8px;
    padding: 12px;
}
.btn-lg {
    border-radius: 8px;
}
.input-group-text {
    cursor: pointer;
}
.login-left img,
.login-right .logo {
    max-width: 120px;
    margin-bottom: 20px;
}
.secure-footer {
    border-top: 1px solid #e9ecef;
    padding-top: 15px;
    margin-top: 25px;
    font-size: 0.9rem;
}
.trust-line {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 500;
}
.trust-badges {
    margin-top: 10px;
}
.badge-item {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #f8f9fa;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 0.85rem;
    color: #333;
}
.badge-item i {
    font-size: 1rem;
}

.big-logo {
  width: 250px !important; /* force size */
  height: auto !important;
  max-width: none !important;
  display: block;
  margin: 0 auto 15px auto;
}


@media (max-width: 992px) {
    .login-wrapper {
        flex-direction: column;
        height: auto;
    }
    .login-left {
        order: 2;
        width: 100%;
        padding: 40px 20px;
    }
    .login-right {
        order: 1;
        width: 100%;
        padding: 40px 20px;
        flex-direction: column;
        align-items: center;
    }
    .login-right .logo {
        display: block;
        margin-bottom: 30px;
        max-width: 150px;
    }
    .features {
        grid-template-columns: 1fr;
        gap: 15px 0;
        justify-items: start;
    }
}
</style>




</head>
<body>
    
    <?php
session_start();
include('connection.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM newusr WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if ($row['pass'] === $pass) { // use password_verify if hashed
            if ($row['status'] === 'active') {
                $_SESSION['is_login'] = true;
                $_SESSION['id'] = $row['id'];
                $_SESSION['usr_id'] = $row['usr_id'];
                $_SESSION['uname'] = $row['uname'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['phone'] = $row['phone'];
                $_SESSION['mid'] = $row['mid'];
                $_SESSION['usr_type'] = $row['usr_type'];
                $_SESSION['api_key'] = $row['api_key'];

                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful',
                    text: 'Redirecting to dashboard...',
                    showConfirmButton: false,
                    timer: 1200
                }).then(() => {
                    window.location.href = 'verify_pin.php';
                });
                </script>";
                exit;
            } else {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Account Deactivated',
                    text: 'Please contact support.'
                });
                </script>";
            }
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Credentials',
                text: 'Wrong email or password.'
            });
            </script>";
        }
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Credentials',
            text: 'Wrong email or password.'
        });
        </script>";
    }

    $stmt->close();
}
?>

<div class="login-wrapper">
    <div class="login-right">
        
       <?php
        // fetch latest logo
        $sql = "SELECT logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        $logoPath = $row ? "../admin/uploads/logos/" . htmlspecialchars($row['logo_name']) : "../assets/default-logo.png";
        ?>
        
        <img src="<?= $logoPath ?>" alt="Risexpay Logo" class="logo big-logo">

    
        <div class="login-card w-100" style="max-width: 500px;">
            <h3>Login to Your Account</h3>
            <p>Enter your credentials to securely access your dashboard.</p>
    
            <form method="POST" action="" onsubmit="showLoadingMessage()">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        <span class="input-group-text bg-white" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" name="login" class="btn btn-primary btn-lg">Login</button>
                </div>
            </form>
    
            <!-- Secure Footer -->
            <div class="secure-footer text-center mt-4 text-muted small">
                <div class="trust-line mb-2">
                    <i class="bi bi-shield-lock-fill text-success"></i>
                    <span>Secure Login • 256-bit SSL Encryption</span>
                </div>
                <div class="trust-badges d-flex justify-content-center gap-3 flex-wrap">
                    <div class="badge-item">
                        <i class="bi bi-patch-check-fill text-primary"></i> Verified Platform
                    </div>
                    <div class="badge-item">
                        <i class="bi bi-credit-card-fill text-info"></i> PCI-DSS Compliant
                    </div>
                    <!--<div class="badge-item">-->
                    <!--    <i class="bi bi-person-check-fill text-success"></i> Trusted by 10,000+ Users-->
                    <!--</div>-->
                </div>
                <p class="mt-3 small">Your credentials are never shared and protected with multi-layer authentication.</p>
            </div>
        </div>
    </div>


<!--<div class="col-lg-4  justify-content-end">-->
    
     <div class="login-left text-white d-none d-lg-flex">
      <div class="welcome-content">
       <?php

        // Fetch the latest company name
        $sql = "SELECT company_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        
        $companyName = $row ? htmlspecialchars($row['company_name']) : 'Your Company';
        ?>
        <h1>Welcome to <span class="highlight"><br><?= $companyName ?></span></h1>
        
        <p class="lead">Manage your payments safely, quickly, and from anywhere.</p>
    
        <div class="features mt-4">
          <div class="feature-item">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Bank-grade Security</span>
          </div>
          <div class="feature-item">
            <i class="bi bi-lightning-charge-fill"></i>
            <span>Instant Settlements</span>
          </div>
          <div class="feature-item">
            <i class="bi bi-phone-fill"></i>
            <span>Optimized for All Devices</span>
          </div>
          <div class="feature-item">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Smart Analytics</span>
          </div>
        </div>
    
        <div class="trust-note mt-5">
          <i class="bi bi-patch-check-fill text-success"></i>
          <span>Trusted by 10,000+ merchants across India</span>
        </div>
      </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}
</script>

<script>
// Disable right-click
document.addEventListener('contextmenu', event => event.preventDefault());

// Optional: Disable certain key shortcuts (like F12, Ctrl+U)
document.addEventListener('keydown', function (e) {
  if (
    e.key === "F12" ||
    (e.ctrlKey && e.shiftKey && e.key === "I") ||
    (e.ctrlKey && e.key === "u")
  ) {
    e.preventDefault();
  }
});
</script>


</body>
</html>
