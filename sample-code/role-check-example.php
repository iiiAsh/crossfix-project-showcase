<?php
/*
| Redacted Role-Based Access Example
| This demonstrates the logic pattern without exposing the full project code.
*/

function require_role(string $requiredRole): void
{
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header('Location: /public/login.php');
        exit;
    }

    if ($_SESSION['role'] !== $requiredRole) {
        http_response_code(403);
        echo 'Access denied.';
        exit;
    }
}

// Example usage:
// require_role('admin');
