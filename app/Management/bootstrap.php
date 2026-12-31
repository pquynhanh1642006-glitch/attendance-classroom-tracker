<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax'
    ]);
}

if (isset($_GET['lang']) &&
    in_array($_GET['lang'], ['vi', 'en'], true)) {
    $_SESSION['management_lang'] = $_GET['lang'];
}

function lang()
{
    return $_SESSION['management_lang'] ?? 'vi';
}

function t($vi, $en)
{
    return lang() === 'en' ? $en : $vi;
}

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function input($key)
{
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? trim($_POST[$key]) : '';
}

function validId($value)
{
    return filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]) ?: 0;
}

function redirect($route)
{
    header('Location: index.php?route=' . $route);
    exit;
}

function flash($message)
{
    $_SESSION['management_message'] = $message;
}

function csrfToken()
{
    if (empty($_SESSION['management_csrf'])) {
        $_SESSION['management_csrf'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['management_csrf'];
}

function checkPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    $token = $_POST['csrf'] ?? '';

    if (!is_string($token) ||
        !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit(t('Yêu cầu không hợp lệ', 'Invalid request'));
    }
}

function requireAdmin()
{
    require_once __DIR__ . '/../Models/User.php';

    $id = validId($_SESSION['management_admin_id'] ?? 0);

    $user = $id ? (new User())->findById($id) : false;

    if (!$user || $user['role'] !== 'admin') {
        unset($_SESSION['management_admin_id']);
        redirect('management/login');
    }
}