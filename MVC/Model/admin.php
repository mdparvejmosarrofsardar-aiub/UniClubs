<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_create_category($conn, $name) {
    return execute($conn, 'INSERT INTO categories(name) VALUES(?)', 's', array($name));
}

function model_category_record($conn, $categoryId) {
    return query_one($conn, 'SELECT id FROM categories WHERE id=?', 'i', array($categoryId));
}

function model_admin_club_list($conn) {
    return query_all($conn, 'SELECT c.*,cat.name AS category FROM clubs c JOIN categories cat ON c.category_id=cat.id ORDER BY c.name');
}

function model_admin_users($conn) {
    return query_all($conn, 'SELECT u.id,u.name,u.email,u.department,u.role,u.club_id,u.active,u.deleted_at,c.name AS club_name FROM users u LEFT JOIN clubs c ON u.club_id=c.id ORDER BY u.name');
}

function model_create_club($conn, $name, $categoryId, $description, $notice, $image) {
    return execute($conn, 'INSERT INTO clubs(name,category_id,description,recruitment_notice,image) VALUES(?,?,?,?,?)', 'sisss', array($name, $categoryId, $description, $notice, $image));
}

function model_update_club($conn, $name, $categoryId, $description, $notice, $image, $clubId) {
    return execute($conn, 'UPDATE clubs SET name=?,category_id=?,description=?,recruitment_notice=?,image=? WHERE id=?', 'sisssi', array($name, $categoryId, $description, $notice, $image, $clubId));
}

function model_toggle_club($conn, $clubId) {
    return execute($conn, 'UPDATE clubs SET active=1-active WHERE id=?', 'i', array($clubId));
}

function model_set_user_role($conn, $role, $clubId, $userId) {
    return execute($conn, 'UPDATE users SET role=?,club_id=? WHERE id=? AND deleted_at IS NULL', 'sii', array($role, $clubId, $userId));
}

function model_toggle_user($conn, $userId) {
    return execute($conn, 'UPDATE users SET active=1-active WHERE id=? AND deleted_at IS NULL', 'i', array($userId));
}

function model_reset_user_password($conn, $hash, $userId) {
    return execute($conn, 'UPDATE users SET password_hash=? WHERE id=? AND deleted_at IS NULL', 'si', array($hash, $userId));
}

function model_deletion_list($conn) {
    return query_all($conn, 'SELECT d.*,u.name,u.email FROM deletion_requests d JOIN users u ON u.id=d.user_id ORDER BY d.id DESC');
}

function model_lock_deletion_request($conn, $requestId) {
    return query_one($conn, "SELECT d.user_id FROM deletion_requests d JOIN users u ON u.id=d.user_id WHERE d.id=? AND d.status='pending' AND u.role<>'admin' FOR UPDATE", 'i', array($requestId));
}

function model_set_deletion_status($conn, $decision, $requestId) {
    return execute($conn, 'UPDATE deletion_requests SET status=? WHERE id=?', 'si', array($decision, $requestId));
}

function model_soft_delete_user($conn, $userId) {
    return execute($conn, 'UPDATE users SET active=0,deleted_at=NOW() WHERE id=?', 'i', array($userId));
}

function model_create_policy($conn, $title, $content) {
    return execute($conn, 'INSERT INTO policies(title,content) VALUES(?,?)', 'ss', array($title, $content));
}

function model_remove_policy($conn, $policyId) {
    return execute($conn, 'DELETE FROM policies WHERE id=?', 'i', array($policyId));
}

function model_participation_stats($conn) {
    return query_all($conn, "SELECT c.name,COUNT(DISTINCT CASE WHEN m.status='approved' THEN m.id END) AS members,COUNT(DISTINCT a.id) AS activities FROM clubs c LEFT JOIN memberships m ON c.id=m.club_id LEFT JOIN activities a ON a.club_id=c.id GROUP BY c.id,c.name ORDER BY members DESC,c.name");
}

function model_admin_counts($conn) {
    return query_one($conn, 'SELECT (SELECT COUNT(*) FROM clubs) AS clubs,(SELECT COUNT(*) FROM users WHERE deleted_at IS NULL) AS accounts,(SELECT COUNT(*) FROM memberships) AS memberships,(SELECT COUNT(*) FROM activities) AS activities');
}

function model_review_deletion($conn, $requestId, $decision) {
    mysqli_begin_transaction($conn);
    try {
        $request = model_lock_deletion_request($conn, $requestId);
        require_condition($request, 'Deletion request unavailable.');
        model_set_deletion_status($conn, $decision, $requestId);
        if ($decision === 'approved') {
            model_soft_delete_user($conn, $request['user_id']);
        }
        mysqli_commit($conn);
    } catch (Throwable $ex) {
        mysqli_rollback($conn);
        throw $ex;
    }
}
