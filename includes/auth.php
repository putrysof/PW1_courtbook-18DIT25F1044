<?php

require_once __DIR__ . '/config.php';

// Check whether user is logged in
function requireLogin()
{
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

// Check whether user is already logged in
function isLoggedIn()
{
    return isset($_SESSION['user']);
}