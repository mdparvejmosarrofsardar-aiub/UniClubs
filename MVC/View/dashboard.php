<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
if ($user['role'] === 'student') {
    require __DIR__ . '/student_dashboard.php';
} elseif ($user['role'] === 'executive') {
    require __DIR__ . '/executive_dashboard.php';
} elseif ($user['role'] === 'advisor') {
    require __DIR__ . '/advisor_dashboard.php';
} elseif ($user['role'] === 'admin') {
    require __DIR__ . '/admin_dashboard.php';
}
