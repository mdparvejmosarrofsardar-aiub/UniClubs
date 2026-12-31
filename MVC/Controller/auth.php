<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}
function register_account($conn) {
    $name = field('name', 100);
    $email = strtolower(field('email', 150));
    $department = field('department', 100);
    $password = $_POST['password'] ?? '';
    validate_registration($name, $email, $department, $password);
    require_condition(!model_account_exists($conn, $email), 'This email is already registered.');
    model_insert_student($conn, $name, $email, $department, password_hash($password, PASSWORD_DEFAULT));
    flash('Account created. Log in to continue.');
    go('login');
}
function login_account($conn) {
    $email = strtolower(field('email', 150));
    $password = $_POST['password'] ?? '';
    require_condition(filter_var($email, FILTER_VALIDATE_EMAIL), 'Enter a valid email.');
    $user = model_login_record($conn, $email);
    require_condition($user && is_string($password) && password_verify($password, $user['password_hash']) && $user['active'] && !$user['deleted_at'], 'Wrong email or password, or inactive account.');
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['password_version'] = hash('sha256', $user['password_hash']);
    $_SESSION['last_activity'] = time();
    $_SESSION['token'] = bin2hex(random_bytes(32));
    flash('Welcome to UniClubs.');
    go('dashboard');
}
