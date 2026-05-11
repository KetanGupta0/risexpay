<?php
session_start();
include('connection.php');

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: index.php");
    exit;
}

$name = $_SESSION['uname'];
$user_id = $_SESSION['id'];

if (isset($_POST['verify'])) {
    $pin = $_POST['pin'];

    $stmt = $conn->prepare("SELECT pin,kyc FROM newusr WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $stored_pin = $row['pin'];
        $kyc = $row['kyc'];

        if ($pin == $stored_pin) {
            
             echo '<script>window.location="usrpanel.php"</script>';
             
            // if($kyc == 0 || $kyc == 1){
            //     echo '<script>window.location="kyc_page.php"</script>';
            // } else if($kyc == 2){
            //     echo '<script>window.location="usrpanel.php"</script>';
            // }
        } else {
            echo "<script>alert('Incorrect PIN. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('User not found.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify PIN - Rockypayz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg,#0d6efd,#2563eb);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .verify-card {
        display: flex;
        flex-wrap: wrap;
        max-width: 900px;
        width: 100%;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        overflow: hidden;
    }

    .verify-left {
        background: #0d6efd;
        color: #fff;
        flex: 1 1 40%;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .verify-left img {
        max-width: 160px;
        margin-bottom: 20px;
    }

    .verify-left h2 {
        font-weight: 700;
        margin-bottom: 15px;
    }

    .verify-left p {
        font-size: 16px;
        line-height: 1.5;
    }

    .verify-right {
        flex: 1 1 60%;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .verify-right h3 {
        margin-bottom: 15px;
    }

    .verify-right p.description {
        margin-bottom: 30px;
        font-size: 0.95rem;
        color: #666;
        text-align: center;
    }

    .pin-inputs input {
        width: 60px;
        height: 60px;
        font-size: 24px;
        text-align: center;
        margin: 0 5px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .btn-verify {
        background-color: #0d6efd;
        border-color: #0d6efd;
        width: 100%;
        font-size: 18px;
        padding: 10px 0;
        border-radius: 8px;
    }

    .btn-verify:hover {
        background-color: #2563eb;
        border-color: #2563eb;
    }
    
    /* Hide number input spinners */
.pin-inputs input::-webkit-outer-spin-button,
.pin-inputs input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.pin-inputs input {
    -moz-appearance: textfield;
}


    @media (max-width: 768px) {
        .verify-card {
            flex-direction: column;
        }
        .verify-left, .verify-right {
            flex: 1 1 100%;
        }
        .pin-inputs input {
            width: 50px;
            height: 50px;
            font-size: 20px;
            margin: 0 3px;
        }
    }
</style>
</head>
<body>

<div class="verify-card">
    <!-- Left side -->
    <div class="verify-left">
        
         <?php
         
         include 'connection.php';
         
        // fetch latest logo
        $sql = "SELECT logo_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        $logoPath = $row ? "../admin/uploads/logos/" . htmlspecialchars($row['logo_name']) : "../assets/default-logo.png";
        ?>
        
        <img src="<?= $logoPath ?>" alt="Rockypayz Logo" class="logo big-logo">
        
        <!--<img src="https://rockypayz.shop/logo.png" alt="Rockypayz Logo">-->
        
        
        <h2>Verify PIN</h2>
        <p>To continue securely, please enter your 4-digit PIN code associated with your account.</p>
    </div>

    <!-- Right side -->
    <div class="verify-right">
        <h3>Enter your 4-digit PIN</h3>
        <p class="description">Put your 4-digit PIN below to access your account</p>

        <form method="post" action="" onsubmit="concatenatePin()">
            <div class="form-group pin-inputs d-flex justify-content-center mb-4">
               <input type="text" class="form-control pin-box" id="pin1" maxlength="1" pattern="\d*" required>
                <input type="text" class="form-control pin-box" id="pin2" maxlength="1" pattern="\d*" required disabled>
                <input type="text" class="form-control pin-box" id="pin3" maxlength="1" pattern="\d*" required disabled>
                <input type="text" class="form-control pin-box" id="pin4" maxlength="1" pattern="\d*" required disabled>

            </div>
            <input type="hidden" id="pin" name="pin">
            <button type="submit" class="btn btn-verify" name="verify">Verify PIN</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.pin-box').forEach((input, idx, inputs) => {
    input.addEventListener('input', e => {
        e.target.value = e.target.value.replace(/[^0-9]/g, ''); // allow only digits
        if(e.target.value && idx < inputs.length - 1) {
            inputs[idx + 1].disabled = false;
            inputs[idx + 1].focus();
        }
    });

    input.addEventListener('keydown', e => {
        if(e.key === "Backspace" && !input.value && idx > 0){
            inputs[idx - 1].focus();
        }
    });
});

function concatenatePin() {
    const pin = Array.from(document.querySelectorAll('.pin-inputs input'))
                     .map(i => i.value)
                     .join('');
    document.getElementById('pin').value = pin;
}
</script>

</body>
</html>
