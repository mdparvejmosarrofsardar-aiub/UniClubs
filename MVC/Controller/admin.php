<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_admin_action($conn, $user, $action) {
    $adminActions = array('add_category', 'save_club', 'toggle_club', 'assign_role',
        'toggle_user', 'reset_password', 'review_deletion', 'save_policy', 'remove_policy');
    if (!in_array($action, $adminActions, true)) {
        return false;
    }
    role_check($user, 'admin');
    if ($action === 'add_category') {
        model_create_category($conn, field('name', 80));
    } elseif ($action === 'save_club') {
        $name = field('name', 150);
        $category = item_id('category_id');
        require_condition(model_category_record($conn, $category), 'Invalid category.');
        $description = field('description', 2000);
        $notice = field('recruitment_notice', 1000);
        $image = field('image', 100, false);
        require_condition($image==='' || (preg_match('/^club-\d{2}\.jpg$/', $image) && is_file(__DIR__.'/../../Public/Assets/Images/'.$image)), 'Choose a supplied illustration.');
        if (!empty($_POST['id'])) {
            model_update_club($conn, $name, $category, $description, $notice, $image, item_id());
        } else {
            model_create_club($conn, $name, $category, $description, $notice, $image);
        }
    } elseif ($action === 'toggle_club') {
        model_toggle_club($conn, item_id());
    } elseif ($action === 'assign_role') {
        $id = item_id();
        require_condition($id != $user['id'], 'You cannot change your own administrator role.');
        $role = field('role', 12);
        require_condition(in_array($role, array('student', 'executive', 'advisor', 'admin'), true), 'Invalid role.');
        $club = null;
        if (in_array($role, array('executive', 'advisor'), true)) {
            $club = item_id('club_id');
            require_condition(model_public_club($conn, $club), 'Assign an active club.');
        }
        model_set_user_role($conn, $role, $club, $id);
    } elseif ($action === 'toggle_user') {
        $id = item_id();
        require_condition($id != $user['id'], 'You cannot suspend yourself.');
        require_condition(model_toggle_user($conn, $id), 'Account unavailable.');
    } elseif ($action === 'reset_password') {
        $password = $_POST['password'] ?? '';
        require_condition(valid_password($password), 'Use 8–72 characters including uppercase, lowercase, number and symbol.');
        model_reset_user_password($conn, password_hash($password, PASSWORD_DEFAULT), item_id());
    } elseif ($action === 'review_deletion') {
        $id = item_id();
        $decision = field('decision', 10);
        require_condition(in_array($decision, array('approved', 'rejected'), true), 'Invalid deletion decision.');
        model_review_deletion($conn, $id, $decision);
    } elseif ($action === 'save_policy') {
        model_create_policy($conn, field('title', 150), field('content', 3000));
    } elseif ($action === 'remove_policy') {
        model_remove_policy($conn, item_id());
    } else {
        return false;
    }
    return true;
}

function admin_page_data($conn, $page) {
    $data = array();
    if ($page === 'dashboard') {
        $data['counts'] = model_admin_counts($conn);
    } elseif ($page === 'admin_clubs') {
        $data['categories'] = model_category_list($conn);
        $data['clubs'] = model_admin_club_list($conn);
        $data['mapping'] = json_decode(file_get_contents(UNICLUBS_ROOT . '/Database/asset_mapping.json'), true);
    } elseif ($page === 'admin_users') {
        $data['accounts'] = model_admin_users($conn);
        $data['clubs'] = model_public_clubs($conn);
        $data['requests'] = model_deletion_list($conn);
    } elseif ($page === 'policies') {
        $data['policies'] = model_policy_list($conn);
        $data['stats'] = model_participation_stats($conn);
    }
    return $data;
}
