<?php include 'header.php'; ?>

<div class="main-panel">
  <div class="content-wrapper">
     <div class="card">
         
           <div class="card-header">Bulk Payout</div>
           
 <?php
     include('connection.php');
    // Assuming you have a database connection established
    $user_id = $_SESSION['id']; // Or wherever you store the user ID
    
    $query = "SELECT bulk_pay FROM newusr WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($bulk_pay);
    $stmt->fetch();
    $stmt->close();
    ?>
    
    <?php if ($bulk_pay == 'No'): ?>
    
             <div class="mt-2 p-2">Not subscribed this product</div>
    
      <?php elseif ($bulk_pay == 'Yes'): ?>
<?php
session_start();
$user_id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;

// Calculate user balance (your existing query)
$query_pay_link = "
    SELECT 
        newusr.id, newusr.uname,
        (
            COALESCE(am.total_amt,0) + COALESCE(sp.amt,0) + COALESCE(aat.amt,0) +
            COALESCE(bp.amount,0) + COALESCE(lw.amount,0)
        ) - (
            COALESCE(dm.total_amt,0) + COALESCE(ms.amount,0) +
            COALESCE(tp.amt,0) + COALESCE(vf.amt,0)+
            COALESCE(anv.amt,0)
        ) AS final_amount
    FROM newusr
    LEFT JOIN (SELECT usr_id,SUM(total_amt) AS total_amt FROM add_money GROUP BY usr_id) am ON newusr.id = am.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM sabpaisa WHERE claim=1 AND status='SUCCESS' GROUP BY usr_id) sp ON newusr.id = sp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM admin_account_txn WHERE status='SUCCESS' GROUP BY usr_id) aat ON newusr.id = aat.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) AS amount FROM bharatpayments WHERE status='SUCCESS' AND settlement=1 GROUP BY usr_id) bp ON newusr.id = bp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(total_amt) AS total_amt FROM deduct_money GROUP BY usr_id) dm ON newusr.id = dm.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) AS amount FROM manual_settle_acn_txn WHERE status IN ('SUCCESS','Processing') GROUP BY usr_id) ms ON newusr.id = ms.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM tpipay WHERE status='success' GROUP BY usr_id) tp ON newusr.id = tp.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM anv_payout WHERE status='success' GROUP BY usr_id) anv ON newusr.id = anv.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amt) AS amt FROM verification GROUP BY usr_id) vf ON newusr.id = vf.usr_id
    LEFT JOIN (SELECT usr_id,SUM(amount) AS amount FROM load_wallet WHERE status='SUCCESS' GROUP BY usr_id) lw ON newusr.id = lw.usr_id
    WHERE newusr.id = ?
    GROUP BY newusr.id;
";

$stmt = $conn->prepare($query_pay_link);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$total_balance = isset($result['final_amount']) ? (float)$result['final_amount'] : 0.0;
?>

<style>
/* Layout */

