# IMB Payment Gateway Integration - Complete API Documentation

## Table of Contents
1. [Overview](#overview)
2. [Installation & Setup](#installation--setup)
3. [API Endpoints](#api-endpoints)
4. [Webhook Configuration](#webhook-configuration)
5. [Error Handling](#error-handling)
6. [Security](#security)
7. [Postman Collection](#postman-collection)

---

## Overview

This is a complete integration of IMB payment gateway for your RiseXpay platform. The system handles:
- Payment order creation
- Real-time payment status checking
- Webhook processing for instant notifications
- QR code generation for desktop users
- Automatic polling fallback when webhooks fail
- Admin settlement workflow with manual approval

### Key Features
✅ Instant payment processing  
✅ Webhook + Polling fallback  
✅ Admin settlement approval  
✅ Transaction history & reporting  
✅ Activity logging & audit trail  
✅ Support for UPI, Paytm, BHIM payment methods  

---

## Installation & Setup

### Step 1: Create Database Tables
Access the setup script to create tables:
```
http://your-domain.com/api/v1/imb/create_tables.php
```

**Tables created:**
- `imb_orders` - Payment order records
- `imb_activity_log` - Activity audit trail

### Step 2: Configure IMB Credentials
Edit `/api/v1/imb_config.php` and update:
```php
define('IMB_USER_TOKEN', 'your_actual_token_here');
define('IMB_MERCHANT_ID', 'your_merchant_id');
```

### Step 3: Setup Webhook Endpoint
In your IMB merchant dashboard, set webhook URL to:
```
https://your-domain.com/api/v1/imb/webhook.php
```

### Step 4: Setup Polling Cron (Optional but Recommended)
Add to your server's crontab to check missed webhooks every 5 minutes:
```bash
*/5 * * * * /usr/bin/php /var/www/html/risexpay/cron/imb_polling_cron.php
```

---

## API Endpoints

### 1. Create Payment Order

**Endpoint:** `POST /api/v1/imb/create_order.php`

**Purpose:** Create a new payment order and get payment URLs for various payment methods

**Request Body (JSON):**
```json
{
  "mid": "your_merchant_id",
  "apikey": "your_api_key",
  "amount": 100.50,
  "customer_mobile": "9876543210",
  "redirect_url": "https://your-domain.com/dashboard/user/imb_payin.php",
  "remark1": "customer@email.com",
  "remark2": "optional remarks"
}
```

**Response (Success):**
```json
{
  "status": true,
  "message": "Order created successfully",
  "data": {
    "order_id": "ORD_1_1234567890_5678",
    "imb_order_id": "999999991111166",
    "amount": 100.50,
    "payment_url": "https://ekqr.live/d57e63cdf7a39afe...",
    "paytm_link": "paytmmp://cash_wallet?pa=yespay.qtosno9krs6nrb@yesbankltd...",
    "bhim_link": "upi://pay?pa=yespay.qtosno9krs6nrb@yesbankltd...",
    "check_link": "https://check.imb.org.in/quintustech_status/UPIx5lns1765635326",
    "created_at": "2026-05-10 14:30:00"
  }
}
```

**Response (Error):**
```json
{
  "status": false,
  "message": "Invalid amount. Allowed range: ₹1 to ₹100000",
  "order_id": "ORD_1_1234567890_5678"
}
```

**Status Codes:**
- `200` - Order created successfully
- `400` - Invalid request (missing/invalid fields)
- `403` - Invalid merchant ID or API key
- `500` - Server error
- `502` - IMB gateway error

**Field Validation:**
| Field | Type | Required | Validation |
|-------|------|----------|-----------|
| mid | string | Yes | Must exist in newusr table |
| apikey | string | Yes | Must match merchant's api_key |
| amount | float | Yes | Must be between ₹1 and ₹100,000 |
| customer_mobile | string | Yes | Must be exactly 10 digits |
| redirect_url | string | Yes | Valid URL where customer returns |
| remark1 | string | No | Email or identifier (max 255 chars) |
| remark2 | string | No | Additional notes (max 255 chars) |

---

### 2. Check Payment Status

**Endpoint:** `POST /api/v1/imb/check_status.php`

**Purpose:** Check the current status of a payment order (useful for polling)

**Request Body (JSON):**
```json
{
  "mid": "your_merchant_id",
  "apikey": "your_api_key",
  "order_id": "ORD_1_1234567890_5678"
}
```

**Response (Success):**
```json
{
  "status": true,
  "message": "Status fetched successfully",
  "data": {
    "order_id": "ORD_1_1234567890_5678",
    "current_status": "COMPLETED",
    "amount": 100.50,
    "customer_mobile": "9876543210",
    "utr": "UPIx5lns1765635326",
    "transaction_time": "2026-05-10 14:35:22",
    "previous_status": "PENDING",
    "status_changed": true,
    "fetched_at": "2026-05-10 14:36:00"
  }
}
```

**Possible Status Values:**
- `PENDING` - Order created, awaiting payment
- `COMPLETED` - Payment successful
- `FAILED` - Payment failed
- `EXPIRED` - Order expired (>24 hours)

---

### 3. Webhook Receiver

**Endpoint:** `POST /api/v1/imb/webhook.php`

**Purpose:** Receives payment confirmation from IMB gateway

**IMB sends:**
```json
{
  "status": "COMPLETED",
  "message": "Transaction Successfully",
  "result": {
    "txnStatus": "COMPLETED",
    "resultInfo": "Transaction Success",
    "orderId": "9999999911111111",
    "status": "SUCCESS",
    "amount": 10,
    "date": "2024-12-22 20:37:11",
    "utr": "UPIx5lns1765635326",
    "customer_mobile": "9876543210"
  }
}
```

**Our Response:**
```json
{
  "status": true,
  "message": "Webhook processed successfully",
  "order_id": "ORD_1_1234567890_5678",
  "order_status": "COMPLETED",
  "settlement_status": "PENDING_APPROVAL",
  "admin_action_required": true,
  "processed_at": "2026-05-10 14:36:00"
}
```

**Important:** 
- Webhook marks order as COMPLETED but NOT automatically added to wallet
- Admin must manually settle the transaction in admin panel
- This prevents accidental balance updates
- Automatic polling catches missed webhooks every 5 minutes

---

### 4. Generate QR Code

**Endpoint:** `POST /api/v1/imb/create_qr.php`

**Purpose:** Generate QR code from UPI link

**Request Body (JSON):**
```json
{
  "mid": "your_merchant_id",
  "apikey": "your_api_key",
  "upi_link": "upi://pay?pa=yespay.qtosno9krs6nrb@yesbankltd&am=100.00&pn=QuickRecharge&tn=12345&tr=12345",
  "device_type": "desktop"
}
```

**Response (Desktop - QR Code):**
```json
{
  "status": true,
  "message": "QR code generated successfully",
  "device_type": "desktop",
  "data": {
    "qr_link": "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=upi%3A%2F%2F...",
    "qr_image_url": "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=upi%3A%2F%2F...",
    "upi_link": "upi://pay?pa=yespay.qtosno9krs6nrb@yesbankltd...",
    "generated_at": "2026-05-10 14:36:00"
  }
}
```

**Response (Mobile - Direct Links):**
```json
{
  "status": true,
  "message": "Mobile device detected - use payment apps directly",
  "device_type": "mobile",
  "data": {
    "upi_link": "upi://pay?pa=yespay.qtosno9krs6nrb@yesbankltd...",
    "googleplay_upi": "upi://pay?pa=yespay...",
    "phonepe_upi": "upi://pay?pa=yespay...",
    "paytm_link": "paytmmp://cash_wallet?pa=yespay...",
    "bhim_link": "upi://pay?pa=yespay...",
    "apps_available": ["Google Pay", "PhonePe", "Paytm", "BHIM"]
  }
}
```

---

### 5. Get User Transactions (User Dashboard API)

**Endpoint:** `POST /dashboard/user/imb/get_transactions.php`

**Request:**
```json
{
  "mid": "your_merchant_id",
  "apikey": "your_api_key"
}
```

**Response:**
```json
{
  "status": true,
  "message": "Transactions fetched successfully",
  "count": 15,
  "data": [
    {
      "id": 1,
      "order_id": "ORD_1_1234567890_5678",
      "imb_order_id": "999999991111166",
      "amount": 100.50,
      "customer_mobile": "9876543210",
      "status": "COMPLETED",
      "txn_id": "UPIx5lns1765635326",
      "utr": "UPIx5lns1765635326",
      "settled": 1,
      "created_at": "2026-05-10 14:30:00",
      "settled_at": "2026-05-10 15:00:00"
    }
  ]
}
```

---

### 6. Get Settlement Report (User Dashboard API)

**Endpoint:** `POST /dashboard/user/imb/get_settlement_report.php`

**Request:**
```json
{
  "mid": "your_merchant_id",
  "apikey": "your_api_key"
}
```

**Response:**
```json
{
  "status": true,
  "message": "Settlement report fetched successfully",
  "data": {
    "settled": [
      {
        "id": 1,
        "order_id": "ORD_1_1234567890_5678",
        "amount": 100.50,
        "customer_mobile": "9876543210",
        "status": "COMPLETED",
        "created_at": "2026-05-10 14:30:00",
        "settled_at": "2026-05-10 15:00:00"
      }
    ],
    "pending": [
      {
        "id": 2,
        "order_id": "ORD_1_1234567890_5679",
        "amount": 50.00,
        "customer_mobile": "9876543211",
        "status": "COMPLETED",
        "created_at": "2026-05-10 14:35:00",
        "settled": 0
      }
    ],
    "summary": {
      "total_settled_amount": 100.50,
      "total_pending_amount": 50.00,
      "settled_count": 1,
      "pending_count": 1
    }
  }
}
```

---

### 7. Get Settlement Data (Admin API)

**Endpoint:** `GET /dashboard/admin/imb/get_settlement_data.php`

**Response:**
```json
{
  "status": true,
  "message": "Settlement data fetched successfully",
  "data": {
    "pending": [
      {
        "id": 2,
        "usr_id": 1,
        "order_id": "ORD_1_1234567890_5679",
        "usr_name": "John Doe",
        "amount": 50.00,
        "customer_mobile": "9876543211",
        "status": "COMPLETED",
        "created_at": "2026-05-10 14:35:00"
      }
    ],
    "settled_today": [...],
    "settled": { "count": 10, "total": 1500.00 },
    "failed": { "count": 2 }
  }
}
```

---

### 8. Settle Transaction (Admin API)

**Endpoint:** `POST /dashboard/admin/imb/settle_transaction.php`

**Request:**
```json
{
  "transaction_id": 2
}
```

**Response:**
```json
{
  "status": true,
  "message": "Transaction settled successfully",
  "data": {
    "transaction_id": 2,
    "settled_at": "2026-05-10 15:30:00",
    "amount": 50.00,
    "user_id": 1
  }
}
```

---

### 9. Settle Multiple Transactions (Admin API)

**Endpoint:** `POST /dashboard/admin/imb/settle_bulk.php`

**Request:**
```json
{
  "transaction_ids": [2, 3, 4, 5]
}
```

**Response:**
```json
{
  "status": true,
  "message": "Bulk settlement completed",
  "settled_count": 4,
  "failed_count": 0
}
```

---

## Webhook Configuration

### Setup in IMB Dashboard
1. Login to IMB merchant dashboard
2. Go to Settings → Webhooks
3. Add webhook URL:
   ```
   https://your-domain.com/api/v1/imb/webhook.php
   ```
4. Select events:
   - Payment Completed
   - Payment Failed

### Webhook Flow
```
IMB Payment System
        ↓
   Payment Completed
        ↓
   Send Webhook POST
        ↓
   Our Webhook Handler
        ↓
   Update Order Status to COMPLETED
        ↓
   Mark as PENDING_SETTLEMENT (settled=0)
        ↓
   Admin must manually settle in admin panel
        ↓
   Order marked as settled=1
        ↓
   Money added to wallet balance
```

### Webhook Retry Policy
- IMB will retry failed webhooks automatically
- Our polling cron catches missed webhooks every 5 minutes
- All webhook data is logged in `imb_webhook_YYYY-MM-DD.log`

### Webhook Response Codes
- `200` - Successfully processed
- `400` - Invalid request
- `403` - Unauthorized
- `404` - Order not found

---

## Error Handling

### Common Error Codes

| Code | Message | Solution |
|------|---------|----------|
| 400 | Missing required fields | Verify all fields are sent |
| 400 | Invalid amount | Amount must be ₹1 - ₹100,000 |
| 400 | Invalid mobile number | Must be 10 digits |
| 403 | Invalid merchant ID or API key | Check credentials in config |
| 404 | Order not found | Verify order_id is correct |
| 502 | IMB gateway error | Retry after 1 minute |
| 500 | Server error | Check server logs |

### Error Response Format
```json
{
  "status": false,
  "message": "Detailed error message",
  "order_id": "ORD_1_1234567890_5678"
}
```

### Retry Strategy
1. **Immediate retry** (3 times) for network errors
2. **Exponential backoff** (1s, 5s, 10s) for 502/503 errors
3. **Polling fallback** every 5 minutes via cron for webhook failures

---

## Security

### Security Features
✅ API key validation on every request  
✅ Merchant ID verification  
✅ IP whitelisting support (future)  
✅ Webhook data validation  
✅ Duplicate transaction prevention  
✅ Activity logging for audit trail  
✅ Session-based admin access  

### Best Practices

1. **Never expose API keys in client-side code**
   ```javascript
   // ❌ WRONG - expose to frontend
   const apikey = '<?php echo $_SESSION['api_key']; ?>';
   
   // ✅ RIGHT - handle on backend
   // Store in session, never output to HTML
   ```

2. **Always use HTTPS**
   ```
   https://your-domain.com/api/v1/imb/create_order.php
   ```

3. **Validate webhook signatures** (if IMB provides)
   ```php
   // In imb_config.php
   define('IMB_WEBHOOK_SECRET', 'your_secret_key');
   ```

4. **Rotate API keys periodically**
   - Update in both IMB dashboard and imb_config.php

5. **Monitor activity logs**
   - Check `/logs/imb_activity_log` for suspicious patterns
   - Review webhook logs daily

---

## Postman Collection

### Import Instructions

1. Download the Postman collection JSON (provided below)
2. Open Postman
3. Click "Import" → "Choose Files"
4. Select the JSON file
5. Set environment variables (see below)

### Environment Variables Setup

In Postman, create an environment with these variables:

```json
{
  "base_url": "https://your-domain.com",
  "mid": "your_merchant_id",
  "apikey": "your_api_key",
  "amount": "100.50",
  "customer_mobile": "9876543210",
  "order_id": "ORD_1_1234567890_5678"
}
```

### Collection JSON

```json
{
  "info": {
    "name": "IMB Payment Gateway Integration",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "1. Create Payment Order",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"mid\": \"{{mid}}\", \"apikey\": \"{{apikey}}\", \"amount\": {{amount}}, \"customer_mobile\": \"{{customer_mobile}}\", \"redirect_url\": \"{{base_url}}/dashboard/user/imb_payin.php\", \"remark1\": \"test@email.com\", \"remark2\": \"Postman test\"}"
        },
        "url": {
          "raw": "{{base_url}}/api/v1/imb/create_order.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["api", "v1", "imb", "create_order.php"]
        }
      }
    },
    {
      "name": "2. Check Payment Status",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"mid\": \"{{mid}}\", \"apikey\": \"{{apikey}}\", \"order_id\": \"{{order_id}}\"}"
        },
        "url": {
          "raw": "{{base_url}}/api/v1/imb/check_status.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["api", "v1", "imb", "check_status.php"]
        }
      }
    },
    {
      "name": "3. Generate QR Code",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"mid\": \"{{mid}}\", \"apikey\": \"{{apikey}}\", \"upi_link\": \"upi://pay?pa=yespay.qtosno9krs6nrb@yesbankltd&am=100.00&pn=RiseXpay&tn=12345\", \"device_type\": \"desktop\"}"
        },
        "url": {
          "raw": "{{base_url}}/api/v1/imb/create_qr.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["api", "v1", "imb", "create_qr.php"]
        }
      }
    },
    {
      "name": "4. Get User Transactions",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"mid\": \"{{mid}}\", \"apikey\": \"{{apikey}}\"}"
        },
        "url": {
          "raw": "{{base_url}}/dashboard/user/imb/get_transactions.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["dashboard", "user", "imb", "get_transactions.php"]
        }
      }
    },
    {
      "name": "5. Get Settlement Report",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"mid\": \"{{mid}}\", \"apikey\": \"{{apikey}}\"}"
        },
        "url": {
          "raw": "{{base_url}}/dashboard/user/imb/get_settlement_report.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["dashboard", "user", "imb", "get_settlement_report.php"]
        }
      }
    },
    {
      "name": "6. Admin - Get Settlement Data",
      "request": {
        "method": "GET",
        "header": [],
        "url": {
          "raw": "{{base_url}}/dashboard/admin/imb/get_settlement_data.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["dashboard", "admin", "imb", "get_settlement_data.php"]
        }
      }
    },
    {
      "name": "7. Admin - Settle Single Transaction",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"transaction_id\": 1}"
        },
        "url": {
          "raw": "{{base_url}}/dashboard/admin/imb/settle_transaction.php",
          "protocol": "https",
          "host": ["{{base_url}}"],
          "path": ["dashboard", "admin", "imb", "settle_transaction.php"]
        }
      }
    }
  ]
}
```

---

## User Dashboard Pages

### Available Pages

1. **Load Wallet / Make Payment**
   - URL: `/dashboard/user/imb_payin.php`
   - Features: Payment form, balance display, payment method selection

2. **Transaction History**
   - URL: `/dashboard/user/imb_transactions.php`
   - Features: Filterable transaction list, export to CSV, transaction details

3. **Settlement Report**
   - URL: `/dashboard/user/imb_settlement.php`
   - Features: Settlement summary, pending transactions, receipt generation

---

## Admin Dashboard Page

### Settlement Management
- URL: `/dashboard/admin/imb_settlement.php`
- Features:
  - View pending settlements
  - Settle transactions individually or in bulk
  - View settled today summary
  - Real-time statistics

---

## Monitoring & Logs

### Log Files
- **Webhooks:** `/logs/imb_webhook_YYYY-MM-DD.log`
- **Polling:** `/logs/imb_polling_YYYY-MM-DD.log`
- **API requests:** Database table `imb_activity_log`

### Monitoring Dashboard
Check these tables for health:
```sql
-- Check pending settlements
SELECT COUNT(*) as pending_count, SUM(amount) as pending_amount
FROM imb_orders 
WHERE status = 'COMPLETED' AND settled = 0;

-- Check failed transactions
SELECT * FROM imb_orders WHERE status = 'FAILED';

-- Check activity
SELECT * FROM imb_activity_log ORDER BY created_at DESC LIMIT 100;
```

---

## Troubleshooting

### Issue: Webhooks not received
**Solution:**
1. Check webhook URL in IMB dashboard
2. Verify SSL certificate is valid
3. Check server logs for errors
4. Polling cron should catch within 5 minutes
5. Check `imb_webhook_` log files

### Issue: Transactions not settling
**Solution:**
1. Admin must manually settle in `/dashboard/admin/imb_settlement.php`
2. Check `imb_orders` table for `settled=0` records
3. Verify no database errors in logs

### Issue: QR code generation fails
**Solution:**
1. Check internet connection to IMB QR API
2. Verify UPI link format is correct
3. For mobile, direct payment links are used instead

---

## Support & Contact

For integration support:
- Email: support@risexpay.com
- Documentation: Check readme files in each folder
- Logs: Located in `/logs/` directory

---

**Last Updated:** May 10, 2026  
**Version:** 1.0.0  
**Status:** Production Ready
