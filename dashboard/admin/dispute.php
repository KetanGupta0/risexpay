<?php
include('header.php');
?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800 text-center">Dispute List</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            
            <?php
            $sql=mysqli_query($con,"select * from newusr");
            $count=mysqli_num_rows($sql);
            $a=$count;
            ?>
            
            
        </div>
        
        <?php
        $query = "SELECT * FROM dispute_transaction ORDER BY inert_date DESC";
        $stmt=$con->prepare($query);
        $stmt->execute();
        $result=$stmt->get_result();
        ?>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    
                    <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Add Date</th>
                            <th>Client Name</th>
                            <th>Reciver Name</th>
                            <th>txn_date</th>
                            <th>txn_id</th>
                            <th>utr</th>
                            <th>amount</th>
                            <th>Status</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $serial = 1;
                        while($row=$result->fetch_assoc()){
                        
                        $status = $row['status'];
                        $usr_id = $row['usr_id'];
                        $amt = $row['amt'];
                        $buttonText = $status === 'active' ? 'Activate' : 'Deactivate';
                        $buttonClass = $status === 'active' ? 'badge-success' : 'badge-danger';
                        $isPending = $status === 'Pending';
                        
                        ?>
                        <tr>
                            <td><?= $serial++; ?></td>
                            <td><?= $row['inert_date']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['rcv_name']; ?></td>
                            <td><?= $row['txn_date']; ?></td>
                            <td><?= $row['txn_id']; ?></td>
                            <td><?= $row['utr']; ?></td>
                            <td><?= $row['amt']; ?></td>
                           <td>
                            <?php if ($status == 'reject'): ?>
                                <button type="button" class="badge <?= $buttonClass ?>" disabled>Reject</button>
                            <?php elseif ($status == 'money refunded'): ?>
                            
                                <button type="button" class="badge badge-success" disabled>Accept</button>
                            <?php else: ?>
                                <button type="button" class="badge <?= $buttonClass ?>" data-toggle="modal" data-target="#modal<?= $serial ?>" <?= $isPending ? '' : 'disabled' ?>><?= $status; ?></button>
                            <?php endif; ?>
                        </td>

                        </tr>
                        <!-- Modal -->
                        <div class="modal fade" id="modal<?= $serial ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Transaction Status</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to update the status?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <form method="post" action="update_status_dispute.php">
                                            <input type="hidden" name="usr_id" value="<?= $usr_id ?>">
                                            <input type="hidden" name="amount" value="<?= $amt ?>">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="status" value="accept" class="btn btn-success">Accept</button>
                                            <button type="submit" name="status" value="reject" class="btn btn-danger">Reject</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<!-- Footer -->
<?php include'footer.php' ?>