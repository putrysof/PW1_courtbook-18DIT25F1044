<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    session_start();
}

// Session timeout: 10 minutes
$timeout = 600;

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();

        header('Location: login.php?timeout=1');
        exit;
    }
}

$_SESSION['last_activity'] = time();

// Application settings
define('APP_NAME', 'CourtBook');
define('APP_VERSION', '1.0');