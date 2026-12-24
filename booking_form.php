
<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$courts = require __DIR__ . '/data/courts.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courtId = $_GET['court'] ?? $_POST['court_id'] ?? '';

// Check selected court
if (!isset($courts[$courtId])) {
    die('Invalid court selected.');
}

// Remember last selected court using cookie
setcookie(
    'last_court',
    $courtId,
    time() + (30 * 24 * 60 * 60),
    '/',
    '',
    false,
    true
);

$court = $courts[$courtId];

$errors = [];
$result = null;

$bookingDate = $_POST['booking_date'] ?? '';
$startTime = $_POST['start_time'] ?? '';
$durationInput = $_POST['duration'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $duration = filter_var($durationInput, FILTER_VALIDATE_INT);

    // Validate booking date
    if ($bookingDate === '') {
        $errors[] = 'Please select a booking date.';
    } elseif ($bookingDate < date('Y-m-d')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate start time
    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $startTime)) {
        $errors[] = 'Please enter a valid start time.';
    } else {
        $startHour = (int) substr($startTime, 0, 2);
        $startMinute = (int) substr($startTime, 3, 2);

        if ($startHour < 8 || $startHour >= 22) {
            $errors[] = 'Start time must be between 08:00 and 22:00.';
        }
    }

    // Validate duration
    if ($duration === false || $duration < 1 || $duration > 4) {
        $errors[] = 'Duration must be between 1 and 4 hours.';
    }

    // Check closing time
    if (
        empty($errors) &&
        ($startHour + $startMinute / 60 + $duration > 22)
    ) {
        $errors[] = 'Booking cannot end after 22:00.';
    }

    // Calculate fee
    if (empty($errors)) {

        $result = FeeCalculator::calculate(
            $startTime,
            $duration,
            $court['normalRate'],
            $court['peakRate']
        );

        // Add booking to cart
        if (isset($_POST['add_to_cart'])) {

            $_SESSION['cart'] = $_SESSION['cart'] ?? [];

            $_SESSION['cart'][] = [
                'court_id' => $courtId,
                'court_name' => $court['name'],
                'date' => $bookingDate,
                'start_time' => $startTime,
                'duration' => $duration,
                'subtotal' => $result['subtotal'],
                'discount' => $result['discount'],
                'total' => $result['total']
            ];

            header('Location: cart.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Court - CourtBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 650px;">

        <div class="card-body p-4">

            <h2>Book a Court</h2>

            <h5><?= htmlspecialchars($court['name']) ?></h5>

            <?php foreach ($errors as $error): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endforeach; ?>

            <form method="POST">

                <input type="hidden"
                       name="court_id"
                       value="<?= htmlspecialchars($courtId) ?>">

                <div class="mb-3">

                    <label class="form-label">Booking Date</label>

                    <input type="date"
                           name="booking_date"
                           class="form-control"
                           min="<?= date('Y-m-d') ?>"
                           value="<?= htmlspecialchars($bookingDate) ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Start Time</label>

                    <input type="time"
                           name="start_time"
                           class="form-control"
                           min="08:00"
                           max="22:00"
                           value="<?= htmlspecialchars($startTime) ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Duration</label>

                    <select name="duration"
                            class="form-select"
                            required>

                        <option value="">Select Duration</option>

                        <?php for ($i = 1; $i <= 4; $i++): ?>

                            <option value="<?= $i ?>"
                                <?= ($durationInput == $i) ? 'selected' : '' ?>>

                                <?= $i ?> Hour(s)

                            </option>

                        <?php endfor; ?>

                    </select>

                </div>

                <button type="submit"
                        name="calculate"
                        class="btn btn-primary">

                    Calculate Fee

                </button>

                <a href="index.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

            <?php if ($result !== null && empty($errors)): ?>

                <div class="alert alert-success mt-4">

                    <h5>Booking Fee Summary</h5>

                    <p>
                        Subtotal:
                        RM<?= number_format($result['subtotal'], 2) ?>
                    </p>

                    <p>
                        Discount:
                        RM<?= number_format($result['discount'], 2) ?>
                    </p>

                    <h4>
                        Total:
                        RM<?= number_format($result['total'], 2) ?>
                    </h4>

                    <form method="POST">

                        <input type="hidden"
                               name="court_id"
                               value="<?= htmlspecialchars($courtId) ?>">

                        <input type="hidden"
                               name="booking_date"
                               value="<?= htmlspecialchars($bookingDate) ?>">

                        <input type="hidden"
                               name="start_time"
                               value="<?= htmlspecialchars($startTime) ?>">

                        <input type="hidden"
                               name="duration"
                               value="<?= htmlspecialchars((string) $durationInput) ?>">

                        <button type="submit"
                                name="add_to_cart"
                                class="btn btn-success">

                            Add to Cart

                        </button>

                    </form>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
