<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_student_memberships($conn, $id) {
    return query_all($conn, 'SELECT m.*,c.name,c.active FROM memberships m JOIN clubs c ON c.id=m.club_id WHERE m.student_id=? ORDER BY m.updated_at DESC', 'i', array($id));
}

function model_student_duties($conn, $id) {
    return query_all($conn, "SELECT d.*,c.name AS club,m.status FROM duties d JOIN memberships m ON d.membership_id=m.id JOIN clubs c ON c.id=m.club_id WHERE m.student_id=? ORDER BY d.completed,d.due_date", 'i', array($id));
}

function model_student_activities($conn, $id) {
    return query_all($conn, "SELECT a.*,c.name AS club,m.status AS membership_status,f.id AS feedback_id FROM activities a JOIN clubs c ON a.club_id=c.id LEFT JOIN memberships m ON m.club_id=c.id AND m.student_id=? LEFT JOIN feedback f ON f.activity_id=a.id AND f.student_id=? WHERE c.active=1 AND (a.status='published' OR (a.status='completed' AND m.status='approved')) ORDER BY a.activity_date", 'ii', array($id, $id));
}

function model_membership_record($conn, $studentId, $clubId) {
    return query_one($conn, 'SELECT id,status FROM memberships WHERE student_id=? AND club_id=?', 'ii', array($studentId, $clubId));
}

function model_reopen_membership($conn, $reason, $interests, $membershipId, $studentId) {
    return execute($conn, "UPDATE memberships SET reason=?,interests=?,status='pending' WHERE id=? AND student_id=? AND status IN ('rejected','cancelled','withdrawn')", 'ssii', array($reason, $interests, $membershipId, $studentId));
}

function model_create_membership($conn, $studentId, $clubId, $reason, $interests) {
    return execute($conn, 'INSERT INTO memberships(student_id,club_id,reason,interests) VALUES(?,?,?,?)', 'iiss', array($studentId, $clubId, $reason, $interests));
}

function model_student_membership_status($conn, $newStatus, $membershipId, $studentId, $oldStatus) {
    return execute($conn, 'UPDATE memberships SET status=? WHERE id=? AND student_id=? AND status=?', 'siis', array($newStatus, $membershipId, $studentId, $oldStatus));
}

function model_finish_duty($conn, $dutyId, $studentId) {
    return execute($conn, "UPDATE duties d JOIN memberships m ON d.membership_id=m.id SET d.completed=1 WHERE d.id=? AND m.student_id=? AND m.status='approved' AND d.completed=0", 'ii', array($dutyId, $studentId));
}

function model_feedback_eligible($conn, $activityId, $studentId) {
    return query_one($conn, "SELECT a.id FROM activities a JOIN memberships m ON a.club_id=m.club_id WHERE a.id=? AND a.status='completed' AND m.student_id=? AND m.status='approved'", 'ii', array($activityId, $studentId));
}

function model_existing_feedback($conn, $activityId, $studentId) {
    return query_one($conn, 'SELECT id FROM feedback WHERE activity_id=? AND student_id=?', 'ii', array($activityId, $studentId));
}

function model_create_feedback($conn, $activityId, $studentId, $rating, $comments) {
    return execute($conn, 'INSERT INTO feedback(activity_id,student_id,rating,comments) VALUES(?,?,?,?)', 'iiis', array($activityId, $studentId, $rating, $comments));
}
