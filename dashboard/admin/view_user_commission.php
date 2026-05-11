<?php include('header.php'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.table-hover tbody tr:hover { background:#f3f6ff !important; }
.badge-flat { background:#0d6efd; }
.badge-percent { background:#198754; }

</style>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-bold text-primary">
     <i class="fa-solid fa-percent"></i> User Commission Rules
  </h3>

  <a href="set_user_commission.php" class="btn btn-primary">
    <i class="fa fa-plus"></i> Add Rule
  </a>
</div>

<!-- 🔍 Search -->
<div class="mb-3">
<input type="text" id="searchInput" class="form-control" placeholder="Search by Username...">
</div>

<div class="card shadow-lg border-0">
<div class="table-responsive" style="max-height:400px; overflow-y:auto;">

<table class="table table-hover align-middle" id="rulesTable">
  <thead class="bg-dark text-white sticky-top">
    <tr>
      <th>#</th>
      <th>User</th>
      <th>Min Amount</th>
      <th>Max Amount</th>
      <th>Type</th>
      <th>Value</th>
      <th>GST %</th>
      <th class="text-center">Actions</th>
    </tr>
  </thead>

  <tbody>
  <?php
  $q = $con->query("SELECT u.uname, r.* 
  FROM user_commission_rules r 
  JOIN newusr u ON u.id=r.usr_id 
  ORDER BY r.usr_id, r.min_amt");

  $count = 1;
  while($r = $q->fetch_assoc()) {
  ?>
  <tr>
    <td><?=$count++?></td> <!-- ✅ row number -->
    <td class="fw-semibold text-primary"><?=$r['uname']?></td>
    <td>₹<?=$r['min_amt']?></td>
    <td><?=($r['max_amt'] ?: '∞')?></td>

    <td>
      <?php if($r['type']=="flat"){ ?>
        <span class="badge badge-flat">Flat</span>
      <?php } else { ?>
        <span class="badge badge-percent">Percent</span>
      <?php } ?>
    </td>

    <td><?=$r['value']?><?=$r['type']=="percent"?"%":"₹"?></td>
    <td><?=$r['gst_percent']?>%</td>

    <td class="text-center">
      <button class="btn btn-sm btn-outline-warning editBtn"
        data-id="<?=$r['id']?>">
        <i class="fa fa-edit"></i>
      </button>

      <a href="delete_commission_rule.php?id=<?=$r['id']?>" 
         onclick="return confirm('Delete rule?')" 
         class="btn btn-sm btn-outline-danger">
        <i class="fa fa-trash"></i>
      </a>
    </td>
  </tr>
  <?php } ?>
  </tbody>
</table>

</div>
</div>
</div>

<script>
// 🔍 Live Search by Username
document.getElementById("searchInput").addEventListener("keyup", function() {
  var value = this.value.toLowerCase();
  var rows = document.querySelectorAll("#rulesTable tbody tr");

  rows.forEach(function(row) {
      var name = row.cells[1].innerText.toLowerCase();
      row.style.display = name.includes(value) ? "" : "none";
  });
});
</script>

<?php include('footer.php'); ?>



<!-- === Bulletproof Edit Modal (place OUTSIDE table/loops) === -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Commission Rule</h5>
        <!-- a) Bootstrap dismiss -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <!-- b) Fallback close (if a) fails) -->
        <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-none" id="fallbackX">X</button>
      </div>

      <form id="editForm" onsubmit="return false;">
        <div class="modal-body">
          <input type="hidden" name="id" id="rule_id">

          <label class="form-label">Min Amount</label>
          <input type="number" step="0.01" name="min_amt" id="min_amt" class="form-control mb-2">

          <label class="form-label">Max Amount</label>
          <input type="number" step="0.01" name="max_amt" id="max_amt" class="form-control mb-2">

          <label class="form-label">Type</label>
          <select name="type" id="type" class="form-control mb-2">
            <option value="flat">Flat</option>
            <option value="percent">Percent</option>
          </select>

          <label class="form-label">Value</label>
          <input type="number" step="0.01" name="value" id="value" class="form-control mb-2">

          <label class="form-label">GST %</label>
          <input type="number" step="0.01" name="gst" id="gst" class="form-control mb-2">
        </div>

        <div class="modal-footer">
          <!-- a) Bootstrap dismiss -->
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <!-- b) Fallback close -->
          <button type="button" class="btn btn-outline-secondary d-none" id="fallbackClose">Force Close</button>

          <button type="submit" class="btn btn-success" id="saveBtn">Save Changes</button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- === Scripts (ensure only ONE bootstrap bundle on the whole page) === -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // If your header already loads bootstrap.bundle, don't include again.
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ---------- OPEN MODAL ----------
$(document).on("click", ".editBtn", function () {
  const id = $(this).data("id");

  $.post("fetch_commission_rule.php", { id }, function (data) {
    let r;
    try { r = JSON.parse(data); } catch(e){ console.error('Bad JSON from fetch_commission_rule.php', data); return; }

    $("#rule_id").val(r.id);
    $("#min_amt").val(r.min_amt);
    $("#max_amt").val(r.max_amt);
    $("#type").val(r.type);
    $("#value").val(r.value);
    $("#gst").val(r.gst_percent);

    // Try Bootstrap open
    try {
      const modal = new bootstrap.Modal(document.getElementById('editModal'));
      modal.show();
    } catch (e) {
      console.warn('Bootstrap modal open failed, falling back', e);
      // Fallback open (vanilla)
      forceOpenModal();
    }
  });
});

