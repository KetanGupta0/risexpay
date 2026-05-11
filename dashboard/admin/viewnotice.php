<?php
include('header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Notice</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
            <a href="#" data-toggle="modal" data-target="#sendNoticeModal">
                <i class="fas fa-envelope"></i> Send Notice
            </a>
            </h6>
        </div>
        <?php
        $query="SELECT * FROM notice";
        $stmt=$con->prepare($query);
        $stmt->execute();
        $result=$stmt->get_result();
        ?>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    
                    <thead>
                        <tr>
                            <th>Notice</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=$result->fetch_assoc()){ ?>
                        <tr>
                            
                            
                            <td><?= $row['notice']; ?></td>
                           <td>
                            <a href="#" class="badge badge-danger p2" style="padding: 10px" data-toggle="modal" data-target="#deleteModal" data-id="<?= $row['id'] ?>">
                                Delete
                            </a>
                        </td>

                        </tr>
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

<?php include('footer.php') ?>


<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            Are you sure you want to delete this Notice?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <a href="#" class="btn btn-danger" id="confirmDelete">Delete</a>
        </div>
    </div>
</div>
</div>
<script>
$('#deleteModal').on('show.bs.modal', function (event) {
var button = $(event.relatedTarget); // Button that triggered the modal
var id = button.data('id'); // Extract info from data-* attributes
var modal = $(this);
var confirmDeleteButton = modal.find('#confirmDelete');
confirmDeleteButton.attr('href', 'deletenotice.php?delete=' + id);
});
</script>




<!-- Modal for Add notice -->
<div class="modal fade" id="sendNoticeModal" tabindex="-1" role="dialog" aria-labelledby="sendNoticeModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="sendNoticeModalLabel">Send Notice</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" method="post" class="form-box" style="margin-top: 20px;">
                <div class="form-group">
                    <input class="form-control" type="text" name="name" placeholder="Enter Notice" required>
                </div>
                <div class="modal-footer">
                    <input type="submit" name="add" value="Submit" class="btn btn-default btn-primary">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                
            </form>
        </div>
    </div>
</div>
</div>

<?php
include 'connection.php';
if(isset($_POST['add'])){
$name = $_POST['name'];
$query = "INSERT INTO notice(notice) VALUES(?)";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $name);
$stmt->execute();
echo "<script>alert('Added');</script>";
echo '<script>window.location="viewnotice.php"</script>';
}
?>