/* Table responsive */
.table-responsive { overflow:auto; border-radius:8px; background:#fff; padding:.5rem; box-shadow:0 1px 4px rgba(0,0,0,0.03); }
#dataTables thead th, #processTable thead th { white-space:nowrap; }

/* Buttons */
.delete-row { color:#fff; background:#dc3545; border:0; padding:.25rem .6rem; border-radius:6px; font-size:.85rem; }
.small-btn { padding:.4rem .65rem; font-size:.9rem; }

/* Overlay */
.overlay { position:fixed; inset:0; background:rgba(0,0,0,0.45); display:none; justify-content:center; align-items:center; z-index:1100; }

/* Modal improvements */
.modal-body.scrollable { max-height:60vh; overflow-y:auto; padding:1rem; }
#processTable td, #processTable th { vertical-align:middle; font-size:14px; }

/* Summary failed txn table */
#failedTxnsContainer table td { font-size:14px; }

/* Responsive tweaks */
@media (max-width:768px) {
  .page-header { flex-direction:column; align-items:flex-start; }
  .balance-card { width:100%; }
  .controls { width:100%; justify-content:flex-start; }
  .modal-body.scrollable { max-height:55vh; }
}
.fixed-height {
    max-height: 350px;
    overflow-y: auto;
}
#dataTables thead th {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 5;
}
.modal-dialog {
    max-width: 95%;
}
.modal-body {
    max-height: 65vh;
    overflow-y: auto;
}

/* Process table: make header sticky while body scrolls */
.process-table-wrap {
    max-height: 45vh;
    overflow-y: auto;
}
#processTable thead th {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 6;
}
</style>


           
        <div class="mt-2 p-2">Available Balance: ₹<?php echo number_format($total_balance, 2); ?></div>

   
      <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col-md-6 mb-2">
                <input type="file" id="fileInput" class="form-control" accept=".csv">
            </div>
            <div class="col-md-6 text-md-end controls">
                <button class="btn btn-primary small-btn" id="uploadButton"><i class="fas fa-upload me-1"></i> Upload File</button>
                <button class="btn btn-outline-success small-btn" id="downloadSample"><i class="fas fa-file-excel me-1"></i> Download Format</button>
                <button class="btn btn-outline-secondary small-btn" id="clearTable"><i class="fas fa-trash-alt me-1"></i> Clear</button>
            </div>
        </div>

        <div class="table-responsive fixed-height">
          <table class="table table-hover table-bordered mt-2 mb-0" id="dataTables">
              <thead class="table-light">
                  <tr>
                      <th>Name</th>
                      <th>Account Number</th>
                      <th>IFSC</th>
                      <th>Mobile Number</th>
                      <th>Amount</th>
                      <th style="min-width:90px;">Action</th>
                  </tr>
              </thead>
              <tbody></tbody>
          </table>
        </div>

        <div class="text-end mt-3">
            <button class="btn btn-success px-4 py-2" id="showDataButton">
                <i class="fas fa-paper-plane me-1"></i> Process Transactions
            </button>
        </div>

      </div>
    </div>

  </div>


<!-- Process Modal (confirmation -> start -> processing -> summary) -->
<div class="modal fade" id="processModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-semibold"><i class="fas fa-bolt me-2"></i> Bulk Transaction Processing</h5>
        <!--<button type="button" class="btn-close btn-close-white" id="modalTopClose" aria-label="Close"></button>-->
      </div>

      <div class="modal-body">
        <!-- Confirmation screen (shown first) -->
        <div id="confirmContainer">
          <div class="mb-3">
            <p class="mb-2"><strong>Are you sure you want to process these transactions?</strong></p>
            <p class="mb-1">Before clicking <strong>Start</strong> — please check your internet connection. Do not navigate away while processing is in progress.</p>
            <ul>
              <li>Total transactions: <span id="confirmTotal">0</span></li>
              <li>Total Amount: ₹<span id="confirmTotalAmount">0.00</span></li>
              <li>Available Balance: ₹<?php echo number_format($total_balance, 2); ?></li>
              <li>Note: Each transaction must be at least ₹100 otherwise it will fail.</li>
            </ul>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-outline-secondary" id="confirmCancel">Cancel</button>
            <button class="btn btn-success" id="confirmStart"><i class="fas fa-play me-1"></i> Start</button>
          </div>
        </div>

        <!-- Processing area (hidden until Start) -->
        <div id="processingContainer" style="display:none;">
          <div class="process-table-wrap">
            <table class="table table-sm align-middle text-center" id="processTable">
              <thead class="table-light">
                <tr>
                  <th>Sl. No</th>
                  <th>Account No.</th>
                  <th>IFSC</th>
                  <th>Mobile</th>
                  <th>Amount (₹)</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="mt-3">
            <div class="text-center">
              <p class="mb-1">Progress: <span id="progressText">0%</span></p>
              <p class="mb-0">✅ Success: <span class="fw-bold text-success" id="successCount">0</span> |
               ❌ Failed: <span class="fw-bold text-danger" id="failCount">0</span></p>
            </div>
          </div>
        </div>

        <!-- Final summary -->
        <div id="summaryContainer" class="mt-4" style="display:none;">
          <div class="text-center">
            <i class="fas fa-check-circle text-success fs-2 mb-2"></i>
            <h5 class="fw-bold">Processing Complete</h5>
            <p>✅ Success: <span class="fw-bold text-success" id="finalSuccessCount">0</span> |
               ❌ Failed: <span class="fw-bold text-danger" id="finalFailCount">0</span></p>
          </div>

          <div id="failedTxnsContainer" style="display:none;" class="mt-3">
            <h6 class="text-danger fw-semibold">Failed Transactions</h6>
            <div class="table-responsive">
              <table class="table table-bordered table-sm text-center">
                <thead class="table-light">
                  <tr>
                    <th>Account No.</th>
                    <th>IFSC</th>
                    <th>Mobile</th>
                    <th>Amount (₹)</th>
                    <th>Reason</th>
                  </tr>
                </thead>
                <tbody id="failedTxnsTable"></tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

      <div class="modal-footer flex-column gap-2">
        <div class="w-100">
            <div class="progress" style="height:22px;">
              <div class="progress-bar progress-bar-striped progress-bar-animated bg-success fw-semibold"
                   id="processProgress" style="width:0%">0%</div>
            </div>
        </div>

        <div class="w-100 d-flex justify-content-between align-items-center">
            <small class="text-muted">Processing will continue in sequence. Do not close the browser while active.</small>
            <button type="button" id="modalBottomClose" class="btn btn-secondary" disabled>
              <i class="fas fa-times-circle me-1"></i> Close
            </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

