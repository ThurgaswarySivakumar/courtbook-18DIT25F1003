<?php
/*
 * Full Name: [THURGASWARY A/P SIVAKUMAR]
 * Student Reg. Number: [18DIT25F1003]
 * Class: [DIT4C]
 * Track & Group: [SOFTWARE & G2]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$pageTitle = 'CourtBook - Cart';
$cart = $_SESSION['cart'] ?? [];

// Remove selected booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {

    $index = filter_input(INPUT_POST, 'index', FILTER_VALIDATE_INT);

    if (
        $index !== false &&
        $index !== null &&
        isset($cart[$index])
    ) {
        unset($cart[$index]);

        $_SESSION['cart'] = array_values($cart);
    }

    header('Location: cart.php');
    exit;
}

$totalFee = 0;

foreach ($cart as $booking) {
    $totalFee += $booking['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">My Cart</h2>
        <?php if (empty($cart)): ?>
            <p>Your cart is currently empty.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>Hours</th>
                            <th>Fee (RM)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $index => $booking): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['court_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['start_time'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int) $booking['hours'] ?></td>
                                <td><?= number_format((float) $booking['fee'], 2) ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="index" value="<?= (int) $index ?>">
                                        <button type="submit" name="remove" class="btn btn-danger btn-sm">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h5 class="text-end">
                Total: RM <?= number_format($totalFee, 2) ?>
            </h5>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>