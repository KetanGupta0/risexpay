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
  <h1 class="h3 mb-2 text-gray-800 text-center">View Website Leads</h1>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        
          <?php
              $sql=mysqli_query($con,"select * from website_lead");
              $count=mysqli_num_rows($sql);
              $a=$count;
              ?>
              
              
 <div class="row">
  <div class="col-md-6 text-left">
        <!--<h6 class="m-0 font-weight-bold text-primary">-->
        <!--        <a href="#" data-toggle="modal" data-target="#addUserModal">-->
        <!--            <i class="fas fa-user-plus"></i> Add New User-->
        <!--        </a>-->
        <!--    </h6>-->
  </div>
  <div class="col-md-6 text-right">
     <h6 class="m-0 font-weight-bold text-info">Total Leads: <?= $a; ?></h6>
  </div>
</div>

    </div>
    


 

    <?php
    $query = "SELECT * from website_lead ORDER BY createdat desc";
    $stmt=$con->prepare($query);
    $stmt->execute();
    $result=$stmt->get_result();
    ?>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          
          <thead>
            <tr>
              <th>#</th>
              <th>CreatedAt</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Message</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $serial = 1;
            while($row=$result->fetch_assoc()){ 
                $leadId = $row['id'];

                // Generate the link
                $link = "update_view_and_redirect.php?id=" . urlencode($leadId);
            
            ?>
            <tr>

              <td><?= $serial++; ?></td>
              <td><?= $row['createdat']; ?></td>
              <td><?= $row['name']; ?></td>
              <td><?= $row['email']; ?></td>
              <td><?= $row['phone']; ?></td>
             <td> <a class="badge badge-info" href="<?= $link; ?>">
                <i class="fas fa-info-circle"></i>
              </a></td>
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



<!-- Footer -->
<?php include'footer.php' ?>