<script>
    
    const min_amt = 100;
    
/* ---------- Globals ---------- */
const availableBalance = parseFloat(<?php echo json_encode(number_format($total_balance, 2, '.', '')); ?>) || 0;
let isProcessing = false; // controls modal close & navigation
let currentModalInstance = null;

/* ---------- DOWNLOAD SAMPLE ---------- */
document.getElementById('downloadSample').addEventListener('click', function() {
    const csvContent =
        "Name,Account Number,IFSC,Mobile Number,Amount\n" +
        "John Doe,021223,SBIN0001234,9876543210,500.00\n" +
        "Jane Smith,00123456789,HDFC0005678,9123456780,1200.00\n";

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = "Bulk_Payout_Format.csv";
    a.click();
});

/* ---------- CLEAR TABLE ---------- */
document.getElementById('clearTable').addEventListener('click', function() {
    if (!confirm('Clear all uploaded rows?')) return;

    document.querySelector('#dataTables tbody').innerHTML = '';
    document.getElementById('fileInput').value = '';   // clear file picker
});


/* ---------- READ CSV FILE (improved) ---------- */
document.getElementById('uploadButton').addEventListener('click', function() {
    const file = document.getElementById('fileInput').files[0];
    if (!file) return alert('Please select a file.');

    const reader = new FileReader();
    reader.onload = function(e) {
        // split rows handling CRLF and trim blank lines
        const raw = e.target.result;
        const rows = raw.split(/\r?\n/).map(r => r.trim()).filter(r => r.length > 0).map(r => parseCsvRow(r));
        displayData(rows);
    };
    reader.readAsText(file);
});

function parseCsvRow(line) {
    // simple CSV splitter that handles quoted fields minimally
    // fallback: split on comma
    const result = [];
    let cur = '';
    let inQuotes = false;
    for (let i = 0; i < line.length; i++) {
        const ch = line[i];
        if (ch === '"' ) {
            inQuotes = !inQuotes;
            continue;
        }
        if (ch === ',' && !inQuotes) {
            result.push(cur);
            cur = '';
            continue;
        }
        cur += ch;
    }
    result.push(cur);
    return result.map(c => c.trim());
}

/* ---------- DISPLAY DATA ---------- */
function displayData(data) {
    const tbody = document.querySelector('#dataTables tbody');
    tbody.innerHTML = '';

    // if first row looks like header (contains 'name' or 'account'), start from second row
    let start = 0;
    if (data.length > 0) {
        const first = data[0].join(',').toLowerCase();
        if (first.includes('name') && first.includes('ifsc')) start = 1;
    }

    data.slice(start).forEach((row, idx) => {
        // Expect at least 5 columns: name, account, ifsc, mobile, amount
        if (!row || row.length < 5) return;
        const name = row[0] || '';
        const account = (row[1] || '').toString();
        const ifsc = (row[2] || '').toString();
        const mobile = (row[3] || '').toString();
        // sanitize amount: remove commas, currency symbols
        const amountRaw = (row[4] || '').toString().replace(/[^0-9.\-]/g, '');
        const amount = parseFloat(amountRaw) || 0;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="nameCell">${escapeHtml(name)}</td>
            <td class="accCell">${escapeHtml(account)}</td>
            <td class="ifscCell">${escapeHtml(ifsc)}</td>
            <td class="mobileCell">${escapeHtml(mobile)}</td>
            <td class="amtCell">${escapeHtml(amount.toFixed(2))}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-danger delete-row">Delete</button>
            </td>
        `;
        // delete handler
        tr.querySelector('.delete-row').addEventListener('click', () => {
            if (confirm('Remove this row?')) tr.remove();
        });

        tbody.appendChild(tr);
    });
}

/* safe escape for innerHTML (small util) */
function escapeHtml(s) {
  if (s === null || s === undefined) return '';
  return String(s).replace(/[&<>"'`=\/]/g, function (c) {
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'}[c];
  });
}

