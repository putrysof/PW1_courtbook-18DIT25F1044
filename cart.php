
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

// Get cart items
$cart = $_SESSION['cart'] ?? [];

// Remove booking
if (isset($_GET['remove'])) {
    $removeId = (int) $_GET['remove'];

    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }

    header('Location: cart.php');
    exit;
}

// Calculate grand total
$grandTotal = 0;

foreach ($cart as $item) {
    $grandTotal += $item['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - CourtBook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Booking Cart</h1>

        <a href="index.php" class="btn btn-secondary">
            Back to Courts
        </a>
    </div>

    <?php if (empty($cart)): ?>

        <div class="alert alert-info">
            Your cart is empty. Please add a booking first.
        </div>

        <a href="index.php" class="btn btn-primary">
            Browse Courts
        </a>

    <?php else: ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">
                            <tr>
                                <th>Court</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>Duration</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($cart as $id => $item): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['court_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['date']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['start_time']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string) $item['duration']) ?>
                                    hour(s)
                                </td>

                                <td>
                                    RM<?= number_format($item['total'], 2) ?>
                                </td>

                                <td>
                                    <a href="cart.php?remove=<?= (int) $id ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Remove this booking?')">
                                        Remove
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div class="text-end mt-4">

                    <h4>
                        Grand Total:
                        RM<?= number_format($grandTotal, 2) ?>
                    </h4>

                    <a href="index.php" class="btn btn-primary mt-2">
                        Add Another Booking
                    </a>

                </div>

            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
