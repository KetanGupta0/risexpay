<?php
include('header.php');
?>

<style>
/* Card styling */
.card {
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}
.table th {
  font-weight: 600;
  font-size: 0.95rem;
  vertical-align: middle;
}
.table td {
  vertical-align: middle;
}

/* Inputs and buttons */
.limit-input, .version-select {
  min-width: 140px;
  border-radius: 10px;
  border: 1px solid #d0d7de;
  padding: 6px 10px;
  transition: all 0.25s ease;
}
.limit-input:focus, .version-select:focus {
  border-color: #007bff;
  box-shadow: 0 0 6px rgba(0,123,255,0.2);
}
.btn {
  border-radius: 10px;
  padding: 6px 16px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
}
.btn-success {
  background: linear-gradient(135deg, #4ade80, #16a34a);
  border: none;
}
.btn-primary {
  background: linear-gradient(135deg, #3b82f6, #1e40af);
  border: none;
}

/* Make input + button stack nicely on mobile */
@media (max-width: 768px) {
  .limit-form, .version-form {
    flex-direction: column !important;
    align-items: stretch !important;
  }
  .limit-input, .version-select {
    width: 100%;
  }
  .btn {
    width: 100%;
  }
  .table thead {
    display: none; /* Hide headers for mobile */
  }
  .table tbody tr {
    display: block;
    margin-bottom: 1.2rem;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    padding: 12px;
  }
  .table tbody td {
    display: flex;
    justify-content: space-between;
    text-align: left;
    padding: 6px 10px;
    font-size: 0.9rem;
  }
  .table tbody td::before {
    content: attr(data-label);
    font-weight: 600;
    color: #6b7280;
  }
}
</style>



<div class="container-fluid">
  <h1 class="h3 mb-4 text-center fw-bold text-dark">User Utils</h1>

  <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
    <div class="card-body p-3 p-md-4">

      <?php
      $query = "SELECT * FROM newusr";
      $stmt = $con->prepare($query);
      $stmt->execute();
      $result = $stmt->get_result();
      ?>

      <div class="table-responsive">
        <table class="table align-middle text-center mb-0">
          <thead class="table-primary text-dark">
            <tr>
              <th>#</th>
              <th>Client Name</th>
              <th>Payout Limit</th>
              
              <th>Update Limit</th>
              <th>Payin Limit</th>
              <th>Update Payin Limit</th>
              <!-- <th>Payout Version</th>
              <th>Update Version</th> -->
              <th>Bulk Pay</th>
              <th>Update Bulk</th>
            </tr>
          </thead>

          <tbody>
            <?php 
            $serial = 1;
            while($row = $result->fetch_assoc()){ ?>
              <tr class="align-middle">
                <td><?= $serial++; ?></td>
                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['uname']); ?></td>

                <td>
                  <span class="badge bg-light text-dark border px-3 py-2">
                    <?= number_format((float)$row['payout_range'], 2); ?>
                  </span>
                </td>
                
                <!-- Update Limit -->
                <td>
                  <form action="#" method="post" class="limit-form d-flex flex-column flex-md-row align-items-center gap-2">
                    <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                    <input type="number" name="limit_set" class="form-control limit-input" placeholder="Enter limit" step="0.01" required>
                    <button type="submit" class="btn btn-success fw-semibold w-100 w-md-auto">Update</button>
                  </form>
                </td>
                
                <td>
                  <span class="badge bg-light text-dark border px-3 py-2">
                    <?= number_format((float)$row['payin_range'], 2); ?>
                  </span>
                </td>
                 <td>
                  <form action="#" method="post" class="limit-form d-flex flex-column flex-md-row align-items-center gap-2">
                    <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                    <input type="number" name="payin_limit_set" class="form-control limit-input" placeholder="Enter limit" step="0.01" required>
                    <button type="submit" class="btn btn-success fw-semibold w-100 w-md-auto">Update</button>
                  </form>
                </td>

                <!-- Current Version -->
                <!-- <td>
                 <span class="badge bg-<?php echo ($row['payout_version'] == 'v2') ? 'info' : 'danger'; ?> fs-6" style="color:white">
                   <?= strtoupper($row['payout_version'] ?? 'N/A'); ?>
                 </span>
                </td> -->

                <!-- Update Version -->
                <!-- <td>
                 <form action="#" method="post" class="version-form d-flex flex-column flex-md-row align-items-center gap-2">
                   <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                   <select name="payout_version" class="form-select version-select" required>
                     <option value="">Select</option>
                     <option value="v1" <?= ($row['payout_version'] == 'v1') ? 'selected' : ''; ?>>V1</option>
                     <option value="v2" <?= ($row['payout_version'] == 'v2') ? 'selected' : ''; ?>>V2</option>
                   </select>
                   <button type="submit" class="btn btn-primary fw-semibold w-100 w-md-auto">Update</button>
                 </form>
                </td> -->
                
                <!-- Bulk Pay (current value) -->
                <td>
                  <span class="badge bg-light text-dark border px-3 py-2">
                    <?= htmlspecialchars($row['bulk_pay'] ?? 'N/A'); ?>
                  </span>
                </td>
                
                <!-- Update Bulk Pay -->
                <td>
                  <form action="#" method="post" class="d-flex flex-column flex-md-row align-items-center gap-2">
                    <input type="hidden" name="usr_id" value="<?= $row['id'] ?>">
                    <select name="bulk_pay" class="form-select version-select" required>
                      <option value="">Select</option>
                      <option value="Yes" <?= ($row['bulk_pay'] === 'Yes') ? 'selected' : ''; ?>>Yes</option>
                      <option value="No" <?= ($row['bulk_pay'] === 'No') ? 'selected' : ''; ?>>No</option>
                    </select>
                    <button type="submit" class="btn btn-primary fw-semibold w-100 w-md-auto">Update</button>
                  </form>
                </td>


              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>

<!-- ✅ Backend Logic -->
<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usr_id = intval($_POST['usr_id']);

  // --- Update payout limit ---
  if (isset($_POST['limit_set'])) {
    $limit_set = floatval($_POST['limit_set']);
    $query = "UPDATE newusr SET payout_range = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('di', $limit_set, $usr_id);
    $stmt->execute();
    echo "<script>alert('Payout limit updated successfully'); window.location='usr_utils.php';</script>";
  }
  
  if (isset($_POST['payin_limit_set'])) {
    $payin_limit_set = floatval($_POST['payin_limit_set']);
    $query = "UPDATE newusr SET payin_range = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('di', $payin_limit_set, $usr_id);
    $stmt->execute();
    echo "<script>alert('Payin limit updated successfully'); window.location='usr_utils.php';</script>";
  }

  // --- Update payout version ---
  if (isset($_POST['payout_version'])) {
    $payout_version = $_POST['payout_version'];
    $query = "UPDATE newusr SET payout_version = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('si', $payout_version, $usr_id);
    $stmt->execute();
    echo "<script>alert('Payout version updated successfully'); window.location='usr_utils.php';</script>";
  }
  
  // --- Update Bulk Pay ---
    if (isset($_POST['bulk_pay'])) {
      $bulk_pay = $_POST['bulk_pay'];
      $query = "UPDATE newusr SET bulk_pay = ? WHERE id = ?";
      $stmt = $con->prepare($query);
      $stmt->bind_param('si', $bulk_pay, $usr_id);
      $stmt->execute();
      echo "<script>alert('Bulk Pay updated successfully'); window.location='usr_utils.php';</script>";
    }


}
?>
