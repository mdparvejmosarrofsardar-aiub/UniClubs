<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_club_memberships($conn, $club) {
    return query_all($conn, 'SELECT m.*,u.name,u.email,u.department,u.active AS student_active,u.role AS student_role FROM memberships m JOIN users u ON m.student_id=u.id WHERE m.club_id=? ORDER BY m.updated_at DESC', 'i', array($club));
}

function model_executive_duties($conn, $club) {
    return query_all($conn, 'SELECT d.*,u.name FROM duties d JOIN memberships m ON d.membership_id=m.id JOIN users u ON u.id=m.student_id WHERE m.club_id=? ORDER BY d.completed,d.due_date', 'i', array($club));
}

function model_executive_membership_status($conn, $newStatus, $membershipId, $clubId, $oldStatus) {
    return execute($conn, 'UPDATE memberships SET status=? WHERE id=? AND club_id=? AND status=?', 'siis', array($newStatus, $membershipId, $clubId, $oldStatus));
}

function model_approved_active_member($conn, $membershipId, $clubId) {
    return query_one($conn, "SELECT m.id FROM memberships m JOIN users u ON m.student_id=u.id WHERE m.id=? AND m.club_id=? AND m.status='approved' AND u.active=1 AND u.role='student'", 'ii', array($membershipId, $clubId));
}

function model_create_duty($conn, $membershipId, $task, $dueDate) {
    return execute($conn, 'INSERT INTO duties(membership_id,task,due_date) VALUES(?,?,?)', 'iss', array($membershipId, $task, $dueDate));
}

function model_update_club_profile($conn, $description, $notice, $clubId) {
    return execute($conn, 'UPDATE clubs SET description=?,recruitment_notice=? WHERE id=?', 'ssi', array($description, $notice, $clubId));
}

function model_create_activity($conn, $clubId, $title, $date, $venue, $description, $budget) {
    return execute($conn, 'INSERT INTO activities(club_id,title,activity_date,venue,description,budget) VALUES(?,?,?,?,?,?)', 'issssd', array($clubId, $title, $date, $venue, $description, $budget));
}

function model_pending_activity($conn, $activityId, $clubId) {
    return query_one($conn, "SELECT id FROM activities WHERE id=? AND club_id=? AND status='pending'", 'ii', array($activityId, $clubId));
}

function model_revise_activity($conn, $title, $date, $venue, $description, $budget, $activityId, $clubId) {
    return execute($conn, "UPDATE activities SET title=?,activity_date=?,venue=?,description=?,budget=?,plan_status='pending',budget_status='pending',plan_comment=NULL,budget_comment=NULL WHERE id=? AND club_id=? AND status='pending'", 'ssssdii', array($title, $date, $venue, $description, $budget, $activityId, $clubId));
}

function model_publish_activity($conn, $activityId, $clubId) {
    return execute($conn, "UPDATE activities SET status='published' WHERE id=? AND club_id=? AND status='pending' AND plan_status='approved' AND budget_status='approved'", 'ii', array($activityId, $clubId));
}

function model_complete_activity($conn, $summary, $activityId, $clubId) {
    return execute($conn, "UPDATE activities SET status='completed',summary=? WHERE id=? AND club_id=? AND status='published' AND activity_date < CURDATE()", 'sii', array($summary, $activityId, $clubId));
}
