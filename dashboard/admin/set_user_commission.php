<?php
include('header.php');
?>
<!-- Begin Page Content -->
<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800 text-center">Set usr Commision</h1>
  


        <form action="" method="post" class="p-3 border rounded">
        
        <div class="form-group mb-2">
        <label>Select User</label>
        <select name="usr_id" class="form-control" required>
        <option value="">Choose User</option>
        
        <?php
        $u = $con->query("SELECT id, uname FROM newusr");
        while($row = $u->fetch_assoc()){
            echo "<option value='{$row['id']}'>{$row['uname']} (ID:{$row['id']})</option>";
        }
        ?>
        </select>
        </div>
        
        <div class="row mb-2">
        <div class="col"><input type="number" step="0.01" name="min_amt" class="form-control" placeholder="Min Amount" required></div>
        <div class="col"><input type="number" step="0.01" name="max_amt" class="form-control" placeholder="Max Amount (or leave blank)" ></div>
        </div>
        
        <div class="row mb-2">
        <div class="col">
        <select name="type" class="form-control" required>
        <option value="flat">Flat</option>
        <option value="percent">Percent</option>
        </select>
        </div>
        
        <div class="col">
        <input type="number" step="0.01" name="value" class="form-control" placeholder="Value" required>
        </div>
        
        <div class="col">
        <input type="number" step="0.01" name="gst" class="form-control" placeholder="GST %" value="18">
        </div>
        </div>
        
        <button class="btn btn-primary mt-2" name="save">Save Rule</button>
        <a href="view_user_commission.php" class="btn btn-danger">Back</a>
        </form>



  
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<!-- Footer -->
<?php include'footer.php' ?>


<?php
if(isset($_POST['save'])){

$usr_id = $_POST['usr_id'];
$min = $_POST['min_amt'];
$max = $_POST['max_amt'] ?: NULL;
$type = $_POST['type'];
$value = $_POST['value'];
$gst = $_POST['gst'];

$sql = "INSERT INTO user_commission_rules 
(usr_id, min_amt, max_amt, type, value, gst_percent) 
VALUES (?,?,?,?,?,?)";

$stmt = $con->prepare($sql);
$stmt->bind_param("iddsdd", $usr_id, $min, $max, $type, $value, $gst);
$stmt->execute();

echo "<script>alert('Commission rule added!');window.location='view_user_commission.php';</script>";
}

?>
