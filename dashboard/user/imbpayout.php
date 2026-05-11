<?php include 'header.php'; ?>
<style>
.mobile-only {
    display: none;
}

@media (max-width: 768px) {
    .mobile-only {
        display: inline-block;
    }
}
</style>
<div class="main-panel">
    <div class="content-wrapper">

        <div class="card mb-4">
            <div class="card-header">Make a Payment</div>

            <div class="card-body">

                <form id="paymentForm">
                    
                    <div class="mb-3">
                        <label>Enter Amount</label>
                        <input type="number" id="amount" class="form-control" placeholder="Enter amount" name="amount" min="1" step="0.01" required>
                    </div>
                    
                    <button class="btn btn-primary" type="submit">
                        Create Order
                    </button>

                </form>

                <!-- Loader -->
                <div id="loader" style="display:none; margin-top:10px;">
                    Processing...
                </div>

                <!-- Result -->
                <div id="resultSection" style="display:none; margin-top:20px;">

                    <label>Payment Link</label>
                    <input type="text" id="paymentLink" class="form-control mb-2" readonly>
                
                    <button class="btn btn-success mb-2" onclick="copyLink()">Copy</button>
                
                    <br>
                
                    <!-- Buttons -->
                    <a href="#" id="payBtn" target="_blank" class="btn btn-warning m-1">Open QR</a>
                
                    <a href="#" id="paytmBtn" class="btn btn-primary m-1 d-block d-md-none">Paytm</a>

                    <a href="#" id="phonepeBtn" class="btn btn-info m-1 d-block d-md-none">PhonePe</a>
                    
                    <a href="#" id="bhimBtn" class="btn btn-dark m-1 d-block d-md-none">BHIM UPI</a>
                
                    <!--<a href="#" id="statusBtn" target="_blank" class="btn btn-secondary m-1">Check Status</a>-->
                
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.getElementById("paymentForm").addEventListener("submit", function(e) {
    e.preventDefault();

    document.getElementById("loader").style.display = "block";
    document.getElementById("resultSection").style.display = "none";

    let formData = new FormData(this);

    fetch("imb/create-order.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
.then(text => {
    console.log("RAW:", text);

    let data;
    try {
        data = JSON.parse(text);
    } catch (e) {
        console.error("JSON Parse Error", e);
        throw new Error("Invalid JSON");
    }

    document.getElementById("loader").style.display = "none";

    if (data.status == 1) {

        let res = data.result;

        document.getElementById("resultSection").style.display = "block";

        document.getElementById("paymentLink").value = res.payment_url;
        document.getElementById("payBtn").href = res.payment_url;
        document.getElementById("paytmBtn").href = res.paytm_link;
        document.getElementById("phonepeBtn").href = res.phonepe_link;
        document.getElementById("bhimBtn").href = res.bhim_link;

    } else {
        alert(data.message);
    }
})
.catch(err => {
    document.getElementById("loader").style.display = "none";
    alert("Something went wrong");
    console.error("FINAL ERROR:", err);
});
});

function copyLink() {
    let copyText = document.getElementById("paymentLink");
    copyText.select();
    document.execCommand("copy");
    alert("Copied!");
}
</script>

<?php include 'footer.php'; ?>