// ---------- SAVE ----------
$("#editForm").on("submit", function(e){
  e.preventDefault();
  $.post("update_commission_rule.php", $(this).serialize(), function(resp){
    // Close after save (try bootstrap, else fallback)
    closeEditModal(); 
    alert("Updated Successfully!");
    location.reload();
  });
});

// ---------- CLOSE HELPERS ----------
function closeEditModal() {
  const el = document.getElementById('editModal');

  // Try Bootstrap instance
  try {
    let inst = bootstrap.Modal.getInstance(el);
    if (!inst) inst = new bootstrap.Modal(el);
    inst.hide();
    // also ensure cleanup (some themes leave backdrops)
    setTimeout(forceCloseModal, 150);
  } catch (e) {
    console.warn('Bootstrap hide failed, forcing close', e);
    forceCloseModal();
  }
}

// Force-close if Bootstrap is broken or conflicts exist
function forceCloseModal() {
  const el = document.getElementById('editModal');
  el.classList.remove('show');
  el.setAttribute('aria-hidden', 'true');
  el.style.display = 'none';
  document.body.classList.remove('modal-open');
  document.body.style.removeProperty('padding-right');

  // remove any leftover backdrops
  document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
}

// Force-open (in case bootstrap show fails)
function forceOpenModal() {
  const el = document.getElementById('editModal');
  el.style.display = 'block';
  el.removeAttribute('aria-hidden');
  el.classList.add('show');
  document.body.classList.add('modal-open');

  // add a backdrop manually
  if (!document.querySelector('.modal-backdrop')) {
    const bd = document.createElement('div');
    bd.className = 'modal-backdrop fade show';
    document.body.appendChild(bd);
  }
}

// Expose fallback buttons (only if needed)
document.getElementById('fallbackX').addEventListener('click', closeEditModal);
document.getElementById('fallbackClose').addEventListener('click', closeEditModal);

// ---------- DIAGNOSTICS ----------
(function diag(){
  // 1) Ensure unique modal ID & not duplicated in DOM
  const ids = [...document.querySelectorAll('#editModal')];
  if (ids.length > 1) console.error('Duplicate #editModal found. Keep a single modal outside loops.');

  // 2) Check Bootstrap availability
  if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
    console.warn('Bootstrap JS not loaded or conflicted. Fallback close/open will be used.');
    // reveal fallback buttons to the user if bootstrap is missing
    document.getElementById('fallbackX').classList.remove('d-none');
    document.getElementById('fallbackClose').classList.remove('d-none');
  }
})();
</script>
