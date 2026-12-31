<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function handle_json($conn, $page, $user) {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        json_response(array('error' => 'GET required.'), 405);
    }
    if ($page === 'club_json') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1)));
        $club = $id ? model_public_club($conn, $id) : null;
        if (!$club) {
            json_response(array('error' => 'Club not found.'), 404);
        }
        json_response(array(
            'id' => $club['id'],
            'name' => $club['name'],
            'category' => $club['category'],
            'description' => $club['description'],
            'recruitment_notice' => $club['recruitment_notice']
        ));
    }
    json_response(array('error' => 'Not found.'), 404);
}
