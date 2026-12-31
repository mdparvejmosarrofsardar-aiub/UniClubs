<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function public_page_data($conn, $page) {
    $data = array();
    if ($page === 'home' || $page === 'clubs') {
        $data['clubs'] = model_public_clubs($conn);
        $data['categories'] = model_category_list($conn);
        $data['policies'] = model_policy_list($conn);
    } elseif ($page === 'club') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1)));
        $data['club'] = $id ? model_public_club($conn, $id) : null;
        if (!$data['club']) {
            http_response_code(404);
        }
    }
    return $data;
}
