<?php include 'header.php'; ?>
<?php include 'connection.php'; ?>

<?php
// Validate session
if (!isset($_SESSION['id'])) {
    die("Unauthorized access.");
}

$usr_id = $_SESSION['id'];

// Fetch MID
$resMid = mysqli_query($conn, "SELECT mid FROM newusr WHERE id='$usr_id'");
if (!$resMid || mysqli_num_rows($resMid) == 0) {
    die("MID not found.");
}
$mid = mysqli_fetch_assoc($resMid)['mid'];

// Fetch webhook URL
$resHook = mysqli_query($conn, "SELECT url FROM webhook_url_payout WHERE mid='$mid'");
$webhookUrl = (mysqli_num_rows($resHook) > 0) ? mysqli_fetch_assoc($resHook)['url'] : "";

// Handle add/update
if (isset($_POST['webhook_payout'])) {
    $url = mysqli_real_escape_string($conn, $_POST['url']);

    $exists = mysqli_query($conn, "SELECT id FROM webhook_url_payout WHERE mid='$mid'");
    if (mysqli_num_rows($exists) > 0) {
        $query = "UPDATE webhook_url_payout SET url='$url' WHERE mid='$mid'";
        $msg = "Webhook URL updated successfully!";
    } else {
        $query = "INSERT INTO webhook_url_payout (usr_id, mid, url) VALUES ('$usr_id', '$mid', '$url')";
        $msg = "Webhook URL added successfully!";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('$msg'); window.location='webhhok_url.php';</script>";
        exit;
    } else {
        echo "<script>alert('Database Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="main-panel">
<div class="content-wrapper">

    <!-- WEBHOOK URL CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Webhook Configuration</h4>
        </div>

        <div class="card-body">
            <p class="text-danger font-weight-bold">* Eg. https://yourdomain.com/webhook-endpoint</p>

           <form method="POST">

                <input type="hidden" name="mid" value="<?= $mid ?>">

                <label class="font-weight-bold">Webhook URL for All Payout Events</label>

                <button class="badge badge-info ml-2" type="button" data-toggle="modal" data-target="#exampleModal">
                    <i class="fas fa-info-circle"></i> Guide
                </button>

                <div class="input-group mt-2 mb-3">
                    <input type="url" name="url" class="form-control"
                           value="<?= $webhookUrl ?>"
                           placeholder="https://yourdomain.com/webhook-endpoint"
                           required>
                    <div class="input-group-append">
                        <button class="btn btn-primary" name="webhook_payout">Update</button>
                    </div>
                </div>

            </form>
        </div>
    </div>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-md"> <!-- changed to medium -->
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Webhook Guide & Sample Payload</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <h5 class="text-primary">📘 Webhook Documentation</h5>

                <iframe
                    src="webhook_guide/payin_webook.pdf"
                    style="width: 100%; height: 400px; border: none;">
                </iframe>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>



<!-- WEBHOOK PAYLOAD PREVIEW CARD -->
<div class="row">

    <!-- LEFT SIDE : Webhook Payload Preview -->
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Webhook Payload Preview</h5>
            </div>

            <div class="card-body">

                <p class="text-muted mb-3">
                    This is the exact JSON structure your webhook will receive.
                </p>

                <?php
                // Preparing sample or actual payload preview
                $txn_amount  = $transaction['TXN_amount'] ?? "5000.00";
                $txn_date    = $transaction['TXN_date'] ?? "2025-01-10 14:35:20";
                $txn_id      = $transaction['Txn_ID'] ?? "TXN123456789";
                $txn_status  = $transaction['TXN_Status'] ?? "SUCCESS";
                $txn_utr     = $transaction['UTR'] ?? "HDFC12345XYZ";

                $payload = [
                    "TXN_amount"  => $txn_amount,
                    "TXN_date"    => $txn_date,
                    "Txn_ID"      => $txn_id,
                    "TXN_Status"  => $txn_status,
                    "UTR"         => $txn_utr
                ];
                ?>

                <pre style="
                    background:#f8f8f8;
                    padding:18px;
                    border-radius:8px;
                    border:1px solid #ccc;
                    font-size:15px;
                    line-height:1.5;
                "><?= json_encode($payload, JSON_PRETTY_PRINT); ?></pre>

            </div>
        </div>
    </div>



    <!-- RIGHT SIDE : RAW WEBHOOK CAPTURE CODE -->
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Webhook Raw Data Capture Script</h5>
            </div>

            <div class="card-body">

                <p class="text-muted mb-3">
                    Use this code inside your webhook endpoint to log raw incoming data for debugging.
                </p>

                <pre style="
                    background:#eef7ff;
                    padding:18px;
                    border-radius:8px;
                    border:1px solid #b7d7f5;
                    font-size:14px;
                    line-height:1.6;
                    white-space:pre-wrap;
                "><?php echo htmlspecialchars("
// Set content type for the response
header('Content-Type: application/json');

// Read raw POST data
\$rawData = file_get_contents('php://input');

// Decode JSON body
\$data = json_decode(\$rawData, true);

// Convert array to readable string
\$formattedData = print_r(\$data, true);

// Save raw payload into file
file_put_contents('rawdata.txt', \$formattedData);
"); ?></pre>

            </div>
        </div>
    </div>

</div>



</div>
<?php include 'footer.php'; ?>
