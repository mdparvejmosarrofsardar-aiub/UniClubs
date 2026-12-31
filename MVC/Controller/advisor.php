<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_advisor_action($conn, $user, $action) {
    if ($action === 'review_activity') {
        $club = club_check($user, 'advisor');
        $type = field('review_type', 10);
        $decision = field('decision', 10);
        require_condition(in_array($type, array('plan', 'budget'), true) && in_array($decision, array('approved', 'rejected'), true), 'Invalid review decision.');
        $comment = field('comment', 1000, false);
        require_condition($decision !== 'rejected' || $comment !== '', 'Provide feedback for a rejected review.');
        require_condition(model_save_activity_review($conn, $type, $decision, $comment, item_id(), $club), 'Proposal not available or unchanged.');
    } elseif ($action === 'evaluate') {
        $club = club_check($user, 'advisor');
        $id = item_id();
        require_condition(model_completed_activity($conn, $id, $club), 'Select a completed activity of your club.');
        model_save_evaluation($conn, $id, $user['id'], rating_value(), field('recommendations', 2000));
    } else {
        return false;
    }
    return true;
}

function advisor_dashboard_data($conn, $user) {
    $data = array();
    $data['activities'] = model_club_activities($conn, $user['club_id']);
    $data['completed'] = model_adviser_evaluations($conn, $user['club_id']);
    return $data;
}
