<?php include'header.php' ?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white mr-2">
                    <i class="mdi mdi-wallet"></i>
                </span>
                Load Wallet
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Load Wallet</li>
                </ol>
            </nav>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Enter Payment Details</h4>
                    </div>
                    <div class="card-body">
                        <form id="imbPaymentForm">
                            <div class="form-group">
                                <label for="amount">Amount (₹) <span class="text-danger">*</span></label>
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    id="amount" 
                                    placeholder="Enter amount"
                                    min="1"
                                    max="100000"
                                    step="0.01"
                                    required
                                >
                                <small class="form-text text-muted">Minimum: ₹1 | Maximum: ₹100,000</small>
                            </div>

                            <div class="form-group">
                                <label for="mobile">Mobile Number <span class="text-danger">*</span></label>
                                <input 
                                    type="tel" 
                                    class="form-control" 
                                    id="mobile" 
                                    placeholder="10-digit mobile number"
                                    pattern="[0-9]{10}"
                                    maxlength="10"
                                    required
                                >
                                <small class="form-text text-muted">Enter 10-digit mobile number (for UPI payment)</small>
                            </div>

                            <div class="form-group">
                                <label for="email">Email (Optional)</label>
                                <input 
                                    type="email" 
                                    class="form-control" 
                                    id="email" 
                                    placeholder="Email address"
                                >
                            </div>

                            <div class="form-group">
                                <label for="remarks">Remarks (Optional)</label>
                                <textarea 
                                    class="form-control" 
                                    id="remarks" 
                                    rows="2" 
                                    placeholder="Any additional notes"
                                ></textarea>
                            </div>

                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="mdi mdi-information"></i>
                                <strong>Payment Methods Available:</strong>
                                <ul class="mb-0" style="margin-top: 8px;">
                                    <li>UPI (Google Pay, PhonePe, Paytm, BHIM)</li>
                                    <li>Payment Links</li>
                                    <li>QR Code (Desktop)</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-gradient-primary">
                                <i class="mdi mdi-credit-card"></i> Generate Payment Link
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-gradient-primary">
                    <div class="card-body text-white">
                        <h5 class="card-title">Current Balance</h5>
                        <h2 id="currentBalance">₹0.00</h2>
                        <p class="card-text mb-0">Your available wallet balance</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Recent Transactions</h4>
                    </div>
                    <div class="card-body" id="recentTransactions">
                        <p class="text-center text-muted">Loading...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods Modal -->
        <div class="modal fade" id="paymentMethodsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Choose Payment Method</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center" id="paymentLinks">
                        <!-- Payment options will be inserted here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Modal -->
        <div class="modal fade" id="qrCodeModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Scan QR Code to Pay</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="qrCodeImage" src="" alt="QR Code" style="max-width: 300px;">
                        <p class="mt-3 text-muted">Scan this QR code with your phone camera or any UPI app</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Modal -->
        <div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body text-center py-5">
                        <div id="statusContent">
                            <!-- Status will be shown here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const userId = '<?php echo $_SESSION['id'] ?? ''; ?>';
const merchantId = '<?php echo $_SESSION['mid'] ?? ''; ?>';
const apiKey = '<?php echo $_SESSION['api_key'] ?? ''; ?>';
const userEmail = '<?php echo $_SESSION['email'] ?? ''; ?>';

// Fetch current balance
function fetchBalance() {
    fetch('http://localhost/risexpay/api/v1/CheckBalance.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            mid: merchantId,
            apikey: apiKey
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            document.getElementById('currentBalance').textContent = '₹' + parseFloat(data.data.Main_Balance).toFixed(2);
        }
    })
    .catch(err => console.error('Balance fetch error:', err));
}

// Fetch recent transactions
function fetchRecentTransactions() {
    // This will be populated from IMB transaction history page
    // For now, we'll add basic placeholder
    document.getElementById('recentTransactions').innerHTML = `
        <p class="text-center text-muted"><small>No transactions yet</small></p>
    `;
}

