<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_adviser_evaluations($conn, $club) {
    return query_all($conn, "SELECT a.*,e.rating,e.recommendations FROM activities a LEFT JOIN evaluations e ON e.activity_id=a.id WHERE a.club_id=? AND a.status='completed' ORDER BY a.activity_date DESC", 'i', array($club));
}

function model_completed_activity($conn, $activityId, $clubId) {
    return query_one($conn, "SELECT id FROM activities WHERE id=? AND club_id=? AND status='completed'", 'ii', array($activityId, $clubId));
}

function model_save_evaluation($conn, $activityId, $advisorId, $rating, $recommendations) {
    return execute($conn, 'INSERT INTO evaluations(activity_id,advisor_id,rating,recommendations) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE advisor_id=VALUES(advisor_id),rating=VALUES(rating),recommendations=VALUES(recommendations)', 'iiis', array($activityId, $advisorId, $rating, $recommendations));
}

function model_save_activity_review($conn, $type, $decision, $comment, $activityId, $clubId) {
    if ($type === 'plan') {
        $sql = "UPDATE activities SET plan_status=?,plan_comment=? WHERE id=? AND club_id=? AND status='pending'";
    } else {
        $sql = "UPDATE activities SET budget_status=?,budget_comment=? WHERE id=? AND club_id=? AND status='pending'";
    }
    return execute($conn, $sql, 'ssii', array($decision, $comment, $activityId, $clubId));
}
