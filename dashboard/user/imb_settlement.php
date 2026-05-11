<?php include'header.php' ?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white mr-2">
                    <i class="mdi mdi-check-circle"></i>
                </span>
                IMB Payment Settlement Report
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Settlement Report</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Settlement Summary</h4>
                        <button class="btn btn-sm btn-gradient-primary" onclick="exportSettlementReport()">
                            <i class="mdi mdi-download"></i> Export Report
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-gradient-success text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Settled Amount</h5>
                                        <h2 id="totalSettledAmount">₹0.00</h2>
                                        <small id="settledTransactionCount">0 transactions</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-gradient-warning text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Pending Settlement</h5>
                                        <h2 id="pendingSettlementAmount">₹0.00</h2>
                                        <small id="pendingTransactionCount">0 transactions</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-gradient-info text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Settlement Completion</h5>
                                        <h2 id="settlementPercent">0%</h2>
                                        <small>Based on transaction count</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Settlement Timeline -->
                        <h5 class="mb-3">Recent Settlement Activity</h5>
                        <div id="settlementTimeline" class="settlement-timeline">
                            <p class="text-center text-muted">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Settled Transactions</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Settlement Date</th>
                                    <th>Order ID</th>
                                    <th>Transaction Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="settledTransactionTable">
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <span class="spinner-border spinner-border-sm mr-2"></span> Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Pending Settlement Transactions</h4>
                        <p class="text-muted mb-0"><small>These transactions have been completed but not yet settled by admin</small></p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Days Waiting</th>
                                </tr>
                            </thead>
                            <tbody id="pendingTransactionTable">
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No pending transactions
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Settlement Receipt</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="receiptContent">
                <!-- Receipt will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printReceipt()">Print</button>
            </div>
        </div>
    </div>
</div>

<style>
.settlement-timeline {
    position: relative;
    padding: 20px 0;
}

.settlement-timeline-item {
    display: flex;
    margin-bottom: 30px;
    position: relative;
}

.settlement-timeline-item::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 30px;
    bottom: -30px;
    width: 2px;
    background: #e0e0e0;
}

.settlement-timeline-item:last-child::before {
    display: none;
}

.timeline-dot {
    width: 32px;
    height: 32px;
    background: #4CAF50;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    z-index: 1;
    margin-right: 15px;
    flex-shrink: 0;
}

.timeline-dot.pending {
    background: #FF9800;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.timeline-content small {
    color: #666;
}
</style>

<script>
const userId = '<?php echo $_SESSION['id'] ?? ''; ?>';
const merchantId = '<?php echo $_SESSION['mid'] ?? ''; ?>';
const apiKey = '<?php echo $_SESSION['api_key'] ?? ''; ?>';

let settlementData = {
    settled: [],
    pending: []
};

// Load settlement data
async function loadSettlementData() {
    try {
        const response = await fetch('http://localhost/risexpay/dashboard/user/imb/get_settlement_report.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                mid: merchantId,
                apikey: apiKey
            })
        });

        const data = await response.json();

        if (data.status) {
            settlementData = data.data;
            updateDisplay();
        } else {
            showError('Failed to load settlement data');
        }
    } catch (err) {
        showError('Error: ' + err.message);
    }
}

