<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_session_user_record($conn, $id) {
    return query_one($conn, 'SELECT u.*, c.name AS club_name, c.active AS club_active FROM users u LEFT JOIN clubs c ON u.club_id=c.id WHERE u.id=?', 'i', array($id));
}

function model_account_exists($conn, $email) {
    return query_one($conn, 'SELECT id FROM users WHERE email=?', 's', array($email));
}

function model_insert_student($conn, $name, $email, $department, $hash) {
    return execute($conn, "INSERT INTO users(name,email,department,password_hash,role) VALUES(?,?,?,?,'student')", 'ssss', array($name, $email, $department, $hash));
}

function model_login_record($conn, $email) {
    return query_one($conn, 'SELECT id,password_hash,active,deleted_at FROM users WHERE email=?', 's', array($email));
}

function model_save_profile($conn, $name, $department, $userId) {
    return execute($conn, 'UPDATE users SET name=?,department=? WHERE id=?', 'ssi', array($name, $department, $userId));
}

function model_save_password($conn, $hash, $userId) {
    return execute($conn, 'UPDATE users SET password_hash=? WHERE id=?', 'si', array($hash, $userId));
}

function model_pending_deletion($conn, $userId) {
    return query_one($conn, "SELECT id FROM deletion_requests WHERE user_id=? AND status='pending'", 'i', array($userId));
}

function model_create_deletion_request($conn, $userId) {
    return execute($conn, 'INSERT INTO deletion_requests(user_id) VALUES(?)', 'i', array($userId));
}

function model_own_deletion_requests($conn, $id) {
    return query_all($conn, 'SELECT * FROM deletion_requests WHERE user_id=? ORDER BY id DESC', 'i', array($id));
}
