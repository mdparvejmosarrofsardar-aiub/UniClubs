<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function page_data($conn, $page, $user) {
    if (in_array($page, array('home', 'clubs', 'club'), true)) {
        return public_page_data($conn, $page);
    }
    if (!$user || in_array($page, array('forbidden', 'not_found', 'login', 'register'), true)) {
        return array();
    }
    if ($page === 'profile') {
        return profile_page_data($conn, $user);
    }
    if ($user['role'] === 'student') {
        return student_dashboard_data($conn, $user);
    } elseif ($user['role'] === 'executive' && $user['club_id'] && $user['club_active']) {
        return executive_dashboard_data($conn, $user);
    } elseif ($user['role'] === 'advisor' && $user['club_id'] && $user['club_active']) {
        return advisor_dashboard_data($conn, $user);
    } elseif ($user['role'] === 'admin') {
        return admin_page_data($conn, $page);
    }
    return array();
}
