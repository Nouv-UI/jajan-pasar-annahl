<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /jp-annahl/auth/login.php');
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        header('Location: /jp-annahl/index.php');
        exit;
    }
}

function requireUser()
{
    requireLogin();

    if ($_SESSION['role'] !== 'user') {
        header('Location: /jp-annahl/index.php');
        exit;
    }
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}