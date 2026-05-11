<?php
include 'connection.php';

$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : null;

$amt = isset($_GET['amount']) ? $_GET['amount'] : null;
$mid = isset($_GET['mid']) ? $_GET['mid'] : null;



$query = "SELECT * FROM newusr WHERE mid = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $mid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$usr_id = $row['id'];
$payin_comm = $row['payin_comm'];


$vpa = null;
$emp_id = null;

if ($orderId) {
    // Step 1: Fetch all active VPAs
    $sql = "SELECT emp_id, vpa, qr_code FROM add_vpa WHERE active='1'";
    $result = $conn->query($sql);

    $vpas = [];
    while ($row = $result->fetch_assoc()) {
        $vpas[] = $row; // Collect all records
    }

    // Step 2: Improved Randomization Logic
    if (!empty($vpas)) {
        $hash = substr(sha1($orderId), 0, 8); // Generate a stronger hash
        $seed = hexdec($hash);
        mt_srand($seed);
        $index = mt_rand(0, count($vpas) - 1); // Randomly pick an index

        // Select VPA and QR from the same employee
        $vpa = $vpas[$index]['vpa'];
        $qr_code = $vpas[$index]['qr_code'];
        $emp_id = $vpas[$index]['emp_id'];
    } else {
        $vpa = "No VPAs found.";
        $qr_code = "No QR found.";
    }
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $txn_id = $orderId;
    $utr = $_POST['utr'];

    // Set the current date time in Asia/Kolkata timezone
    date_default_timezone_set('Asia/Kolkata');
    $add_date = date("Y-m-d H:i:s");
    
    $payin_comm = isset($payin_comm) ? $payin_comm : 0.0062; // Set default value if not already defined
    $camt = $amt - ($amt * $payin_comm);

    // Check if txn_id already exists
    $check_sql = "SELECT txn_id FROM vpa_txn WHERE txn_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $txn_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // If txn_id exists, redirect to success.php
        header("Location: success_2.php");
        exit();
    } else {
        // If txn_id does not exist, insert the new record
        $insert_sql = "INSERT INTO vpa_txn (usr_id, mid, emp_id, vpa_id, adddate, amt,commission,pay_bal, txn_id,utr) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ssssssssss", $usr_id, $mid, $emp_id, $vpa, $add_date, $camt,$payin_comm,$amt, $txn_id,$utr);

        if ($stmt->execute()) {
            header("Location: success.php");
            exit();
        } else {
            $message = "Error: " . $conn->error;
        }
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
    <title>VPA Details Submission</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid d-flex justify-content-center align-items-center">
    <div class="card">
         <div class="card-body">
        <div class="card-header text-center">
           <div class="container text-center p-3" style="border: 1px solid #ddd; border-radius: 10px; max-width: 300px; background: #f8f9fa;">
                <!--<h5 class="mb-3">Payment Details</h5>-->
            
                <?php if (!empty($qr_code) && $qr_code !== "No QR found.") { ?>
                    <img src="https://merchant.bharatupi.online/api/employee/<?php echo $qr_code; ?>" alt="QR Code" class="img-fluid rounded" width="150" height="150" />
                    <p class="mt-2">Scan to Pay</p>
                <?php } ?>
            
                <hr>
            
                <?php if (!empty($vpa) && $vpa !== "No VPAs found.") { ?>
                    <h6 class="text-primary">Using VPA ID:</h6>
                    <p class="font-weight-bold"><?php echo $vpa; ?></p>
                <?php } ?>
            
                <small class="text-muted">Pay the amount using the VPA ID or scan the QR code.</small>
            </div>

        </div>
       
            <!-- Form for submitting details -->
            <form method="POST" action="">
                <div class="form-group">
                    <!--<label for="vpa_id" class="form-label">VPA ID:</label>-->
                    <input type="hidden" class="form-control" id="vpa_id" value="<?php echo $vpa; ?>" disabled>
                </div>

                <div class="form-group">
                    <!--<label for="amt" class="form-label">Amount:</label>-->
                    <input type="hidden" class="form-control" id="amt" name="amt" value="<?php echo $amt; ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="txn_id" class="form-label">UTR Number:</label>
                    <input type="text" class="form-control" id="utr" name="utr" placeholder="Enter 12Digit UTR Number" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>

            <!-- Display message if the record was added -->
            <?php if (isset($message)) { ?>
                <div class="alert alert-info mt-3">
                    <?php echo $message; ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
