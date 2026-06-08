<?php
/*
| Redacted Prepared Statement Example
| Demonstrates safe database interaction using MySQLi prepared statements.
*/

$categoryId = (int) ($_POST['category_id'] ?? 0);
$description = trim($_POST['description'] ?? '');
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
    'INSERT INTO service_queries (user_id, category_id, description, created_at)
     VALUES (?, ?, ?, NOW())'
);

$stmt->bind_param('iis', $userId, $categoryId, $description);
$stmt->execute();