/* ---------- PROCESS TRANSACTIONS FLOW (commission + GST integrated) ---------- */
document.getElementById('showDataButton').addEventListener('click', async function () {

    const rows = Array.from(document.querySelectorAll('#dataTables tbody tr'));
    if (rows.length < 1) return alert('Please upload valid transaction data.');

    // Build row objects
    const txns = rows.map((row, i) => {
        const get = sel => row.querySelector(sel).innerText.trim();
        return {
            idx: i,
            name: get('.nameCell'),
            account: get('.accCell'),
            ifsc: get('.ifscCell'),
            mobile: get('.mobileCell'),
            amount: parseFloat(get('.amtCell').replace(/,/g, '')) || 0,
            commission: 0,
            total_payable: 0
        };
    });

    /* ---------- FETCH COMMISSION FOR EACH TRANSACTION ---------- */
       async function fetchCommissionForAll() {
        for (let t of txns) {
            const res = await fetch('get_commission.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ amount: t.amount })
            });
    
            const data = await res.json().catch(() => ({ commission: 0 }));
    
            // Check payout deactivated
            if (data.message === "PAYOUT_DEACTIVATED") {
                alert("Your payout is deactivated. Contact admin.");
                throw new Error("STOP_PROCESSING");
            }
    
            t.commission = parseFloat(data.commission || 0);
            t.total_payable = t.amount + t.commission;
        }
    }


    try {
    await fetchCommissionForAll();
} catch (e) {
    if (e.message === "STOP_PROCESSING") return;
    console.error(e);
}

    /* ---------- VALIDATIONS ---------- */

    if (txns.some(t => t.amount <= 0)) {
        return alert('One or more rows have invalid amounts. Amount must be > 0.');
    }

    if (txns.some(t => t.amount < min_amt)) {
        return alert(`Each transaction must be at least ₹${min_amt}.`);
    }

    // Sum INCLUDING commission
    const totalAmount = txns.reduce((s, t) => s + t.total_payable, 0);

    if (totalAmount > availableBalance) {
        return alert('Total payout including charges exceeds your available balance.');
    }

    /* ---------- SHOW CONFIRM MODAL ---------- */

    document.getElementById('confirmTotal').innerText = txns.length;
    document.getElementById('confirmTotalAmount').innerText = totalAmount.toFixed(2);

    const modalEl = document.getElementById('processModal');
    currentModalInstance = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
    currentModalInstance.show();

    // Prevent closing while processing
    modalEl.addEventListener('hide.bs.modal', function (e) {
        if (isProcessing) e.preventDefault();
    });

    // Reset modal
    document.getElementById('confirmContainer').style.display = 'block';
    document.getElementById('processingContainer').style.display = 'none';
    document.getElementById('summaryContainer').style.display = 'none';
    document.getElementById('failedTxnsContainer').style.display = 'none';

    document.getElementById('processTable').querySelector('tbody').innerHTML = '';
    document.getElementById('processProgress').style.width = '0%';
    document.getElementById('processProgress').innerText = '0%';
    document.getElementById('progressText').innerText = '0%';
    document.getElementById('successCount').innerText = '0';
    document.getElementById('failCount').innerText = '0';
    document.getElementById('modalBottomClose').disabled = true;

    // document.getElementById('modalTopClose').onclick = function () {
        
    //      if (!isProcessing) {
    //     location.reload();
    // }};
    
    document.getElementById('confirmCancel').onclick = function () {
        if (!isProcessing && currentModalInstance) currentModalInstance.hide();
    };

    /* ---------- START PROCESS ---------- */
    document.getElementById('confirmStart').onclick = function () {

        document.getElementById('confirmContainer').style.display = 'none';
        document.getElementById('processingContainer').style.display = 'block';

        // Fill process table
        const ptbody = document.querySelector('#processTable tbody');
        ptbody.innerHTML = '';
        txns.forEach((t, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${idx + 1}</td>
                <td>${escapeHtml(t.account)}</td>
                <td>${escapeHtml(t.ifsc)}</td>
                <td>${escapeHtml(t.mobile)}</td>
                <td>${escapeHtml(t.amount.toFixed(2))}</td>
                <td class="statusCell text-secondary">Pending...</td>
            `;
            ptbody.appendChild(tr);
        });

        isProcessing = true;

        let successCount = 0, failCount = 0;
        const failedTxns = [];
        const user_id = <?php echo json_encode($_SESSION['id'] ?? 0); ?>;

        function updateProgress(i) {
            const percent = Math.round((i / txns.length) * 100);
            document.getElementById('processProgress').style.width = percent + '%';
            document.getElementById('processProgress').innerText = percent + '%';
            document.getElementById('progressText').innerText = percent + '%';
            document.getElementById('successCount').innerText = successCount;
            document.getElementById('failCount').innerText = failCount;
        }

        function processRow(i) {

            if (i >= txns.length) {
                isProcessing = false;

                document.getElementById('processingContainer').style.display = 'none';
                document.getElementById('summaryContainer').style.display = 'block';
                document.getElementById('modalBottomClose').disabled = false;

                document.getElementById('finalSuccessCount').innerText = successCount;
                document.getElementById('finalFailCount').innerText = failCount;

                if (failedTxns.length > 0) {
                    document.getElementById('failedTxnsContainer').style.display = 'block';
                    const failTable = document.getElementById('failedTxnsTable');
                    failTable.innerHTML = '';
                    failedTxns.forEach(txn => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${escapeHtml(txn.account)}</td>
                            <td>${escapeHtml(txn.ifsc)}</td>
                            <td>${escapeHtml(txn.mobile)}</td>
                            <td>${escapeHtml(txn.amount.toFixed(2))}</td>
                            <td>${escapeHtml(txn.reason)}</td>
                        `;
                        failTable.appendChild(tr);
                    });
                }

                return;
            }

            const t = txns[i];
            const tr = document.querySelector('#processTable tbody').children[i];
            const statusCell = tr.querySelector('.statusCell');

            // Defensive check
            if (t.amount < min_amt) {
                statusCell.innerHTML = `<span class="text-danger">Amount < ₹${min_amt}</span>`;
                failCount++;
                failedTxns.push({
                    account: t.account,
                    ifsc: t.ifsc,
                    mobile: t.mobile,
                    amount: t.amount,
                    reason: `Amount less than ₹${min_amt}`
                });
                updateProgress(i + 1);
                return setTimeout(() => processRow(i + 1), 300);
            }

            const postData = {
                bene_name: t.name,
                account: t.account,
                ifsc: t.ifsc,
                amount: t.amount,
                user_id: user_id,
                mode: 'IMPS',
                Remark: 'bulk_payout',
                ref_no: Math.random().toString(36).substring(2, 12).padStart(10, '0'),
                mobile_number: t.mobile
            };

            fetch('insert_pay_out.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(postData)
            })
                .then(res => res.json().catch(() => ({ status: 'error', message: 'Invalid JSON' })))
                .then(data => {
                    const ok = (data.status || '').toLowerCase() === 'success';

                    if (ok) {
                        statusCell.innerHTML = `<span class="text-success">Success</span>`;
                        successCount++;
                    } else {
                        statusCell.innerHTML = `<span class="text-danger">Failed</span>`;
                        failCount++;
                        failedTxns.push({
                            account: t.account,
                            ifsc: t.ifsc,
                            mobile: t.mobile,
                            amount: t.amount,
                            reason: data.message || 'Failed'
                        });
                    }
                })
                .catch(() => {
                    statusCell.innerHTML = `<span class="text-danger">Network Error</span>`;
                    failCount++;
                    failedTxns.push({
                        account: t.account,
                        ifsc: t.ifsc,
                        mobile: t.mobile,
                        amount: t.amount,
                        reason: 'Network Error'
                    });
                })
                .finally(() => {
                    updateProgress(i + 1);
                    setTimeout(() => processRow(i + 1), 800);
                });
        }

        setTimeout(() => processRow(0), 300);
    };

    document.getElementById('modalBottomClose').onclick = function () {
    if (!isProcessing) {
        location.reload();
    }};
});


/* Optional: prevent accidental navigation during processing - simple alert */
window.onbeforeunload = function() {
    if (isProcessing) {
        return "Processing is in progress. If you leave the page, some transactions may be interrupted.";
    }
    return undefined;
};
</script>

<?php include 'footer.php'; ?>

  <?php endif; ?>
