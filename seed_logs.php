<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=PHP_Laravel12_Notification_Send', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$logs = [
    [1, 2, 'sent', '{"name": "projects/xxx/messages/1"}', '2026-07-29 10:30:00', '2026-07-29 10:30:05'],
    [1, 3, 'sent', '{"name": "projects/xxx/messages/2"}', '2026-07-29 10:30:00', '2026-07-29 10:30:03'],
    [2, 2, 'sent', '{"name": "projects/xxx/messages/3"}', '2026-07-29 15:00:00', NULL],
    [3, 2, 'sent', '{"name": "projects/xxx/messages/4"}', '2026-07-29 14:00:00', '2026-07-29 14:00:10'],
    [4, 1, 'sent', '{"name": "projects/xxx/messages/5"}', '2026-07-29 19:00:00', NULL],
    [4, 2, 'failed', '{"error": {"message": "Unregistered"}}', '2026-07-29 19:00:00', NULL],
    [4, 3, 'sent', '{"name": "projects/xxx/messages/6"}', '2026-07-29 19:00:00', NULL],
];

$stmt = $pdo->prepare("INSERT INTO notification_logs (notification_id, user_id, status, fcm_response, delivered_at, read_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");

foreach ($logs as $log) {
    $stmt->execute($log);
}

echo "Notification logs inserted successfully!\n";
