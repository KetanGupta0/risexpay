<?php
include('connection.php');
date_default_timezone_set('Asia/Kolkata');

$user_id = $_POST['user_id'];
$creditaccount = $_POST['creditaccount'];

$query = "SELECT * FROM  admin_account_txn WHERE usr_id = ? AND accno = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $user_id, $creditaccount);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered" style="max-height: 300px; overflow-y: auto;">';
    echo '<thead><tr><th>#</th>
                     <th>Transfer Date</th>
                     <th>Amount</th>
                     <th>Senderacc</th>
                     <th>TXN_ID</th>
                     <th>Status</th>
                     
             </tr></thead>';
    echo '<tbody>';

    $serial = 1;
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $serial++ . '</td>';
        echo '<td>' . (new DateTime($row['date_at']))->format('Y-m-d H:i:s') . '</td>';
        echo '<td>' . htmlspecialchars(number_format($row['amt'], 2)) . '</td>';
        echo '<td>' . htmlspecialchars($creditaccount) . '</td>';
         echo '<td>' . htmlspecialchars($row['txnid']) . '</td>';
     
        $status = htmlspecialchars($row['status']); // Sanitize the status value
        $badgeClass = '';
        
        switch (strtolower($status)) {
            case 'success':
                $badgeClass = 'badge badge-success'; // Green badge for success
                break;
            case 'pending':
                $badgeClass = 'badge badge-warning'; // Yellow badge for pending
                break;
            case 'failed':
                $badgeClass = 'badge badge-danger'; // Red badge for failed
                break;
            default:
                $badgeClass = 'badge badge-secondary'; // Grey badge for unknown or other statuses
                break;
        }
        
        echo '<td><span class="' . $badgeClass . '">' . $status . '</span></td>';


    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    echo '<p>No records found for this credit account.</p>';
}

$stmt->close();
?>