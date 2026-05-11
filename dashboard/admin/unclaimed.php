<?php
include('header.php');
?>

<style>
        .table-responsive {
            height: 450px;
            overflow-y: auto;
        }

        .thead-light {
            position: sticky;
            top: 0; /* Stick to the top */
            z-index: 8;
            background-color: #f8f9fa;
        }

        /* Make the table scroll horizontally on small screens */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            white-space: nowrap; /* Prevent text from wrapping */
        }
    </style>

<?php
// Assuming you have a database connection established
include'connection.php';



// Fetch all id and email from newusr table
$sql = "SELECT id, email,uname FROM newusr";
$result = $con->query($sql);

?>


<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-4 text-gray-800">Unclaimed_money From SABPAISA</h1>
  <div class="element">
  <form method="post" action="" class="form-inline">
    <div class="form-group mb-2">
        <label for="emailSelect" class="mr-2">Select User Email:</label>
        <select name="user_id" id="emailSelect" class="form-control">
            <option>Select email id</option>
            <?php
            // Check if the form was submitted and a user_id was selected
            $selected_user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    $selected = ($row["id"] == $selected_user_id) ? 'selected' : '';
                    echo '<option value="' . $row["id"] . '" ' . $selected . '>' . $row["email"] . ' ('.$row["uname"].')</option>';
                }
            } else {
                echo '<option value="">No users found</option>';
            }
            ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary mb-2 ml-2">Submit</button>
</form>

  </div>
</div>



<?php
include 'connection.php';

date_default_timezone_set('Asia/Kolkata');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the selected user ID from the POST request
    $user_id = $_POST["user_id"];

    $query = mysqli_query($con, "SELECT mid FROM newusr WHERE id='$user_id'");
    $mid = null;
    if ($row = mysqli_fetch_assoc($query)) {
        $mid = $row['mid'];
    }

    // SQL query to sum the amount grouped by date only where usr_id = $user_id and claim = 0
    $query = "SELECT DATE(txn_date) AS txn_date, SUM(amt) AS total_amount 
              FROM sabpaisa 
              WHERE usr_id = ? or mid=? AND claim = 0 AND status = 'SUCCESS'
              GROUP BY DATE(txn_date) 
              ORDER BY DATE(txn_date)";

    // Prepare the statement to prevent SQL injection
    if ($stmt = $con->prepare($query)) {
        // Bind the parameters
        $stmt->bind_param("is", $user_id,$mid);

        // Execute the query
        $stmt->execute();

        // Bind the result
        $stmt->bind_result($txn_date, $total_amount);

        // Fetch the results and display them with Bootstrap styling
        echo '<div class="container-fluid table-responsive mt-4">';
        echo '<table class="table table-bordered table-hover table-striped rounded shadow-lg">';
        echo '<thead class="thead-light">
                <tr>
                    <th>Date</th>
                    <th>Total Claim Amount</th>
                    <th>Action</th>
                    <th>Breakup</th>
                </tr>
              </thead>';
        echo '<tbody>';
        while ($stmt->fetch()) {
            // Create a form for each row to handle the update action
            echo "<tr>
                    <td>" . htmlspecialchars($txn_date) . "</td>
                    <td>" . htmlspecialchars($total_amount) . "</td>
                    <td>
                        <form action='update_claim.php' method='post'>
                            <input type='hidden' name='txn_date' value='" . htmlspecialchars($txn_date) . "'>
                            <input type='hidden' name='total_amount' value='" . htmlspecialchars($total_amount) . "'>
                            <input type='hidden' name='user_id' value='" . htmlspecialchars($user_id) . "'>
                            <button type='submit' class='btn btn-primary'>Claim</button>
                        </form>
                    </td>
                    <td>
                        <button type='button' class='btn btn-info' data-toggle='modal' data-target='#breakupModal' 
                                data-userid='" . htmlspecialchars($user_id) . "' 
                                data-txndate='" . htmlspecialchars($txn_date) . "'>Breakup</button>
                    </td>
                  </tr>";
        }
        echo '</tbody>';
        echo '</table>';
        echo '</div>';

        // Close the statement
        $stmt->close();
    } else {
        echo "Error: " . $con->error;
    }
}
?>



<!-- Breakup Modal -->
<div class="modal fade" id="breakupModal" tabindex="-1" role="dialog" aria-labelledby="breakupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="breakupModalLabel">Transaction Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!--<p>User ID: <span id="userIdDisplay"></span></p>-->
        <!--<p>Date: <span id="txnDateDisplay"></span></p>-->
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped rounded shadow-lg">
            <thead class="thead-light">
              <tr>
                <th>Date</th>
                <th>Amount</th>
                <th>Pay Mode</th>
                <th>SABPaisa Txn ID</th>
                <th>Bank Txn ID</th>
              </tr>
            </thead>
            <tbody id="transactionTableBody">
              <!-- Rows will be added here by JavaScript -->
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  $('#breakupModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var userId = button.data('userid') // Extract info from data-* attributes
    var txnDate = button.data('txndate') // Extract info from data-* attributes

    var modal = $(this)
    modal.find('#userIdDisplay').text(userId)
    modal.find('#txnDateDisplay').text(txnDate)

    // Fetch transaction details via AJAX
    $.ajax({
      url: 'fetch_transactions.php', // The PHP file that will fetch transactions
      type: 'POST',
      data: {
        user_id: userId,
        txn_date: txnDate
      },
      success: function(response) {
        var tableBody = modal.find('#transactionTableBody');
        tableBody.empty(); // Clear existing rows

        var transactions = JSON.parse(response);
        transactions.forEach(function(transaction) {
          tableBody.append(
            `<tr>
               <td>${transaction.txn_date}</td>
               <td>${transaction.amt}</td>
               <td>${transaction.pay_mode}</td>
               <td>${transaction.sabpaisa_txnid}</td>
               <td>${transaction.bank_txnid}</td>
             </tr>`
          );
        });
      },
      error: function() {
        alert('Failed to fetch transaction details.');
      }
    });
  });
});
</script>








</div>
<?php include('footer.php') ?>