<?php
include('header.php');
?>

<style>
    input[type="password"] {
        width: 200px; /* Adjust width as needed 
    }

    i.fas {
        cursor: pointer;
        margin-left: 10px;
        color: #007bff; /* Adjust color as needed */
    }
</style>
    
    
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">View Accounts</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">

<?php

$query = "
    SELECT b.usr_id, n.uname, 
           b.account_number,  
           b.beneficiary_name,
           b.ifsc
    FROM beneficiary b
    JOIN newusr n ON b.usr_id = n.id
    ORDER BY b.id DESC
";

$stmt = $con->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Added By</th>
                    <th>Beneficiary Name</th>
                    <th>Account Number</th>
                    <th>IFSC</th>
                    <!--<th>Action</th>-->
                </tr>
            </thead>
            <tbody>
                <?php 
                $serial = 1;
                while ($row = $result->fetch_assoc()) { 
                ?>
                <tr>
                    <td><?= htmlspecialchars($serial++); ?></td>
                    <td><?= htmlspecialchars($row['uname']); ?></td>
                    <td><?= htmlspecialchars($row['beneficiary_name']); ?></td>
                    <td><?= htmlspecialchars($row['account_number']); ?></td>
                    <td><?= htmlspecialchars($row['ifsc']); ?></td>
                    <!--<td>-->
                    <!--    <button class="btn btn-danger btn-sm" onclick="blockAccount('<?= htmlspecialchars($row['account_number']); ?>')">-->
                    <!--        Block-->
                    <!--    </button>-->
                    <!--</td>-->
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function blockAccount(accountNumber) {
    if (confirm("Are you sure you want to block this account?")) {
        alert("Account " + accountNumber + " has been blocked!");
        // Here, you can make an AJAX request to update the database
    }
}
</script>

    


 
  </div>
  
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->



<!-- Footer -->
<?php include'footer.php' ?>
