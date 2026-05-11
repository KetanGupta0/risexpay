<?php
include('header.php');
?>


        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">All Notice</h1>
         <a href="popup.php">Send Popup</a>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
          
            </div>

               <?php

    $query="SELECT * FROM popup";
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
        <th>Image</th>
       
        <th>Action</th>

       
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                   <th>Notice</th>
        <th>Image</th>
       
        <th>Action</th>
                    </tr>
                  </tfoot>
                  <tbody>
                     <?php while($row=$result->fetch_assoc()){ ?>
      <tr>
    
      
        <td><?= $row['txt']; ?></td>

<td><a href="upload/<?php echo $row['image']; ?>"> <img src="upload/<?php echo $row['image']; ?>" width="150" height="150" /> </a></td>

<td>
   
    <a href="deletepopup.php?delete=<?= $row['id'] ?>" class="badge badge-danger p2" style="background-color: red;padding: 15px;font-size:20px;color: white ">Delete</a>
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

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
               <span>Copyright &copy; SMFL website</span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>

</body>

</html>
