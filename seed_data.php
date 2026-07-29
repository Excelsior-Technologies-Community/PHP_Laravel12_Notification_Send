<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=PHP_Laravel12_Notification_Send', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$hash = password_hash('password', PASSWORD_BCRYPT);

$pdo->exec("INSERT IGNORE INTO users (name, email, password, role, fcm_token, created_at, updated_at) VALUES
('Customer User', 'customer@example.com', '$hash', 'customer', 'fake_token_customer_123', NOW(), NOW()),
('Seller User', 'seller@example.com', '$hash', 'seller', 'fake_token_seller_456', NOW(), NOW())");

$pdo->exec("INSERT IGNORE INTO user_notification_preferences (user_id, notification_type, is_enabled, created_at, updated_at) VALUES
(1, 'all', 1, NOW(), NOW()),
(1, 'promotional', 1, NOW(), NOW()),
(1, 'order', 1, NOW(), NOW()),
(1, 'alert', 0, NOW(), NOW()),
(2, 'all', 1, NOW(), NOW()),
(2, 'promotional', 0, NOW(), NOW()),
(2, 'order', 1, NOW(), NOW()),
(2, 'alert', 1, NOW(), NOW()),
(3, 'all', 1, NOW(), NOW()),
(3, 'promotional', 1, NOW(), NOW()),
(3, 'order', 0, NOW(), NOW()),
(3, 'alert', 1, NOW(), NOW())");

$now = date('Y-m-d H:i:s');
$pdo->exec("INSERT INTO notifications (title, body, image_url, target_type, target_value, click_action, action_buttons, data_payload, status, sent_count, failed_count, read_count, created_by, sent_at, created_at, updated_at) VALUES
('Welcome to Our App', 'Thank you for registering!', 'https://example.com/welcome.jpg', 'all', NULL, '/dashboard', '[{\"label\": \"Get Started\", \"action\": \"get_started\"}]', '{\"source\": \"welcome\"}', 'sent', 3, 0, 2, 1, '$now', DATE_SUB(NOW(), INTERVAL 2 DAY), '$now'),
('Flash Sale!', '50% off on all products', 'https://example.com/flash_sale.jpg', 'role_based', 'customer', '/products?sale=true', '[{\"label\": \"Shop Now\", \"action\": \"shop_now\"}]', '{\"campaign\": \"flash_sale\"}', 'sent', 2, 0, 1, 1, '$now', DATE_SUB(NOW(), INTERVAL 1 DAY), '$now'),
('New Order Received', 'You have order #1234', NULL, 'specific_user', '2', '/orders/5', '[{\"label\": \"View\", \"action\": \"view_order\"}]', '{\"order_id\": 1234}', 'sent', 1, 0, 0, 1, '$now', DATE_SUB(NOW(), INTERVAL 3 HOUR), '$now'),
('System Maintenance', 'App down for maintenance', NULL, 'all', NULL, '/maintenance', NULL, '{\"type\": \"alert\"}', 'sent', 3, 1, 0, 1, '$now', DATE_SUB(NOW(), INTERVAL 5 HOUR), '$now')");

echo "All data inserted successfully!\n";
