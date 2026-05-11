<?php
/**
 * IMB Payment Gateway Configuration
 * All API credentials and endpoints for IMB gateway integration
 */

// IMB API Credentials (UPDATE WITH YOUR ACTUAL CREDENTIALS)
define('IMB_USER_TOKEN', 'e5d63bc27450f86a89942d0264a436fa'); // Replace with your IMB user token
define('IMB_MERCHANT_ID', '7739028390'); // Replace with your merchant ID
define('IMB_API_BASE_URL', 'https://pay.imb.org.in');
define('IMB_API_QR_URL', 'https://api.imbx.in');

// IMB API Endpoints
define('IMB_CREATE_ORDER_URL', IMB_API_BASE_URL . '/api/create-order');
define('IMB_CHECK_STATUS_URL', IMB_API_BASE_URL . '/api/check-order-status');
define('IMB_CREATE_QR_URL', IMB_API_QR_URL . '/api/create-qr-code');

// IMB Status Constants
define('IMB_STATUS_PENDING', 'PENDING');
define('IMB_STATUS_COMPLETED', 'COMPLETED');
define('IMB_STATUS_FAILED', 'FAILED');
define('IMB_SETTLEMENT_STATUS_PENDING', 0);
define('IMB_SETTLEMENT_STATUS_SETTLED', 1);

// Webhook Configuration
define('IMB_WEBHOOK_SECRET', ''); // Add if IMB provides one
define('IMB_WEBHOOK_TIMEOUT', 30); // Seconds

// Polling Configuration (for fallback when webhooks fail)
define('IMB_POLLING_ENABLED', true);
define('IMB_POLLING_INTERVAL', 300); // 5 minutes in seconds
define('IMB_POLLING_MAX_AGE', 86400); // Only poll orders created in last 24 hours

// Transaction Limits
define('IMB_MIN_AMOUNT', 1);
define('IMB_MAX_AMOUNT', 100000);

// API Response Timeout
define('IMB_API_TIMEOUT', 30);

// Enable/Disable Debug Mode
define('IMB_DEBUG_MODE', false); // Set to true for development only

?>
