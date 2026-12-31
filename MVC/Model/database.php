<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function db_connect() {
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $port = 3306;
    $dbName = 'uniclubs_aiub';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = mysqli_connect($host, $user, $password, $dbName, $port);
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
