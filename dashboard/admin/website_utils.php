<?php
include('header.php');
?>

<?php
include 'connection.php';

// Handle upload
$uploadDir = 'uploads/logos/';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['logo'])) {
    $companyName = trim($_POST['company_name']);

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = $_FILES['logo']['name'];
    $fileTmpName = $_FILES['logo']['tmp_name'];
    $fileError = $_FILES['logo']['error'];

    if ($fileError === UPLOAD_ERR_OK) {
        // generate unique name
        $uniqueFileName = uniqid('logo_', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
        $filePath = $uploadDir . $uniqueFileName;

        if (move_uploaded_file($fileTmpName, $filePath)) {
            $query = "INSERT INTO logo_usrpanel (logo_name, company_name) VALUES (?, ?)";
            $stmt = $con->prepare($query);
            $stmt->bind_param('ss', $uniqueFileName, $companyName);
            $stmt->execute();

            echo '<script>alert("File uploaded successfully!"); window.location.href = "website_utils.php";</script>';
        } else {
            echo '<script>alert("Failed to upload file!"); window.location.href = "website_utils.php";</script>';
        }
    } else {
        echo 'Error uploading the file: ' . $fileError;
    }
}

// Fetch latest entry
$sql = "SELECT logo_name, company_name FROM logo_usrpanel ORDER BY id DESC LIMIT 1";
$result = $con->query($sql);
$row = $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
?>

<!-- Begin Page Content -->
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Website Utilities</h1>

  <div class="row">
    <div class="col-lg-6">
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
          <h6 class="m-0 font-weight-bold">Upload Website Logo & Company Name</h6>
        </div>
        <div class="card-body">
          <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <label for="company_name">Company Name</label>
              <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" required>
            </div>
            <div class="form-group">
              <label for="logo">Upload Logo</label>
              <input type="file" class="form-control-file" id="logo" name="logo" required>
            </div>
            <button type="submit" class="btn btn-success btn-block">Upload</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow mb-4">
        <div class="card-header py-3 bg-secondary text-white">
          <h6 class="m-0 font-weight-bold">Current Preview</h6>
        </div>
        <div class="card-body text-center">
          <?php if ($row): ?>
            <h5 class="mb-3"><?= htmlspecialchars($row['company_name']) ?></h5>
            <img src="uploads/logos/<?= htmlspecialchars($row['logo_name']) ?>" width="150" class="img-thumbnail" alt="Brand Logo">
          <?php else: ?>
            <p>No logo uploaded yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>





      </div>
      <!-- End of Main Content -->

  <?php include('footer.php') ?>
  





