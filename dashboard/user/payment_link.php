<?php include 'header.php'; ?>

<div class="main-panel">
    <div class="content-wrapper">

        <div class="card mb-4">
            <div class="card-header">Payment Link</div>

            <div class="card-body">

                <!-- Amount Input -->
                <div class="mb-3">
                    <label>Enter Amount</label>
                    <input type="number" id="amount" class="form-control" placeholder="Enter amount">
                </div>

                <!-- Generate Button -->
                <button id="generateLinkBtn" class="btn btn-primary">
                    Generate Link
                </button>

                <!-- Loader -->
                <div id="loader" style="display:none; margin-top:10px;">
                    Processing...
                </div>

                <!-- Result -->
                <div id="resultSection" style="display:none; margin-top:20px;">

                    <input type="text" id="paymentLink" class="form-control mb-2" readonly>

                    <button class="btn btn-success" onclick="copyLink()">Copy</button>

                    <a href="#" id="payBtn" target="_blank" class="btn btn-warning">
                        Pay Now
                    </a>

                </div>

            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
<script>
document.getElementById("generateLinkBtn").addEventListener("click", function () {

    let amount = document.getElementById("amount").value;

    if (!amount || amount <= 0) {
        alert("Please enter valid amount");
        return;
    }

    document.getElementById("loader").style.display = "block";
    document.getElementById("resultSection").style.display = "none";

    fetch("generate-payment-link.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ amount: amount })
    })
    .then(res => res.json())
    .then(data => {

        document.getElementById("loader").style.display = "none";

        if (data.status) {

            document.getElementById("paymentLink").value = data.payment_link;
            document.getElementById("payBtn").href = data.payment_link;

            document.getElementById("resultSection").style.display = "block";

        } else {
            alert(data.message || "Failed");
        }

    })
    .catch(err => {
        document.getElementById("loader").style.display = "none";
        alert("Error occurred");
        console.error(err);
    });

});

function copyLink() {
    let copyText = document.getElementById("paymentLink");
    navigator.clipboard.writeText(copyText.value);
    alert("Copied!");
}
</script>