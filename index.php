
<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$courts = require __DIR__ . '/data/courts.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourtBook - Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-0">CourtBook</h1>
            <p class="text-muted mb-0">
                Sports Court Booking System
            </p>
        </div>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>

    <div class="row">

        <?php foreach ($courts as $court): ?>

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p class="text-muted">
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p>
                            Normal Rate:
                            RM<?= number_format($court['normalRate'], 2) ?>
                        </p>

                        <p>
                            Peak Rate:
                            RM<?= number_format($court['peakRate'], 2) ?>
                        </p>

                        <a href="booking_form.php?court=<?= urlencode($court['id']) ?>"
                           class="btn btn-primary">
                            Book Now
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
