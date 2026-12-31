<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function action_return_page($action) {
    $pages = array('register'=>'register', 'login'=>'login', 'apply'=>'clubs', 'cancel'=>'memberships', 'withdraw'=>'memberships',
        'member_decision'=>'members', 'withdraw_decision'=>'members', 'assign_duty'=>'members', 'complete_duty'=>'duties',
        'feedback'=>'activities', 'edit_club'=>'club_manage', 'submit_activity'=>'activities', 'revise_activity'=>'activities',
        'review_activity'=>'reviews', 'publish_activity'=>'activities', 'complete_activity'=>'activities', 'evaluate'=>'evaluations',
        'save_club'=>'admin_clubs', 'add_category'=>'admin_clubs', 'toggle_club'=>'admin_clubs', 'assign_role'=>'admin_users',
        'toggle_user'=>'admin_users', 'reset_password'=>'admin_users', 'review_deletion'=>'admin_users',
        'save_policy'=>'policies', 'remove_policy'=>'policies', 'update_profile'=>'profile', 'change_password'=>'profile', 'request_deletion'=>'profile');
    return $pages[$action] ?? 'dashboard';
}

function handle_action($conn, $user) {
    $action = $_POST['action'] ?? '';
    if (!is_string($action)) {
        $action = '';
    }
    $page = action_return_page($action);
    try {
        csrf_check();
        if ($action === 'register') {
            require_condition(!$user, 'Log out before creating an account.');
            register_account($conn);
        }
        if ($action === 'login') {
            require_condition(!$user, 'You are already logged in.');
            login_account($conn);
        }
        require_condition($user, 'Log in first.');
        if ($action === 'logout') {
            session_end();
            go('login');
        }
        if (!handle_student_action($conn, $user, $action) &&
            !handle_executive_action($conn, $user, $action) &&
            !handle_advisor_action($conn, $user, $action) &&
            !handle_profile_action($conn, $user, $action) &&
            !handle_admin_action($conn, $user, $action)) {
            throw new RuntimeException('Unknown action.');
        }
        if ($action === 'apply') {
            $page = 'memberships';
        }
        flash('Changes saved successfully.');
    } catch (mysqli_sql_exception $ex) {
        error_log($ex->getMessage());
        flash('Unable to save changes. Check for duplicate records or invalid selections.', 'error');
    } catch (RuntimeException $ex) {
        flash($ex->getMessage(), 'error');
    }
    go($page);
}
