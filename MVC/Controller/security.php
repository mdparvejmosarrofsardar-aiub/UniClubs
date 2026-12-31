<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function csrf_check() {
    $token = $_POST['token'] ?? '';
    require_condition(is_string($token) && hash_equals($_SESSION['token'], $token), 'Form expired. Reload and try again.');
}
function role_check($user, $role) {
    require_condition($user && $user['role'] === $role, 'You are not authorized to perform this action.');
}
function club_check($user, $role) {
    role_check($user, $role);
    require_condition($user['club_id'] && $user['club_active'], 'An administrator must assign you to an active club.');
    return (int) $user['club_id'];
}
