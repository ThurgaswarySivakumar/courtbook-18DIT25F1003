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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

$pageTitle = 'CourtBook - Available Courts';

$courts = require __DIR__ . '/data/courts.php';

$feeCalculator = new FeeCalculator();

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3">

    <?php foreach ($courts as $court): ?>

        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">

                    <h2 class="h5 card-title">
                        <?= htmlspecialchars($court['name']) ?>
                    </h2>

                    <p>
                        <strong>Court ID:</strong>
                        <?= htmlspecialchars($court['id']) ?>
                    </p>

                    <p>
                        <strong>Type:</strong>
                        <?= htmlspecialchars($court['type']) ?>
                    </p>

                    <p>
                        <strong>Normal Rate:</strong>
                        RM<?= number_format($court['normalRate'], 2) ?>/hour
                    </p>

                    <p>
                        <strong>Peak Rate:</strong>
                        RM<?= number_format($court['peakRate'], 2) ?>/hour
                    </p>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<hr class="my-4">

<h2 class="h5">Booking Fee Calculation</h2>

<?php
try {

    $courtId = 'C01';
    $startTime = '16:00';
    $hours = 3;

    $breakdown = $feeCalculator->getBookingBreakdown(
        $courtId,
        $startTime,
        $hours
    );

    $court = $courts[$courtId];
?>

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="h5">Booking Fee Breakdown</h3>

            <p>
                <strong>Court:</strong>
                <?= htmlspecialchars($court['name']) ?>
                (<?= htmlspecialchars($courtId) ?>)
            </p>

            <p>
                <strong>Start Time:</strong>
                <?= htmlspecialchars($startTime) ?>
            </p>

            <p>
                <strong>Duration:</strong>
                <?= $hours ?> hours
            </p>

            <hr>

            <h4 class="h6">Hourly Rate Calculation</h4>

            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th class="text-center">Time</th>
                        <th class="text-center">Rate Type</th>
                        <th class="text-center">Amount</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($breakdown['hourlyBreakdown'] as $item): ?>

                        <tr>
                            <td class="text-center">
                                <?= htmlspecialchars($item['time']) ?>
                            </td>

                            <td class="text-center">
                                <?= htmlspecialchars($item['type']) ?>
                            </td>

                            <td class="text-center">
                                RM<?= number_format($item['rate'], 2) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

            <h4 class="h6 mt-4">Fee Summary</h4>

            <table class="table">

                <tr>
                    <td>Normal Rate Subtotal</td>
                    <td class="text-end">
                        RM<?= number_format($breakdown['normalSubtotal'], 2) ?>
                    </td>
                </tr>

                <tr>
                    <td>Peak Rate Subtotal</td>
                    <td class="text-end">
                        RM<?= number_format($breakdown['peakSubtotal'], 2) ?>
                    </td>
                </tr>

                <tr>
                    <th>Subtotal</th>
                    <th class="text-end">
                        RM<?= number_format($breakdown['subtotal'], 2) ?>
                    </th>
                </tr>

                <tr>
                    <td>
                        Discount (<?= number_format($breakdown['discountRate'] * 100, 0) ?>%)
                    </td>

                    <td class="text-end text-success">
                        -RM<?= number_format($breakdown['discount'], 2) ?>
                    </td>
                </tr>

                <tr class="table-success">
                    <th>Total Booking Fee</th>
                    <th class="text-end">
                        RM<?= number_format($breakdown['totalFee'], 2) ?>
                    </th>
                </tr>

            </table>

        </div>
    </div>

<?php

} catch (\InvalidArgumentException $e) {

    error_log(
        date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . '/logs/app.log'
    );

    echo '<div class="alert alert-danger">';
    echo 'Unable to calculate booking fee.';
    echo '</div>';
}
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>