<?php include'header.php' ?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white mr-2">
                    <i class="mdi mdi-check-double"></i>
                </span>
                IMB Payment Settlement Management
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">IMB Settlement</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Settlement Statistics</h4>
                        <button class="btn btn-sm btn-gradient-primary" onclick="refreshData()">
                            <i class="mdi mdi-refresh"></i> Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-gradient-primary text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Pending Settlement</h5>
                                        <h2 id="pendingCount">0</h2>
                                        <small id="pendingAmount">₹0.00</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-warning text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Payin</h5>
                                        <h2 id="totalPayinCount">0</h2>
                                        <small id="totalPayinAmount">₹0.00</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-success text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Settled Today</h5>
                                        <h2 id="settledTodayCount">0</h2>
                                        <small id="settledTodayAmount">₹0.00</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-danger text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Failed Transactions</h5>
                                        <h2 id="failedCount">0</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Settlement Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Pending Settlements (Awaiting Admin Approval)</h4>
                            <div>
                                <button class="btn btn-sm btn-success" onclick="settleAllSelected()">
                                    <i class="mdi mdi-check-all"></i> Settle Selected
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover" id="pendingTable">
                            <thead>
                                <tr>
                                    <th width="30">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAllPending" onchange="toggleSelectAll(this, '.pending-checkbox')">
                                            <label class="custom-control-label" for="selectAllPending"></label>
                                        </div>
                                    </th>
                                    <th>Transaction Date</th>
                                    <th>Order ID</th>
                                    <th>User</th>
                                    <th>Mobile</th>
                                    <th>Amount</th>
                                    <th>Days Waiting</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="pendingTableBody">
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <span class="spinner-border spinner-border-sm mr-2"></span> Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settled Transactions Today -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Settled Today</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Settlement Time</th>
                                    <th>Order ID</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="settledTodayBody">
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">No settlements today</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Settle Modal -->
<div class="modal fade" id="settleModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-success text-white">
                <h5 class="modal-title">Settle Transaction</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="settleContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmSettleBtn" onclick="confirmSettle()">
                    <i class="mdi mdi-check"></i> Confirm Settlement
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let allPendingTransactions = [];
let selectedTransactionId = null;

