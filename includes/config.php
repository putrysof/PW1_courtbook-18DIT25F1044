
<?php

// Application configuration
define('APP_NAME', 'CourtBook');
define('APP_VERSION', '1.0.0');

// Session timeout: 10 minutes
define('SESSION_TIMEOUT', 600);

// Configure session cookie
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Check session timeout
if (isset($_SESSION['user'])) {

    if (isset($_SESSION['last_activity'])) {

        $inactiveTime = time() - $_SESSION['last_activity'];

        if ($inactiveTime >= SESSION_TIMEOUT) {

            // Clear session data
            $_SESSION = [];

            // Destroy session
            session_destroy();

            // Remove session cookie
            if (ini_get('session.use_cookies')) {

                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            header('Location: /PW1_courtbook-18DIT25F1044/login.php?timeout=1');
            exit;
        }
    }

    // Update activity time only for logged-in users
    $_SESSION['last_activity'] = time();
}

?>
