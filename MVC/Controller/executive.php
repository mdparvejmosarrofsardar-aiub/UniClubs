<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_executive_action($conn, $user, $action) {
    if ($action === 'member_decision' || $action === 'withdraw_decision') {
        $club = club_check($user, 'executive');
        $decision = field('decision', 10);
        require_condition(in_array($decision, array('approve', 'reject'), true), 'Choose a valid decision.');
        $old = $action === 'member_decision' ? 'pending' : 'withdrawal_requested';
        $new = $action === 'member_decision' ? ($decision==='approve'?'approved':'rejected') : ($decision==='approve'?'withdrawn':'approved');
        require_condition(model_executive_membership_status($conn, $new, item_id(), $club, $old), 'Request not available.');
    } elseif ($action === 'assign_duty') {
        $club = club_check($user, 'executive');
        $membership = item_id();
        $task = field('task', 250);
        $date = date_value('due_date');
        require_condition($date >= date('Y-m-d'), 'Due date cannot be in the past.');
        $row = model_approved_active_member($conn, $membership, $club);
        require_condition($row, 'Select an approved active member.');
        model_create_duty($conn, $membership, $task, $date);
    } elseif ($action === 'edit_club') {
        $club = club_check($user, 'executive');
        model_update_club_profile($conn, field('description', 2000), field('recruitment_notice', 1000), $club);
    } elseif ($action === 'submit_activity' || $action === 'revise_activity') {
        $club = club_check($user, 'executive');
        $title = field('title', 150);
        $date = date_value('activity_date');
        require_condition($date >= date('Y-m-d'), 'Activity date cannot be in the past.');
        $venue = field('venue', 150);
        $description = field('description', 2000);
        $budget = budget_value();
        if ($action === 'submit_activity') {
            model_create_activity($conn, $club, $title, $date, $venue, $description, $budget);
        } else {
            require_condition(model_pending_activity($conn, item_id(), $club), 'Only unpublished proposals can be revised.');
            model_revise_activity($conn, $title, $date, $venue, $description, $budget, item_id(), $club);
        }
    } elseif ($action === 'publish_activity') {
        $club = club_check($user, 'executive');
        require_condition(model_publish_activity($conn, item_id(), $club), 'Both plan and budget must be approved.');
    } elseif ($action === 'complete_activity') {
        $club = club_check($user, 'executive');
        require_condition(model_complete_activity($conn, field('summary', 2000), item_id(), $club), 'Only published activities after their activity date can be completed.');
    } else {
        return false;
    }
    return true;
}

function executive_dashboard_data($conn, $user) {
    $data = array();
    $data['club'] = model_public_club($conn, $user['club_id']);
    $data['members'] = model_club_memberships($conn, $user['club_id']);
    $data['activities'] = model_club_activities($conn, $user['club_id']);
    $data['duties'] = model_executive_duties($conn, $user['club_id']);
    return $data;
}
