<?php
if (!defined('UNICLUBS')) {
    http_response_code(403);
    exit;
}

function field($name, $max = 200, $required = true) {
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || preg_match('//u', $value) !== 1 || strpos($value, "\0") !== false) {
        throw new RuntimeException('Invalid input.');
    }
    $value = trim($value);
    if (($required && $value === '') || mb_strlen($value) > $max) {
        throw new RuntimeException('Please enter valid ' . str_replace('_', ' ', $name) . ' (maximum ' . $max . ' characters).');
    }
    return $value;
}
function item_id($name = 'id') {
    $value = filter_var($_POST[$name] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    if (!$value) { throw new RuntimeException('Select a valid record.'); }
    return $value;
}
function require_condition($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}
function valid_password($password) {
    return is_string($password) && strlen($password) >= 8 && strlen($password) <= 72
        && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password) && preg_match('/[^A-Za-z0-9]/', $password);
}
function date_value($field) {
    $value = field($field, 10);
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    require_condition($date && $date->format('Y-m-d') === $value, 'Enter a valid date.');
    return $value;
}
function rating_value() {
    $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
    require_condition($rating !== false && $rating >= 1 && $rating <= 5, 'Choose a rating from 1 to 5.');
    return $rating;
}

function validate_registration($name, $email, $department, $password) {
    require_condition($name !== '' && $department !== '', 'Enter your name and department.');
    require_condition(filter_var($email, FILTER_VALIDATE_EMAIL), 'Enter a valid email.');
    require_condition(valid_password($password),
        'Password must be 8-72 characters and include uppercase, lowercase, number and symbol.');
    require_condition($password === ($_POST['confirm_password'] ?? null), 'Passwords do not match.');
}

function budget_value() {
    $value = field('budget', 13);
    require_condition(preg_match('/^(?:[0-9]{1,10}(?:\.[0-9]{1,2})?|\.[0-9]{1,2})$/D', $value),
        'Enter a non-negative budget up to 9999999999.99 (maximum 2 decimal places).');
    return (float) $value;
}