// Update display
function updateDisplay() {
    const settled = settlementData.settled || [];
    const pending = settlementData.pending || [];
    
    const totalSettled = settled.reduce((sum, tx) => sum + parseFloat(tx.amount), 0);
    const totalPending = pending.reduce((sum, tx) => sum + parseFloat(tx.amount), 0);
    const totalTransactions = settled.length + pending.length;
    const settlementPercent = totalTransactions > 0 ? (settled.length / totalTransactions * 100).toFixed(1) : 0;

    // Update summary cards
    document.getElementById('totalSettledAmount').textContent = '₹' + totalSettled.toFixed(2);
    document.getElementById('settledTransactionCount').textContent = settled.length + ' transactions';
    document.getElementById('pendingSettlementAmount').textContent = '₹' + totalPending.toFixed(2);
    document.getElementById('pendingTransactionCount').textContent = pending.length + ' transactions';
    document.getElementById('settlementPercent').textContent = settlementPercent + '%';

    // Update settled transactions table
    if (settled.length === 0) {
        document.getElementById('settledTransactionTable').innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No settled transactions yet</td></tr>';
    } else {
        document.getElementById('settledTransactionTable').innerHTML = settled.map(tx => `
            <tr>
                <td>${tx.settled_at ? new Date(tx.settled_at).toLocaleDateString() : 'N/A'}</td>
                <td><small>${tx.order_id}</small></td>
                <td>${new Date(tx.created_at).toLocaleDateString()}</td>
                <td><strong>₹${parseFloat(tx.amount).toFixed(2)}</strong></td>
                <td><span class="badge badge-success">Settled</span></td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="showReceipt(${tx.id})">
                        <i class="mdi mdi-file-pdf"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    // Update pending transactions table
    if (pending.length === 0) {
        document.getElementById('pendingTransactionTable').innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No pending transactions</td></tr>';
    } else {
        document.getElementById('pendingTransactionTable').innerHTML = pending.map(tx => {
            const createdDate = new Date(tx.created_at);
            const daysWaiting = Math.floor((new Date() - createdDate) / (1000 * 60 * 60 * 24));
            return `
                <tr>
                    <td>${createdDate.toLocaleDateString()}</td>
                    <td><small>${tx.order_id}</small></td>
                    <td><strong>₹${parseFloat(tx.amount).toFixed(2)}</strong></td>
                    <td>${tx.customer_mobile}</td>
                    <td><span class="badge badge-warning">Awaiting Settlement</span></td>
                    <td><strong>${daysWaiting} days</strong></td>
                </tr>
            `;
        }).join('');
    }

    // Update timeline
    updateTimeline();
}

// Update timeline
function updateTimeline() {
    const all = [...(settlementData.settled || []), ...(settlementData.pending || [])];
    const recent = all.slice(0, 5).reverse();

    if (recent.length === 0) {
        document.getElementById('settlementTimeline').innerHTML = '<p class="text-center text-muted">No settlement activity</p>';
        return;
    }

    document.getElementById('settlementTimeline').innerHTML = recent.map(tx => `
        <div class="settlement-timeline-item">
            <div class="timeline-dot ${tx.settled == 1 ? '' : 'pending'}">
                <i class="mdi ${tx.settled == 1 ? 'mdi-check' : 'mdi-clock'}"></i>
            </div>
            <div class="timeline-content">
                <h6>₹${parseFloat(tx.amount).toFixed(2)} - ${tx.order_id}</h6>
                <small>${new Date(tx.created_at).toLocaleString()}</small>
                <br>
                <small class="text-muted">${tx.settled == 1 ? 'Settled on ' + new Date(tx.settled_at).toLocaleDateString() : 'Pending Settlement'}</small>
            </div>
        </div>
    `).join('');
}

// Show receipt
async function showReceipt(txId) {
    const tx = settlementData.settled.find(t => t.id === txId);
    if (!tx) return;

    const receipt = `
        <div style="text-align: center; font-family: monospace;">
            <h5>SETTLEMENT RECEIPT</h5>
            <p>━━━━━━━━━━━━━━━━━━━━━━</p>
            <p>Order ID: ${tx.order_id}</p>
            <p>Date: ${new Date(tx.created_at).toLocaleString()}</p>
            <p>Settlement: ${new Date(tx.settled_at).toLocaleString()}</p>
            <p>━━━━━━━━━━━━━━━━━━━━━━</p>
            <h3>₹${parseFloat(tx.amount).toFixed(2)}</h3>
            <p>━━━━━━━━━━━━━━━━━━━━━━</p>
            <p>Status: SETTLED</p>
            <p>UTR: ${tx.utr || 'N/A'}</p>
        </div>
    `;

    document.getElementById('receiptContent').innerHTML = receipt;
    jQuery('#receiptModal').modal('show');
}

// Export settlement report
function exportSettlementReport() {
    let csv = 'Settlement Report\n';
    csv += 'Generated: ' + new Date().toLocaleString() + '\n\n';
    csv += 'SETTLED TRANSACTIONS\n';
    csv += 'Date,Order ID,Amount,Status\n';
    
    (settlementData.settled || []).forEach(tx => {
        csv += `"${new Date(tx.created_at).toLocaleDateString()}","${tx.order_id}","${tx.amount}","Settled"\n`;
    });

    csv += '\n\nPENDING TRANSACTIONS\n';
    csv += 'Date,Order ID,Amount,Status\n';
    
    (settlementData.pending || []).forEach(tx => {
        csv += `"${new Date(tx.created_at).toLocaleDateString()}","${tx.order_id}","${tx.amount}","Pending"\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'settlement_report_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
}

// Print receipt
function printReceipt() {
    window.print();
}

// Show error
function showError(message) {
    alert('Error: ' + message);
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadSettlementData();
});
</script>

<?php include 'footer.php' ?>
