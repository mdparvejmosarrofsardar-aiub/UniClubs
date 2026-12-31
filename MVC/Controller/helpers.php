<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function go($page = 'home') {
    header('Location: index.php?page=' . rawurlencode($page));
    exit;
}

function flash($message, $kind = 'success') {
    $_SESSION['flash'] = array('message' => $message, 'kind' => $kind);
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function form_start($action, $id = null, $class = '') {
    $validators = array(
        'apply' => 'validateApply', 'assign_duty' => 'validateDuty',
        'feedback' => 'validateFeedback', 'submit_activity' => 'validateActivity',
        'revise_activity' => 'validateActivity', 'review_activity' => 'validateReview',
        'complete_activity' => 'validateCompletion', 'evaluate' => 'validateEvaluation',
        'edit_club' => 'validateClubProfile', 'save_club' => 'validateClub',
        'add_category' => 'validateCategory', 'assign_role' => 'validateRoleAssignment',
        'save_policy' => 'validatePolicy', 'update_profile' => 'validateProfile',
        'change_password' => 'validateChangePassword', 'reset_password' => 'validatePassword'
    );
    $validation = isset($validators[$action]) ? ' onsubmit="return ' . $validators[$action] . '(this)"' : '';
    echo '<form method="post" action="index.php?page=action" class="' . e($class) . '"' . $validation . '>';
    echo '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
    echo '<input type="hidden" name="action" value="' . e($action) . '">';
    if ($id !== null) {
        echo '<input type="hidden" name="id" value="' . e($id) . '">';
    }
}

function form_button($label, $class = 'button') {
    echo '<button type="submit" class="' . e($class) . '">' . e($label) . '</button></form>';
}

function status_text($status) {
    return ucwords(str_replace('_', ' ', (string) $status));
}

function status_badge($status) {
    echo '<span class="status status-' . e($status) . '">' . e(status_text($status)) . '</span>';
}

function empty_state($text) {
    echo '<div class="empty">' . e($text) . '</div>';
}
