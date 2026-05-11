
 var paymentProcessed = false;
var interval;

// Get the data attributes from the HTML element
var orderDataElement = document.getElementById('orderData');
var amount = orderDataElement.dataset.amount;
var upi_id = orderDataElement.dataset.upi_id;
var unitId = orderDataElement.dataset.unitid;
var webdynoxnref = orderDataElement.dataset.webdynoxnref;

// var webdynoxnref = 509987120;

var asdasd23 = orderDataElement.dataset.asdasd23;

var directory = orderDataElement.dataset.directory;
var protocol = orderDataElement.dataset.protocol;
var serverName = orderDataElement.dataset.server_name;

var redirect_url = orderDataElement.dataset.redirect_url;


// Construct the base URL
var baseUrl = protocol + serverName + directory;


// Build the UPI URL with JavaScript variables
var orders = `upi://pay?pa=${upi_id}&am=${amount}&pn=${unitId}&tn=${webdynoxnref}&tr=${asdasd23}`;

// console.log(redirect_url);


function startTimer(duration, display) {
var timer = duration, minutes, seconds;
interval = setInterval(function () {
minutes = parseInt(timer / 60, 10);
seconds = parseInt(timer % 60, 10);

minutes = minutes < 10 ? "0" + minutes : minutes;
seconds = seconds < 10 ? "0" + seconds : seconds;

display.textContent = minutes + ":" + seconds;

if (--timer < 0) {
    clearInterval(interval);
    if (!paymentProcessed) {
        Swal.fire({
            title: 'Payment Failed',
            text: 'Time expired. Please try again.',
            icon: 'error'
        }).then(() => {
          // Redirect to failed.php where the status will be updated
          window.location.href = `failed.php?orderId=${webdynoxnref}`;
        });
    }
}
}, 1000);
}



function check() {
    if (paymentProcessed || !interval) {
        clearInterval(interval);
        return;
    }

       $.ajax({
    type: 'POST',
    url: baseUrl + '/status.php',
    data: { 
        PAYID: webdynoxnref,
        amount: amount
    },
    dataType: 'json',  // Expect JSON response
    success: function (data) {
        if (data.result === 'success') {
            const {orderId, timestamp, status, utr } = data;  // Destructure the response
            paymentProcessed = true;
            Swal.fire({
                title: 'Payment Received Successfully ✅',
                text: 'Please wait...',
                icon: 'success'
            }).then(() => {
                // Redirect and include timestamp, status, and UTR in the URL
                window.location.href = `${redirect_url}?orderId=${orderId}&timestamp=${encodeURIComponent(timestamp)}&status=${encodeURIComponent(status)}&utr=${encodeURIComponent(utr)}`;
            });
        } else {
            paymentProcessed = true;
            Swal.fire({
                title: 'Payment Failed',
                icon: 'error'
            }).then(() => {
                window.location.href = `failed.php?orderId=${webdynoxnref}`;
            });
        }
    },
    error: function (xhr, status, error) {
        console.log('AJAX Error:', status, error);
    }
});


}


window.onload = function () {
    var fiveMinutes = 60 * 5,
        display = document.querySelector('#timeout');
    startTimer(fiveMinutes, display);
    check();
    interval = setInterval(check, 5000);

    // Generate QR code
    $('#qr-code').qrcode({
        text: orders,
        width: 120,
        height: 120
    });
};
