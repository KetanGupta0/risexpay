<?php include'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

/* Unique color themes */
.card-pan   { border-top: 5px solid #ff8f6b; }
.card-aadhaar { border-top: 5px solid #4e9bff; }
.card-bank  { border-top: 5px solid #54d28a; }
.card-upi   { border-top: 5px solid #b86bff; }
.card-gst   { border-top: 5px solid #ffa534; }

/* Icons theme matching */
.icon-pan { background: #ff8f6b; }
.icon-aadhaar { background: #4e9bff; }
.icon-bank { background: #54d28a; }
.icon-upi { background: #b86bff; }
.icon-gst { background: #ffa534; }

/* Grid stays same */
.verify-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

.verify-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: 0.2s ease;
}

.verify-card:hover {
    transform: translateY(-3px);
}

.verify-icon {
    height: 55px;
    width: 55px;
    background: #ff8f6b;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 22px;
}

.verify-title {
    margin-top: 12px;
    font-size: 22px;
    font-weight: 700;
}

.verify-text {
    margin-top: 5px;
    font-size: 14px;
    color: #555;
}

.verify-input-box {
    margin-top: 18px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.verify-input {
    flex: 1;
    padding: 12px 15px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 15px;
    outline: none;
}

.verify-btn {
    padding: 12px 22px;
    background: #ff8f6b;
    border: none;
    color: white;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.2s;
}

.verify-btn:hover {
    background: #ff794c;
}

</style>

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            
          <div class="card">
    <div class="card-header">All Verification</div>

            <div class="p-3">
    <div class="verify-grid">

        <!-- PAN -->
        <div class="verify-card card-pan">
            <div class="verify-icon icon-pan">
                <i class="fas fa-id-card"></i>
            </div>

            <h4 class="verify-title">Verify PAN</h4>
            <p class="verify-text">Verify a PAN for basic holder information.</p>

            <div class="verify-input-box">
                <input type="text" class="verify-input"
                       id="panNumber"
                       maxlength="10"
                       placeholder="ABCDE1234F"
                       oninput="this.value = this.value.toUpperCase()">
                <button class="verify-btn" onclick="verifyPAN()">Verify</button>
            </div>

            <div id="panResultCard" style="
                display:none;
                background:white;
                padding:15px;
                margin-top:15px;
                border-radius:10px;
                box-shadow:0 2px 10px rgba(0,0,0,0.08);
            ">
                <h5 id="panStatus" style="margin-bottom:10px; font-weight:700;"></h5>
                <p><strong>PAN:</strong> <span id="resPan"></span></p>
                <p><strong>Name:</strong> <span id="resName"></span></p>
                <p><strong>Category:</strong> <span id="resCategory"></span></p>
            </div>
        </div>

        <!-- Aadhaar -->
        <div class="verify-card card-aadhaar">
            <div class="verify-icon icon-aadhaar">
                <i class="fas fa-user-shield"></i>
            </div>

            <h4 class="verify-title">Verify Aadhaar</h4>
            <p class="verify-text">Confirm identity using Aadhaar number.</p>

            <div class="verify-input-box">
                <input type="text" class="verify-input" placeholder="XXXX-XXXX-XXXX">
                <button class="verify-btn">Verify</button>
            </div>
        </div>

        <!-- BANK ACCOUNT -->
        <div class="verify-card card-bank">
            <div class="verify-icon icon-bank">
                <i class="fas fa-university"></i>
            </div>

            <h4 class="verify-title">Bank Account Verify</h4>
            <p class="verify-text">Verify bank account + IFSC instantly.</p>

            <div class="verify-input-box">
                <input type="text" class="verify-input" placeholder="Account Number">
            </div>

            <div class="verify-input-box" style="margin-top:10px;">
                <input type="text" class="verify-input" placeholder="IFSC Code">
                <button class="verify-btn">Verify</button>
            </div>
        </div>

        <!-- UPI -->
        <div class="verify-card card-upi">
            <div class="verify-icon icon-upi">
                <i class="fas fa-mobile-alt"></i>
            </div>

            <h4 class="verify-title">UPI Verify</h4>
            <p class="verify-text">Instant UPI VPA verification.</p>

            <div class="verify-input-box">
                <input type="text" class="verify-input" placeholder="username@bank">
                <button class="verify-btn">Verify</button>
            </div>
        </div>

        <!-- GST -->
        <div class="verify-card card-gst">
            <div class="verify-icon icon-gst">
                <i class="fas fa-file-invoice"></i>
            </div>

            <h4 class="verify-title">Verify GST</h4>
            <p class="verify-text">Get registered company GST details.</p>

            <div class="verify-input-box">
                <input type="text" class="verify-input" placeholder="22AAAAA0000A1Z5">
                <button class="verify-btn">Verify</button>
            </div>
        </div>

    </div>
</div>

            
            
        </div>

            
        </div>
        
<?php include'footer.php' ?>


  
    
 <script>
function verifyPAN() {
    const pan = document.getElementById("panNumber").value.trim();
    const card = document.getElementById("panResultCard");
    const statusBox = document.getElementById("panStatus");

    // validation check
    const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]$/;

    if (!panRegex.test(pan)) {
        card.style.display = "block";
        statusBox.innerHTML = "❌ Invalid PAN format";
        document.getElementById("resPan").innerHTML = "";
        document.getElementById("resName").innerHTML = "";
        document.getElementById("resCategory").innerHTML = "";
        return;
    }

    card.style.display = "block";
    statusBox.innerHTML = "⏳ Verifying...";

    fetch("verify/verify_pan.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ pan: pan })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status_code === 200) {
            statusBox.innerHTML = "✅ PAN Found (Valid)";
            document.getElementById("resPan").innerHTML = data.data.pan_number;
            document.getElementById("resName").innerHTML = data.data.full_name;
            document.getElementById("resCategory").innerHTML = 
                data.data.category.charAt(0).toUpperCase() + data.data.category.slice(1);
        } else {
            statusBox.innerHTML = "❌ PAN not found";
            document.getElementById("resPan").innerHTML = "";
            document.getElementById("resName").innerHTML = "";
            document.getElementById("resCategory").innerHTML = "";
        }
    })
    .catch(err => {
        statusBox.innerHTML = "❌ Something went wrong";
    });
}
</script>


    
    