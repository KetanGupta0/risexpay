<?php
// professional-wip-landing.php
// Save this file as index.php and place it at your web root. Requires PHP-enabled server.
$domain = $_SERVER['HTTP_HOST'] ?? 'https://risexpay.in/';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($domain); ?> — Site Coming Soon</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Fullscreen centered layout */
    html, body {
      height: 100%;
      background: linear-gradient(135deg, #0f172a 0%, #0b1220 100%);
      color: #e6eef8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .center-wrap {
      min-height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    .card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.06);
      backdrop-filter: blur(6px);
      max-width: 760px;
      width: 100%;
      box-shadow: 0 6px 30px rgba(2,6,23,0.6);
    }
    .meta { color: rgba(230,238,248,0.7); }
    .brand { font-weight: 600; letter-spacing: 0.2px; }
    .spinner-big { width: 3.6rem; height: 3.6rem; }
    .muted-small { color: rgba(230,238,248,0.65); font-size: .95rem; }
  </style>
</head>
<body>
  <div class="center-wrap">
    <div class="card p-4 p-md-5 rounded-4">
      <div class="d-flex align-items-center gap-4">
        <div class="d-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-circle p-3">
          <!-- Bootstrap spinner -->
          <div class="spinner-border text-light spinner-big" role="status" aria-hidden="true">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
        <div class="flex-grow-1">
          <h1 class="h4 mb-1"><?php echo htmlspecialchars($domain); ?> is live</h1>
          <p class="meta mb-2">We're polishing the site — small updates are still underway.</p>
          <p class="muted-small">Thank you for visiting. Please try again a little later. If you need immediate assistance, contact us below.</p>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="mailto:official@rockypayz.shop" class="btn btn-primary btn-sm">Contact support</a>
            <a href="#" class="btn btn-outline-light btn-sm" id="refreshBtn">Try again</a>
          </div>
        </div>
      </div>

      <hr class="my-4" style="border-color: rgba(255,255,255,0.04);">

      <div class="d-flex justify-content-between align-items-center small">
        <div class="meta">Status: <span id="statusText">Work in progress</span></div>
        <div class="meta">Updated: <span id="timeText"><?php echo date('F j, Y, H:i T'); ?></span></div>
      </div>
    </div>
  </div>

  <!-- Optional JS: Bootstrap bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Small UX: refresh button attempts a soft reload and shows a brief animation
    document.getElementById('refreshBtn').addEventListener('click', function (e) {
      e.preventDefault();
      const btn = this;
      btn.classList.add('disabled');
      btn.textContent = 'Checking...';
      // Simulate a quick check (no background polling or server requests)
      setTimeout(() => {
        btn.classList.remove('disabled');
        btn.textContent = 'Try again';
        // update the time stamp to indicate a new check
        const d = new Date();
        document.getElementById('timeText').textContent = d.toLocaleString();
      }, 900);
    });

    // Accessibility: keyboard focus styles
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        const focused = document.activeElement;
        if (focused && focused.id === 'refreshBtn') focused.click();
      }
    });
  </script>
</body>
</html>