// Load data
async function loadSettlementData() {
    try {
        const response = await fetch('http://localhost/risexpay/dashboard/admin/imb/get_settlement_data.php', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const data = await response.json();

        if (data.status) {
            allPendingTransactions = data.data.pending || [];
            updateDisplay(data.data);
        } else {
            showError('Failed to load data: ' + data.message);
        }
    } catch (err) {
        showError('Error: ' + err.message);
    }
}

// Update display
function updateDisplay(data) {
    const pending = Array.isArray(data.pending) ? data.pending : [];
    const settledToday = Array.isArray(data.settled_today) ? data.settled_today : [];
    const failed = Array.isArray(data.failed) ? data.failed : [];
    
    // Get total payin (all completed transactions)
    const totalPayin = Array.isArray(data.pending) ? data.pending : [];
    
    const pendingAmount = pending.reduce((sum, tx) => sum + parseFloat(tx.amount || 0), 0);
    const settledTodayAmount = settledToday.reduce((sum, tx) => sum + parseFloat(tx.amount || 0), 0);
    const totalPayinAmount = totalPayin.reduce((sum, tx) => sum + parseFloat(tx.amount || 0), 0);

    // Update summary cards
    document.getElementById('pendingCount').textContent = pending.length;
    document.getElementById('pendingAmount').textContent = '₹' + pendingAmount.toFixed(2);
    document.getElementById('totalPayinCount').textContent = totalPayin.length;
    document.getElementById('totalPayinAmount').textContent = '₹' + totalPayinAmount.toFixed(2);
    document.getElementById('settledTodayCount').textContent = settledToday.length;
    document.getElementById('settledTodayAmount').textContent = '₹' + settledTodayAmount.toFixed(2);
    document.getElementById('failedCount').textContent = failed.length;

    // Update pending table
    if (pending.length === 0) {
        document.getElementById('pendingTableBody').innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">No pending settlements</td></tr>';
    } else {
        document.getElementById('pendingTableBody').innerHTML = pending.map(tx => {
            const createdDate = new Date(tx.created_at);
            const daysWaiting = Math.floor((new Date() - createdDate) / (1000 * 60 * 60 * 24));
            return `
                <tr>
                    <td>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input pending-checkbox" value="${tx.id}">
                            <label class="custom-control-label"></label>
                        </div>
                    </td>
                    <td>${createdDate.toLocaleDateString()}</td>
                    <td><small>${tx.order_id}</small></td>
                    <td>${tx.usr_name || 'User #' + tx.usr_id}</td>
                    <td>${tx.customer_mobile}</td>
                    <td><strong>₹${parseFloat(tx.amount).toFixed(2)}</strong></td>
                    <td>${daysWaiting} days</td>
                    <td><span class="badge badge-warning">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="showSettleModal(${tx.id})">
                            <i class="mdi mdi-check"></i> Settle
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Update settled today table
    if (settledToday.length === 0) {
        document.getElementById('settledTodayBody').innerHTML = '<tr><td colspan="5" class="text-center py-3 text-muted">No settlements today</td></tr>';
    } else {
        document.getElementById('settledTodayBody').innerHTML = settledToday.map(tx => `
            <tr>
                <td>${new Date(tx.settled_at).toLocaleTimeString()}</td>
                <td><small>${tx.order_id}</small></td>
                <td>${tx.usr_name || 'User #' + tx.usr_id}</td>
                <td>₹${parseFloat(tx.amount).toFixed(2)}</td>
                <td><span class="badge badge-success">Settled</span></td>
            </tr>
        `).join('');
    }
}

// Show settle modal
function showSettleModal(txId) {
    const tx = allPendingTransactions.find(t => t.id === txId);
    if (!tx) return;

    selectedTransactionId = txId;

    const settleContent = `
        <div class="text-center mb-3">
            <i class="mdi mdi-check-circle" style="font-size: 48px; color: #4CAF50;"></i>
        </div>
        <p><strong>Order ID:</strong> ${tx.order_id}</p>
        <p><strong>User:</strong> ${tx.usr_name || 'User #' + tx.usr_id}</p>
        <p><strong>Mobile:</strong> ${tx.customer_mobile}</p>
        <p><strong>Amount:</strong> <strong>₹${parseFloat(tx.amount).toFixed(2)}</strong></p>
        <p><strong>Created:</strong> ${new Date(tx.created_at).toLocaleString()}</p>
        <hr>
        <p class="text-muted"><small>This will immediately add ₹${parseFloat(tx.amount).toFixed(2)} to the user's wallet balance.</small></p>
    `;

    document.getElementById('settleContent').innerHTML = settleContent;
    jQuery('#settleModal').modal('show');
}

// Confirm settlement
async function confirmSettle() {
    if (!selectedTransactionId) return;

    document.getElementById('confirmSettleBtn').disabled = true;

    try {
        const response = await fetch('http://localhost/risexpay/dashboard/admin/imb/settle_transaction.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                transaction_id: selectedTransactionId
            })
        });

        const data = await response.json();

        if (data.status) {
            showSuccess('Transaction settled successfully');
            jQuery('#settleModal').modal('hide');
            loadSettlementData();
        } else {
            showError('Error: ' + data.message);
        }
    } catch (err) {
        showError('Error: ' + err.message);
    } finally {
        document.getElementById('confirmSettleBtn').disabled = false;
    }
}

// Settle all selected
async function settleAllSelected() {
    const checked = document.querySelectorAll('.pending-checkbox:checked');
    if (checked.length === 0) {
        showWarning('Please select at least one transaction');
        return;
    }

    const ids = Array.from(checked).map(c => c.value);

    if (!confirm(`Settle ${ids.length} transaction(s)?`)) return;

    try {
        const response = await fetch('http://localhost/risexpay/dashboard/admin/imb/settle_bulk.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                transaction_ids: ids
            })
        });

        const data = await response.json();

        if (data.status) {
            showSuccess(`${data.settled_count} transaction(s) settled successfully`);
            loadSettlementData();
        } else {
            showError('Error: ' + data.message);
        }
    } catch (err) {
        showError('Error: ' + err.message);
    }
}

// Toggle select all
function toggleSelectAll(checkbox, selector) {
    const checkboxes = document.querySelectorAll(selector);
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

// Refresh
function refreshData() {
    loadSettlementData();
}

// Show error
function showError(message) {
    alert('Error: ' + message);
}

// Show warning
function showWarning(message) {
    alert('Warning: ' + message);
}

// Show success
function showSuccess(message) {
    alert('Success: ' + message);
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadSettlementData();
    setInterval(refreshData, 60000); // Refresh every minute
});
</script>

<?php include 'footer.php' ?>
