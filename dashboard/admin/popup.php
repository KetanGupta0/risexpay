<?php
include('header.php');
?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4">Popup</h1>
                   <a href="viewpopup.php">View Popup</a>    
                       <div class="main" >

         


 <center>  <form action="popup.php" method="post" class="form-box" style="margin-top: 20px;"  enctype="multipart/form-data">

   

         
    
            <div class="form-group">
           <div class="col-lg-8">
            <input type="tel" name="notice"  class="form-control"  placeholder="Enter Notices">
            </div>
          </div>

           <div class="form-group">
   <div class="col-lg-8">
  
    <input type="file"  class="form-control img-thumbnail" name="ereceipt"  id="email">
     </div>
  </div>

         


       <input type="submit" name="add" value="Submit" class="btn btn-default btn-primary">

        </form></center>     
    </div>

                      
                     
                    </div>
                </main>

                 <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; Your Website 2019</span>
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
        
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>

<?php

include 'connection.php';

if(isset($_POST['add'])){

 
    $amt=$_POST['notice'];
  

      $thumbnail=$_FILES['ereceipt']['name'];
    $tmp_thumbnail=$_FILES['ereceipt']['tmp_name'];

  move_uploaded_file($tmp_thumbnail, "upload/$thumbnail");
 
    


    $query = "INSERT INTO popup(txt,image)VALUES(?,?)";

    $stmt=$con->prepare($query);
    $stmt->bind_param("ss",$amt,$thumbnail);
    $stmt->execute();

   echo "<script> alert('Added'); </script>";
    echo '<script>window.location="viewpopup.php"</script>';
   
}

?>
