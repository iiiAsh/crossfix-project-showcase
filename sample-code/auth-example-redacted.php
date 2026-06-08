<?php
/*
| Redacted Authentication Example
| This is a simplified example only. The full implementation is private.
*/

session_start();
require_once '../app/config/database.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];

    header('Location: /public/dashboard.php');
    exit;
}

header('Location: /public/login.php?error=invalid_login');
exit;
