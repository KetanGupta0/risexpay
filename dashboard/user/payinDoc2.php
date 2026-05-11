<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Intent Gateway API Docs</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#0b1020;
    color:#fff;
    overflow:hidden;
}

/* Layout */

.wrapper{
    display:flex;
    height:100vh;
}

/* Sidebar */

.sidebar{
    width:280px;
    background:linear-gradient(180deg,#111827,#0f172a);
    border-right:1px solid rgba(255,255,255,0.08);
    padding:25px 20px;
    overflow:auto;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:30px;
}

.logo-icon{
    width:42px;
    height:42px;
    border-radius:12px;
    background:linear-gradient(135deg,#7c3aed,#a855f7);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.logo h2{
    font-size:24px;
}

.search{
    margin-bottom:25px;
}

.search input{
    width:100%;
    height:50px;
    border:none;
    outline:none;
    border-radius:14px;
    background:#151c31;
    color:#fff;
    padding:0 18px;
    font-size:15px;
}

.menu-title{
    color:#94a3b8;
    margin:25px 0 12px;
    font-size:14px;
}

.api-menu{
    list-style:none;
}

.api-menu li{
    margin-bottom:10px;
}

.api-menu a{
    text-decoration:none;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 16px;
    border-radius:14px;
    transition:.3s;
    background:transparent;
}

.api-menu a:hover,
.api-menu .active{
    background:#1e293b;
}

.badge{
    background:#f97316;
    padding:4px 10px;
    border-radius:8px;
    font-size:12px;
    font-weight:600;
}

/* Main */

.main{
    flex:1;
    display:flex;
    overflow:auto;
}

/* Center */

.content{
    flex:1;
    padding:40px;
    overflow:auto;
    background:
    radial-gradient(circle at top right,#4c1d95 0%,transparent 30%),
    #0b1020;
}

.small-title{
    color:#94a3b8;
    margin-bottom:12px;
}

.page-title{
    font-size:56px;
    font-weight:700;
    margin-bottom:30px;
}

.endpoint-box{
    display:flex;
    align-items:center;
    background:#111827;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:18px;
    overflow:hidden;
    margin-bottom:40px;
}

.method{
    background:#f97316;
    padding:14px 22px;
    font-weight:700;
}

.endpoint{
    padding:14px 20px;
    flex:1;
    font-size:18px;
}

.play-btn{
    width:70px;
    height:58px;
    border:none;
    background:#8b5cf6;
    color:#fff;
    font-size:20px;
    cursor:pointer;
}

/* Cards */

.card{
    background:#111827;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:20px;
    padding:28px;
    margin-bottom:25px;
}

.card h3{
    margin-bottom:22px;
    font-size:24px;
}

.param{
    display:flex;
    justify-content:space-between;
    padding:16px 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

.param:last-child{
    border-bottom:none;
}

.param-name{
    color:#60a5fa;
    font-weight:600;
}

.required{
    color:#f59e0b;
    font-size:14px;
}

/* Right Panel */

.code-panel{
    width:480px;
    background:#0f172a;
    border-left:1px solid rgba(255,255,255,0.08);
    padding:25px;
    overflow:auto;
}

.code-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.tabs{
    display:flex;
    gap:20px;
}

.tabs span{
    cursor:pointer;
    color:#94a3b8;
    font-weight:600;
}

.tabs .active{
    color:#8b5cf6;
}

.code-box{
    background:#020617;
    border-radius:20px;
    padding:25px;
    overflow:auto;
}

pre{
    color:#cbd5e1;
    line-height:1.8;
    font-size:14px;
}

.copy-btn{
    margin-top:20px;
    width:100%;
    height:50px;
    border:none;
    border-radius:14px;
    background:#8b5cf6;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}

/* Mobile */

@media(max-width:1100px){

    .sidebar{
        display:none;
    }

    .code-panel{
        display:none;
    }

    .content{
        padding:20px;
    }

    .page-title{
        font-size:40px;
    }

}

</style>
</head>
<body>

<div class="wrapper">

    <!-- Sidebar -->

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">⚡</div>
            <h2>Risexpay</h2>
        </div>

        <div class="search">
            <input type="text" placeholder="Search API..." />
        </div>

        <div class="menu-title">Pay-In API</div>

        <ul class="api-menu">

            <li>
                <a href="#" class="active">
                    Create Intent
                    <span class="badge">POST</span>
                </a>
            </li>
        </ul>

    </aside>

    <!-- Main -->

    <div class="main">

        <!-- Content -->

        <div class="content">

            <div class="small-title">Intent Payment Gateway [V1]</div>

            <h1 class="page-title">Create Intent Order</h1>

            <div class="endpoint-box">

                <div class="method">POST</div>

                <div class="endpoint">
                   /api/v1/paymentintent
                </div>

                <button class="play-btn">▶</button>

            </div>

            <!-- Header -->

            <div class="card">

                <h3>Header Params</h3>

                <div class="param">
                    <div>
                        <div class="param-name">Content-Type</div>
                        <small>application/json</small>
                    </div>
                    <div class="required">required</div>
                </div>

            </div>

            <!-- Body -->

           

                <div class="card">

                    <h3>Body Params</h3>

                    <div class="param">
                        <div class="param-name">mid</div>
                        <div class="required">required</div>
                    </div>

                    <div class="param">
                        <div class="param-name">apikey</div>
                        <div class="required">required</div>
                    </div>

                    <div class="param">
                        <div class="param-name">ref_no</div>
                        <div class="required">required</div>
                    </div>

                    <div class="param">
                        <div class="param-name">amount</div>
                        <div class="required">required</div>
                    </div>

                    <div class="param">
                        <div class="param-name">customer_name</div>
                        <div class="required">required</div>
                    </div>

                    <div class="param">
                        <div class="param-name">redirect_url</div>
                        <div class="required">required</div>
                    </div>

                </div>

            </div>

        </div>

        <!-- Right Code Panel -->

        <div class="code-panel">

            <div class="code-header">

                <h2>Request Example</h2>

                <!-- Tabs -->

                <div class="tabs">
                    <span class="tab active" data-tab="json">JSON</span>
                    <span class="tab" data-tab="php">PHP</span>
                    <span class="tab" data-tab="curl">cURL</span>
                </div>

            </div>

           <!-- Code Box -->

<div class="code-box">

<pre id="code-content">
{
    "mid": "RXPY690656453858",
    "apikey": "your_api_key",
    "ref_no": "RX2562215512",
    "amount": "16",
    "customer_name": "David",
    "redirect_url": "google.com"
}

Response:

{
    "status": 1,
    "result": {
        "payment_url": "https://payment-link.com/pay/abc123",
        "paytm_link": "paytm://upi/pay?...",
        "phonepe_link": "phonepe://pay?...",
        "bhim_link": "upi://pay?..."
    }
}
</pre>

</div>

            <button class="copy-btn">
                Copy Code
            </button>

        </div>

    </div>

</div>
<script>

const codeContent = document.getElementById('code-content');

const tabs = document.querySelectorAll('.tab');

const codes = {

json: `{
    "mid": "RXPY690656453858",
    "apikey": "your_api_key",
    "ref_no": "RX2562215512",
    "amount": "16",
    "customer_name": "David",
    "redirect_url": "google.com"
}

Response:

{
    "status": 1,
    "result": {
        "payment_url": "https://payment-link.com/pay/abc123",
        "paytm_link": "paytm://upi/pay?...",
        "phonepe_link": "phonepe://pay?...",
        "bhim_link": "upi://pay?..."
    }
}`,

php: `?php

$url = "https://yourdomain.com/api/v1/paymentintent";

$data = [
    "mid" => "RXPY690656453858",
    "apikey" => "your_api_key",
    "ref_no" => "RX2562215512",
    "amount" => "16",
    "customer_name" => "David",
    "redirect_url" => "google.com"
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

curl_close($ch);

echo $response;

?;`,

curl: `curl --location 'https://yourdomain.com/api/v1/paymentintent' \\
--header 'Content-Type: application/json' \\
--data '{
    "mid": "RXPY690656453858",
    "apikey": "your_api_key",
    "ref_no": "RX2562215512",
    "amount": "16",
    "customer_name": "David",
    "redirect_url": "google.com"
}'`

};

tabs.forEach(tab => {

    tab.addEventListener('click', () => {

        tabs.forEach(t => t.classList.remove('active'));

        tab.classList.add('active');

        const type = tab.getAttribute('data-tab');

        codeContent.textContent = codes[type];

    });

});

</script>
</body>
</html>