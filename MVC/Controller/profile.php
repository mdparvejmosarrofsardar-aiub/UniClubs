<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_profile_action($conn, $user, $action) {
    if ($action === 'update_profile') {
        model_save_profile($conn, field('name', 100), field('department', 100), $user['id']);
    } elseif ($action === 'change_password') {
        $old = $_POST['current_password'] ?? '';
        $password = $_POST['password'] ?? '';
        require_condition(is_string($old) && password_verify($old, $user['password_hash']), 'Current password is incorrect.');
        require_condition(valid_password($password) && $password===($_POST['confirm_password'] ?? null), 'New password is invalid or does not match.');
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        model_save_password($conn, $newHash, $user['id']);
        session_regenerate_id(true);
        $_SESSION['password_version'] = hash('sha256', $newHash);
        $_SESSION['token'] = bin2hex(random_bytes(32));
    } elseif ($action === 'request_deletion') {
        require_condition($user['role']!=='admin', 'Administrators cannot request self-deletion.');
        require_condition(!model_pending_deletion($conn, $user['id']), 'A deletion request is already pending.');
        model_create_deletion_request($conn, $user['id']);
    } else {
        return false;
    }
    return true;
}

function profile_page_data($conn, $user) {
    return array('requests' => model_own_deletion_requests($conn, $user['id']));
}
