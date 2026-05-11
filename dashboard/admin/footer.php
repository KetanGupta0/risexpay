<footer class="sticky-footer bg-white">
<div class="container my-auto">
  <div class="copyright text-center my-auto">
       <?php

        // Fetch the latest company name
        $sql = "SELECT company_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
        $result = $con->query($sql);
        $row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
        
        $companyName = $row ? htmlspecialchars($row['company_name']) : 'Your Company';
        ?>
        
    <span>Copyright &copy; <?= $companyName ?>  <?php echo date('Y'); ?> <?php echo date('F'); ?></span>
  </div>
</div>
</footer>
<!-- End of Footer -->
</div>
<!-- End of Content Wrapper -->
</div>
<!-- End of Page Wrapper -->
<!-- Scroll to Top Button-->
</a>

<!-- Bootstrap core JavaScript-->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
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