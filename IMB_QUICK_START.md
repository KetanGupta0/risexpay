# IMB Payment Gateway Integration - QUICK START

## ⚡ 5-Minute Setup

### 1. Update Configuration
Edit `/api/v1/imb_config.php`:
```php
define('IMB_USER_TOKEN', 'your_actual_token');
define('IMB_MERCHANT_ID', 'your_merchant_id');
```

### 2. Create Tables
Open in browser:
```
https://your-domain.com/api/v1/imb/create_tables.php
```

### 3. Configure Webhook
In IMB merchant dashboard:
- Webhook URL: `https://your-domain.com/api/v1/imb/webhook.php`
- Events: Payment Completed, Payment Failed

### 4. Setup Cron (Optional but Recommended)
```bash
*/5 * * * * /usr/bin/php /var/www/html/risexpay/cron/imb_polling_cron.php
```

### 5. Test It
```bash
# Using Postman or cURL - see IMB_API_DOCUMENTATION.md
curl -X POST https://your-domain.com/api/v1/imb/create_order.php \
  -H "Content-Type: application/json" \
  -d '{"mid":"mid","apikey":"key","amount":100,"customer_mobile":"9876543210","redirect_url":"https://your-domain.com"}'
```

---

## 📍 Important Files

| File | Purpose |
|------|---------|
| `/api/v1/imb_config.php` | **UPDATE THIS FIRST** - Your credentials |
| `/api/v1/imb/create_order.php` | Create payment orders |
| `/api/v1/imb/webhook.php` | Receives webhook notifications |
| `/dashboard/user/imb_payin.php` | User: Load wallet interface |
| `/dashboard/user/imb_transactions.php` | User: View transactions |
| `/dashboard/user/imb_settlement.php` | User: Settlement report |
| `/dashboard/admin/imb_settlement.php` | Admin: Settle transactions |
| `/cron/imb_polling_cron.php` | Auto-check missed webhooks |

---

## 🔑 Database Tables

```sql
-- See transaction status
SELECT * FROM imb_orders ORDER BY created_at DESC LIMIT 10;

-- See activity log
SELECT * FROM imb_activity_log ORDER BY created_at DESC LIMIT 20;

-- Count pending settlements
SELECT COUNT(*), SUM(amount) FROM imb_orders WHERE settled=0 AND status='COMPLETED';
```

---

## 🧪 Testing

### Test Payment Flow
1. Visit: `/dashboard/user/imb_payin.php`
2. Enter amount (e.g., ₹100)
3. Enter mobile number
4. Click "Generate Payment Link"
5. Click "Payment Link" (opens IMB payment)
6. Complete test payment with IMB
7. Webhook/polling should update order to COMPLETED
8. Check: `/dashboard/admin/imb_settlement.php`
9. Admin settles the transaction
10. Verify balance in `/api/v1/CheckBalance.php`

---

## 📊 User Dashboards

### Load Wallet Page
- **URL:** `/dashboard/user/imb_payin.php`
- **Features:** Create payment orders, QR codes, payment links

### Transaction History
- **URL:** `/dashboard/user/imb_transactions.php`
- **Features:** Filter, export, view details

### Settlement Report
- **URL:** `/dashboard/user/imb_settlement.php`
- **Features:** Settled vs pending, timeline, export

---

## 🎛️ Admin Dashboard

### Settlement Management
- **URL:** `/dashboard/admin/imb_settlement.php`
- **Features:** View pending, settle single/bulk, statistics

---

## 🔍 Monitoring

### Check Webhooks
```bash
tail -f /var/www/html/risexpay/logs/imb_webhook_$(date +%Y-%m-%d).log
```

### Check Polling
```bash
tail -f /var/www/html/risexpay/logs/imb_polling_$(date +%Y-%m-%d).log
```

### Database Queries
```sql
-- Pending settlements
SELECT id, order_id, amount, status, settled FROM imb_orders 
WHERE status='COMPLETED' AND settled=0 LIMIT 10;

-- Today's transactions
SELECT COUNT(*) as count, SUM(amount) as total FROM imb_orders 
WHERE DATE(created_at) = CURDATE();
```

---

## ⚠️ Common Issues

### "Tables not created"
```bash
# Run manually:
php /var/www/html/risexpay/api/v1/imb/create_tables.php
```

### "Webhook not working"
```bash
# Check if URL is accessible:
curl -X POST https://your-domain.com/api/v1/imb/webhook.php -d "test=1"

# Check webhook logs:
tail /var/www/html/risexpay/logs/imb_webhook_*.log
```

### "Balance not updating"
```bash
# Check if transaction settled:
SELECT settled FROM imb_orders WHERE order_id='YOUR_ORDER_ID';

# Admin must settle it:
# Visit /dashboard/admin/imb_settlement.php
```

---

## 🚀 Launch Checklist

- [ ] Credentials updated
- [ ] Tables created
- [ ] Webhook URL set
- [ ] Cron job added
- [ ] Test payment completed
- [ ] Admin settlement works
- [ ] Balance updates correctly
- [ ] Logs being written

---

## 📖 Full Documentation

- **API Docs:** `IMB_API_DOCUMENTATION.md`
- **Checklist:** `IMPLEMENTATION_CHECKLIST.md`
- **Summary:** `IMB_INTEGRATION_SUMMARY.md`

---

## 🆘 Support

### Check These First
1. Logs in `/logs/` directory
2. Database: `imb_orders` and `imb_activity_log`
3. Config: `/api/v1/imb_config.php` credentials
4. IMB dashboard: Webhook URL and credentials

### Contact
- Technical: Check logs first
- IMB Support: For gateway issues
- Your Dev Team: For custom issues

---

**Version:** 1.0.0 | **Status:** ✅ Ready | **Date:** May 10, 2026
