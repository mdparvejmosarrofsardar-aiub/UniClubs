<?php
define('UNICLUBS', true);
define('UNICLUBS_ROOT', dirname(__DIR__));
date_default_timezone_set('Asia/Dhaka');

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

require UNICLUBS_ROOT . '/MVC/Model/database.php';
require UNICLUBS_ROOT . '/MVC/Model/query.php';
require UNICLUBS_ROOT . '/MVC/Model/auth.php';
require UNICLUBS_ROOT . '/MVC/Model/club.php';
require UNICLUBS_ROOT . '/MVC/Model/student.php';
require UNICLUBS_ROOT . '/MVC/Model/executive.php';
require UNICLUBS_ROOT . '/MVC/Model/advisor.php';
require UNICLUBS_ROOT . '/MVC/Model/admin.php';

require UNICLUBS_ROOT . '/MVC/Controller/helpers.php';
require UNICLUBS_ROOT . '/MVC/Controller/validation.php';
require UNICLUBS_ROOT . '/MVC/Controller/json.php';
require UNICLUBS_ROOT . '/MVC/Controller/cookie.php';
require UNICLUBS_ROOT . '/MVC/Controller/session.php';
require UNICLUBS_ROOT . '/MVC/Controller/security.php';
require UNICLUBS_ROOT . '/MVC/Controller/auth.php';
require UNICLUBS_ROOT . '/MVC/Controller/student.php';
require UNICLUBS_ROOT . '/MVC/Controller/executive.php';
require UNICLUBS_ROOT . '/MVC/Controller/advisor.php';
require UNICLUBS_ROOT . '/MVC/Controller/admin.php';
require UNICLUBS_ROOT . '/MVC/Controller/public.php';
require UNICLUBS_ROOT . '/MVC/Controller/profile.php';
require UNICLUBS_ROOT . '/MVC/Controller/actions.php';
require UNICLUBS_ROOT . '/MVC/Controller/pages.php';
require UNICLUBS_ROOT . '/MVC/Controller/ajax.php';

$page = $_GET['page'] ?? 'home';
if (!is_string($page)) {
    $page = 'home';
}
$isJson = $page === 'club_json';
session_open($isJson);

try {
    $conn = db_connect();
    $user = current_user($conn, $isJson);

    if ($isJson) {
        handle_json($conn, $page, $user);
    }

    if ($page === 'action') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('POST required.');
        }
        handle_action($conn, $user);
    }

    $public = array('home', 'clubs', 'club', 'login', 'register');
    $access = array(
        'dashboard' => array('student', 'executive', 'advisor', 'admin'),
        'profile' => array('student', 'executive', 'advisor', 'admin'),
        'memberships' => array('student'),
        'duties' => array('student'),
        'activities' => array('student', 'executive'),
        'members' => array('executive'),
        'club_manage' => array('executive'),
        'reviews' => array('advisor'),
        'evaluations' => array('advisor'),
        'admin_clubs' => array('admin'),
        'admin_users' => array('admin'),
        'policies' => array('admin')
    );

    if (!in_array($page, $public, true)) {
        if (!isset($access[$page])) {
            http_response_code(404);
            $page = 'not_found';
        } elseif (!$user) {
            flash('Log in to continue.', 'error');
            go('login');
        } elseif (!in_array($user['role'], $access[$page], true)) {
            http_response_code(403);
            $page = 'forbidden';
        }
    }
    if ($user && in_array($page, array('login', 'register'), true)) {
        go('dashboard');
    }

    // The Controller collects data; the View displays it.
    $data = page_data($conn, $page, $user);
    extract($data, EXTR_SKIP);

    require UNICLUBS_ROOT . '/MVC/View/header.php';
    if ($page === 'home') {
        require UNICLUBS_ROOT . '/MVC/View/home.php';
    } elseif ($page === 'clubs') {
        require UNICLUBS_ROOT . '/MVC/View/clubs.php';
    } elseif ($page === 'club') {
        require UNICLUBS_ROOT . '/MVC/View/club_details.php';
    } elseif ($page === 'login') {
        require UNICLUBS_ROOT . '/MVC/View/login.php';
    } elseif ($page === 'register') {
        require UNICLUBS_ROOT . '/MVC/View/register.php';
    } elseif ($page === 'profile') {
        require UNICLUBS_ROOT . '/MVC/View/profile.php';
    } elseif ($page === 'not_found' || $page === 'forbidden') {
        require UNICLUBS_ROOT . '/MVC/View/error.php';
    } else {
        require UNICLUBS_ROOT . '/MVC/View/dashboard.php';
    }
    require UNICLUBS_ROOT . '/MVC/View/footer.php';
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    if ($isJson) {
        json_response(array('error' => 'Database unavailable.'), 503);
    }
    http_response_code(503);
    readfile(UNICLUBS_ROOT . '/MVC/View/html/database_error.html');
} catch (RuntimeException $ex) {
    if ($isJson) {
        json_response(array('error' => 'Unable to load the requested information.'), 400);
    }
    flash($ex->getMessage(), 'error');
    go('home');
}
