
<?php
require_once __DIR__ . '/includes/config.php';

$users = require __DIR__ . '/data/users.php';

$error = '';

if (isset($_GET['timeout'])) {
    $error = 'Your session has expired. Please login again.';
}

// Check account lockout
if (
    isset($_SESSION['lockout_until']) &&
    time() < $_SESSION['lockout_until']
) {
    $remaining = $_SESSION['lockout_until'] - time();

    $error = "Too many failed attempts. Try again in $remaining seconds.";

} else {

    // Reset lockout after 5 minutes
    if (isset($_SESSION['lockout_until'])) {
        unset($_SESSION['lockout_until']);
        $_SESSION['failed_attempts'] = 0;
    }

    // Process login
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $foundUser = null;

        foreach ($users as $user) {
            if ($user['username'] === $username) {
                $foundUser = $user;
                break;
            }
        }

        if (
            $foundUser &&
            password_verify($password, $foundUser['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'username' => $foundUser['username'],
                'name' => $foundUser['name']
            ];

            $_SESSION['failed_attempts'] = 0;
            $_SESSION['last_activity'] = time();

            unset($_SESSION['lockout_until']);

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['failed_attempts'] =
                ($_SESSION['failed_attempts'] ?? 0) + 1;

            if ($_SESSION['failed_attempts'] >= 5) {

                $_SESSION['lockout_until'] = time() + 300;

                $error = 'Account locked for 5 minutes.';

            } else {

                $remainingAttempts =
                    5 - $_SESSION['failed_attempts'];

                $error = "Invalid username or password. "
                       . "$remainingAttempts attempts remaining.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - CourtBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width: 450px;">

        <div class="card-body p-4">

            <h2 class="text-center mb-4">
                CourtBook Login
            </h2>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Username
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100">

                    Login

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
