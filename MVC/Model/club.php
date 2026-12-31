<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function model_public_clubs($conn) {
    return query_all($conn, 'SELECT c.*, cat.name AS category FROM clubs c JOIN categories cat ON c.category_id=cat.id WHERE c.active=1 ORDER BY c.name');
}

function model_public_club($conn, $id) {
    return query_one($conn, 'SELECT c.*, cat.name AS category FROM clubs c JOIN categories cat ON c.category_id=cat.id WHERE c.active=1 AND c.id=?', 'i', array($id));
}

function model_category_list($conn) {
    return query_all($conn, 'SELECT * FROM categories ORDER BY name');
}

function model_policy_list($conn) {
    return query_all($conn, 'SELECT * FROM policies ORDER BY created_at DESC,id DESC');
}

function model_club_activities($conn, $club) {
    return query_all($conn, 'SELECT * FROM activities WHERE club_id=? ORDER BY activity_date DESC', 'i', array($club));
}
