<?php include'header.php' ?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white mr-2">
                    <i class="mdi mdi-history"></i>
                </span>
                IMB Payment History
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">IMB Payment History</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Transaction Summary</h4>
                        <button class="btn btn-sm btn-gradient-primary" onclick="exportToCSV()">
                            <i class="mdi mdi-download"></i> Export
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-gradient-success text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Amount</h5>
                                        <h2 id="totalAmount">₹0.00</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-primary text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Successful Transactions</h5>
                                        <h2 id="successCount">0</h2>
                                        <small id="successPercent">0%</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-warning text-white">
                                    <div class="card-body">
                                        <h5 class="card-title">Pending Transactions</h5>
                                        <h2 id="pendingCount">0</h2>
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

                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label>Filter by Status</label>
                                <select class="form-control" id="statusFilter" onchange="applyFilters()">
                                    <option value="">All Status</option>
                                    <option value="COMPLETED">Completed</option>
                                    <option value="PENDING">Pending</option>
                                    <option value="FAILED">Failed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Filter by Settlement Status</label>
                                <select class="form-control" id="settledFilter" onchange="applyFilters()">
                                    <option value="">All</option>
                                    <option value="1">Settled</option>
                                    <option value="0">Not Settled</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>From Date</label>
                                <input type="date" class="form-control" id="fromDate" onchange="applyFilters()">
                            </div>
                            <div class="col-md-3">
                                <label>To Date</label>
                                <input type="date" class="form-control" id="toDate" onchange="applyFilters()">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <button class="btn btn-sm btn-secondary" onclick="resetFilters()">
                                    <i class="mdi mdi-refresh"></i> Reset Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Transaction List</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Settlement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="transactionTableBody">
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <span class="spinner-border spinner-border-sm mr-2"></span> Loading...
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

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="transactionDetailContent">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
const userId = '<?php echo $_SESSION['id'] ?? ''; ?>';
const merchantId = '<?php echo $_SESSION['mid'] ?? ''; ?>';
const apiKey = '<?php echo $_SESSION['api_key'] ?? ''; ?>';

let allTransactions = [];

// Load transactions
async function loadTransactions() {
    try {
        const response = await fetch('http://localhost/risexpay/dashboard/user/imb/get_transactions.php', {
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

        if (data.status && data.data) {
            allTransactions = data.data;
            applyFilters();
        } else {
            showError('Failed to load transactions');
        }
    } catch (err) {
        console.log(err);
        showError('Error: ' + err.message);
    }
}

// Apply filters
function applyFilters() {
    const statusFilter = document.getElementById('statusFilter').value;
    const settledFilter = document.getElementById('settledFilter').value;
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;

    let filtered = allTransactions.filter(tx => {
        let match = true;

        if (statusFilter && tx.status !== statusFilter) match = false;
        if (settledFilter !== '' && tx.settled != settledFilter) match = false;
        
        if (fromDate) {
            const txDate = new Date(tx.created_at);
            const filterDate = new Date(fromDate);
            if (txDate < filterDate) match = false;
        }
        
        if (toDate) {
            const txDate = new Date(tx.created_at);
            const filterDate = new Date(toDate);
            if (txDate > filterDate) match = false;
        }

        return match;
    });

    updateDisplay(filtered);
}

// Reset filters
function resetFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('settledFilter').value = '';
    document.getElementById('fromDate').value = '';
    document.getElementById('toDate').value = '';
    applyFilters();
}

// Update display
function updateDisplay(transactions) {
    const tbody = document.getElementById('transactionTableBody');
    
    if (transactions.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4">No transactions found</td></tr>';
    } else {
        tbody.innerHTML = transactions.map(tx => `
            <tr>
                <td>${new Date(tx.created_at).toLocaleDateString()}</td>
                <td><small>${tx.order_id}</small></td>
                <td><strong>₹${parseFloat(tx.amount).toFixed(2)}</strong></td>
                <td>${tx.customer_mobile}</td>
                <td>
                    <span class="badge badge-${getStatusBadgeClass(tx.status)}">
                        ${tx.status}
                    </span>
                </td>
                <td>
                    <span class="badge badge-${tx.settled == 1 ? 'success' : 'warning'}">
                        ${tx.settled == 1 ? 'Settled' : 'Not Settled'}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="showTransactionDetail(${tx.id})">
                        <i class="mdi mdi-eye"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    // Update summary
    const successful = transactions.filter(tx => tx.status === 'COMPLETED' && tx.settled === 1).length;
    const total = transactions.reduce((sum, tx) => sum + parseFloat(tx.amount), 0);
    const successPercent = transactions.length > 0 ? (successful / transactions.length * 100).toFixed(1) : 0;

    document.getElementById('totalAmount').textContent = '₹' + total.toFixed(2);
    document.getElementById('successCount').textContent = transactions.filter(tx => tx.status === 'COMPLETED').length;
    document.getElementById('successPercent').textContent = successPercent + '%';
    document.getElementById('pendingCount').textContent = transactions.filter(tx => tx.status === 'PENDING').length;
    document.getElementById('failedCount').textContent = transactions.filter(tx => tx.status === 'FAILED').length;
}

// Show transaction detail
async function showTransactionDetail(txId) {
    const tx = allTransactions.find(t => t.id === txId);
    if (!tx) return;

    const detailHtml = `
        <div class="row">
            <div class="col-md-6">
                <p><strong>Order ID:</strong> ${tx.order_id}</p>
                <p><strong>IMB Order ID:</strong> ${tx.imb_order_id || 'N/A'}</p>
                <p><strong>Amount:</strong> ₹${parseFloat(tx.amount).toFixed(2)}</p>
                <p><strong>Status:</strong> <span class="badge badge-${getStatusBadgeClass(tx.status)}">${tx.status}</span></p>
            </div>
            <div class="col-md-6">
                <p><strong>Mobile:</strong> ${tx.customer_mobile}</p>
                <p><strong>UTR:</strong> ${tx.utr || 'N/A'}</p>
                <p><strong>Created:</strong> ${new Date(tx.created_at).toLocaleString()}</p>
                <p><strong>Settlement:</strong> <span class="badge badge-${tx.settled == 1 ? 'success' : 'warning'}">${tx.settled == 1 ? 'Settled' : 'Not Settled'}</span></p>
            </div>
        </div>
        <hr>
        <p><strong>Remarks:</strong> ${tx.remark2 || 'None'}</p>
    `;

    document.getElementById('transactionDetailContent').innerHTML = detailHtml;
    jQuery('#transactionDetailModal').modal('show');
}

// Get status badge class
function getStatusBadgeClass(status) {
    switch(status) {
        case 'COMPLETED': return 'success';
        case 'PENDING': return 'warning';
        case 'FAILED': return 'danger';
        case 'EXPIRED': return 'secondary';
        default: return 'info';
    }
}

// Export to CSV
function exportToCSV() {
    let csv = 'Date,Order ID,Amount,Mobile,Status,Settlement\n';
    
    allTransactions.forEach(tx => {
        csv += `"${new Date(tx.created_at).toLocaleDateString()}","${tx.order_id}","${tx.amount}","${tx.customer_mobile}","${tx.status}","${tx.settled == 1 ? 'Settled' : 'Not Settled'}"\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'imb_transactions_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
}

// Show error
function showError(message) {
    alert('Error: ' + message);
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadTransactions();
});
</script>

<?php include 'footer.php' ?>
