<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_student_action($conn, $user, $action) {
    if ($action === 'apply') {
        role_check($user, 'student');
        $club = item_id();
        require_condition(model_public_club($conn, $club), 'This club is not available.');
        $reason = field('reason', 1000);
        $interests = field('interests', 250);
        $membership = model_membership_record($conn, $user['id'], $club);
        if ($membership) {
            require_condition(in_array($membership['status'], array('rejected', 'cancelled', 'withdrawn'), true), 'You already have an active application or membership.');
            $changed = model_reopen_membership($conn, $reason, $interests, $membership['id'], $user['id']);
            require_condition($changed, 'Membership changed; reload and retry.');
        } else {
            model_create_membership($conn, $user['id'], $club, $reason, $interests);
        }
    } elseif ($action === 'cancel' || $action === 'withdraw') {
        role_check($user, 'student');
        $old = $action === 'cancel' ? 'pending' : 'approved';
        $new = $action === 'cancel' ? 'cancelled' : 'withdrawal_requested';
        require_condition(model_student_membership_status($conn, $new, item_id(), $user['id'], $old), 'This membership cannot be changed.');
    } elseif ($action === 'complete_duty') {
        role_check($user, 'student');
        require_condition(model_finish_duty($conn, item_id(), $user['id']), 'Duty unavailable.');
    } elseif ($action === 'feedback') {
        role_check($user, 'student');
        $id = item_id();
        $row = model_feedback_eligible($conn, $id, $user['id']);
        require_condition($row, 'You must be an approved member and the activity must be completed.');
        require_condition(!model_existing_feedback($conn, $id, $user['id']), 'Feedback already submitted.');
        model_create_feedback($conn, $id, $user['id'], rating_value(), field('comments', 1000));
    } else {
        return false;
    }
    return true;
}

function student_dashboard_data($conn, $user) {
    $data = array();
    $data['memberships'] = model_student_memberships($conn, $user['id']);
    $data['duties'] = model_student_duties($conn, $user['id']);
    $data['activities'] = model_student_activities($conn, $user['id']);
    $data['policies'] = model_policy_list($conn);
    return $data;
}