// Submit payment form
document.getElementById('imbPaymentForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const amount = parseFloat(document.getElementById('amount').value);
    const mobile = document.getElementById('mobile').value;
    const email = document.getElementById('email').value || userEmail;
    const remarks = document.getElementById('remarks').value;

    if (isNaN(amount) || amount < 1 || amount > 100000) {
        showAlert('Invalid amount', 'error');
        return;
    }

    if (!/^\d{10}$/.test(mobile)) {
        showAlert('Please enter a valid 10-digit mobile number', 'error');
        return;
    }

    showAlert('Creating payment order...', 'info');

    try {
        const response = await fetch('http://localhost/risexpay/api/v1/imb/create_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                mid: merchantId,
                apikey: apiKey,
                amount: amount,
                customer_mobile: mobile,
                redirect_url: window.location.href,
                remark1: email,
                remark2: remarks
            })
        });

        const data = await response.json();

        if (data.status && data.data) {
            displayPaymentOptions(data.data);
            showAlert('Payment order created successfully', 'success');
        } else {
            showAlert(data.message || 'Failed to create order', 'error');
        }
    } catch (err) {
        showAlert('Error: ' + err.message, 'error');
    }
});

// Display payment options
function displayPaymentOptions(orderData) {
    const paymentContent = `
        <div class="text-center">
            <h6>Amount: ₹${orderData.amount}</h6>
            <hr>
            <p><strong>Choose Payment Method:</strong></p>
            
            <div class="row mt-4">
                <div class="col-6">
                    <button class="btn btn-outline-primary btn-block" onclick="openPaymentLink('${orderData.payment_url}')">
                        <i class="mdi mdi-link"></i><br>
                        Payment Link
                    </button>
                </div>
                <div class="col-6">
                    <button class="btn btn-outline-success btn-block" onclick="generateQRCode('${orderData.bhim_link}')">
                        <i class="mdi mdi-qrcode"></i><br>
                        QR Code
                    </button>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-6">
                    <a href="${orderData.paytm_link}" target="_blank" class="btn btn-outline-info btn-block">
                        <i class="mdi mdi-wallet"></i><br>
                        Paytm
                    </a>
                </div>
                <div class="col-6">
                    <a href="${orderData.bhim_link}" target="_blank" class="btn btn-outline-warning btn-block">
                        <i class="mdi mdi-cash"></i><br>
                        BHIM/UPI
                    </a>
                </div>
            </div>
            
            <hr>
            <p><small class="text-muted">Order ID: ${orderData.order_id}</small></p>
            <button class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
        </div>
    `;
    
    document.getElementById('paymentLinks').innerHTML = paymentContent;
    jQuery('#paymentMethodsModal').modal('show');
}

// Generate QR Code
async function generateQRCode(upiLink) {
    try {
        const response = await fetch('http://localhost/risexpay/api/v1/imb/create_qr.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                mid: merchantId,
                apikey: apiKey,
                upi_link: upiLink,
                device_type: 'desktop'
            })
        });

        const data = await response.json();

        if (data.status && data.data.qr_link) {
            document.getElementById('qrCodeImage').src = data.data.qr_link;
            jQuery('#paymentMethodsModal').modal('hide');
            jQuery('#qrCodeModal').modal('show');
        } else {
            showAlert('Failed to generate QR code', 'error');
        }
    } catch (err) {
        showAlert('Error generating QR code: ' + err.message, 'error');
    }
}

// Open payment link
function openPaymentLink(url) {
    window.open(url, '_blank');
}

// Show alert
function showAlert(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'info': 'alert-info'
    }[type] || 'alert-info';

    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span>&times;</span>
            </button>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', alertHtml);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        document.querySelector('.alert:last-child')?.remove();
    }, 5000);
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    fetchBalance();
    fetchRecentTransactions();
    
    // Refresh balance every 30 seconds
    setInterval(fetchBalance, 30000);
});
</script>

<?php include 'footer.php' ?>
