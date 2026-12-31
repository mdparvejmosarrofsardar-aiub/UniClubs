<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function session_open($json = false) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.gc_maxlifetime', '1800');
    session_name('UNICLUBSSESSID');
    configure_session_cookie();
    session_start();

    if (isset($_SESSION['user_id']) && time() - ($_SESSION['last_activity'] ?? 0) >= 1800) {
        session_end();
        if ($json) {
            json_response(array('error' => 'Session expired. Log in again.'), 401);
        }
        header('Location: index.php?page=login&expired=1');
        exit;
    }
    if (isset($_SESSION['user_id'])) {
        $_SESSION['last_activity'] = time();
    }
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
}

function session_end() {
    $_SESSION = array();
    clear_session_cookie();
    session_destroy();
}

function current_user($conn, $json = false) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $user = model_session_user_record($conn, $_SESSION['user_id']);
    if (!$user || !$user['active'] || $user['deleted_at']) {
        session_end();
        if ($json) {
            json_response(array('error' => 'Your account is inactive.'), 401);
        }
        header('Location: index.php?page=login&inactive=1');
        exit;
    }
    if (!isset($_SESSION['password_version']) || !is_string($_SESSION['password_version']) ||
        !hash_equals(hash('sha256', $user['password_hash']), $_SESSION['password_version'])) {
        session_end();
        if ($json) {
            json_response(array('error' => 'Session changed. Log in again.'), 401);
        }
        header('Location: index.php?page=login&relogin=1');
        exit;
    }
    return $user;
}
