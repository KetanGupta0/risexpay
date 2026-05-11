<?php
/**
 * IMB Orders Table Creation Script
 * Run this once to create the imb_orders table
 * Access: /api/v1/imb/create_tables.php
 */

include '../connection.php';

// Check if tables already exist
$check_table = "SHOW TABLES LIKE 'imb_orders'";
$result = $conn->query($check_table);

if ($result->num_rows > 0) {
    die("Table 'imb_orders' already exists. No action needed.");
}

// Create IMB Orders Table
$sql_imb_orders = "
CREATE TABLE `imb_orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `usr_id` INT(11) NOT NULL COMMENT 'User ID from newusr table',
  `order_id` VARCHAR(100) NOT NULL UNIQUE COMMENT 'Unique order ID for this transaction',
  `imb_order_id` VARCHAR(100) UNIQUE COMMENT 'Order ID returned by IMB API',
  `amount` DECIMAL(12, 2) NOT NULL COMMENT 'Transaction amount in INR',
  `customer_mobile` VARCHAR(20) NOT NULL COMMENT 'Customer mobile number',
  `payment_url` VARCHAR(500) COMMENT 'Payment URL from IMB',
  `paytm_link` VARCHAR(500) COMMENT 'Paytm payment link',
  `bhim_link` VARCHAR(500) COMMENT 'BHIM UPI link',
  `check_link` VARCHAR(500) COMMENT 'Check status link',
  `qr_code_link` VARCHAR(500) COMMENT 'QR code image link',
  `status` ENUM('PENDING', 'COMPLETED', 'FAILED', 'EXPIRED') DEFAULT 'PENDING' COMMENT 'Transaction status',
  `txn_id` VARCHAR(100) COMMENT 'IMB Transaction ID',
  `utr` VARCHAR(50) COMMENT 'Unique Transaction Reference',
  `remark1` VARCHAR(255) COMMENT 'Email or custom remark 1',
  `remark2` VARCHAR(255) COMMENT 'Custom remark 2',
  `settled` TINYINT(1) DEFAULT 0 COMMENT '0=Not Settled, 1=Settled and added to wallet',
  `webhook_received` TINYINT(1) DEFAULT 0 COMMENT '1=Webhook received from IMB',
  `webhook_response` LONGTEXT COMMENT 'Full webhook response from IMB',
  `api_request` LONGTEXT COMMENT 'API request sent to IMB',
  `api_response` LONGTEXT COMMENT 'API response from IMB',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `settled_at` TIMESTAMP NULL COMMENT 'When this transaction was settled by admin',
  
  KEY `idx_usr_id` (`usr_id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_imb_order_id` (`imb_order_id`),
  KEY `idx_status` (`status`),
  KEY `idx_settled` (`settled`),
  KEY `idx_created_at` (`created_at`),
  
  CONSTRAINT `fk_imb_orders_usr_id` FOREIGN KEY (`usr_id`) REFERENCES `newusr` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='IMB Payment Gateway Orders';
";

if ($conn->query($sql_imb_orders) === TRUE) {
    echo "✓ Table 'imb_orders' created successfully.<br>";
} else {
    echo "✗ Error creating 'imb_orders' table: " . $conn->error . "<br>";
}

// Create Activity Log Table for IMB
$sql_imb_activity = "
CREATE TABLE `imb_activity_log` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `usr_id` INT(11) COMMENT 'User ID',
  `order_id` VARCHAR(100) COMMENT 'Order ID',
  `action` VARCHAR(50) COMMENT 'Action performed: webhook_received, polling_check, settled, failed',
  `ip_address` VARCHAR(45) COMMENT 'User IP address',
  `details` LONGTEXT COMMENT 'Additional details',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  KEY `idx_usr_id` (`usr_id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='IMB Activity Audit Log';
";

if ($conn->query($sql_imb_activity) === TRUE) {
    echo "✓ Table 'imb_activity_log' created successfully.<br>";
} else {
    echo "✗ Error creating 'imb_activity_log' table: " . $conn->error . "<br>";
}

echo "<br><strong>✓ IMB Payment Tables Created Successfully!</strong><br>";
echo "Next Steps:<br>";
echo "1. Update IMB_USER_TOKEN and IMB_MERCHANT_ID in /api/v1/imb_config.php<br>";
echo "2. Test the IMB Create Order API: /api/v1/imb/create_order.php<br>";
echo "3. Delete this file for security purposes<br>";

$conn->close();
?>
