<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function cookie_path() {
    $path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    return rtrim($path, '/') . '/';
}

function secure_cookie() {
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function configure_session_cookie() {
    session_set_cookie_params(array(
        'lifetime' => 0,
        'path' => cookie_path(),
        'httponly' => true,
        'secure' => secure_cookie(),
        'samesite' => 'Lax'
    ));
}

function clear_session_cookie() {
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', array(
            'expires' => time() - 3600,
            'path' => $params['path'],
            'httponly' => true,
            'secure' => $params['secure'],
            'samesite' => 'Lax'
        ));
    }
}
