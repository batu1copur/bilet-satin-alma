<?php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function isFirmaAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'firma_admin';
}

function isUser() {
    return isLoggedIn() && $_SESSION['role'] === 'user';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Lütfen giriş yapın';
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        $_SESSION['error'] = 'Bu sayfaya erişim yetkiniz yok';
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function redirect($url) {
    header('Location: ' . BASE_URL . $url);
    exit;
}

function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function getMessage($type) {
    if (isset($_SESSION[$type])) {
        $msg = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $msg;
    }
    return null;
}

function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
