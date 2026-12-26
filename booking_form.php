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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

requireLogin();

use App\Booking\FeeCalculator;

$feeCalculator = new FeeCalculator();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$pageTitle = 'CourtBook - Booking Form';

$courts = require __DIR__ . '/data/courts.php';

$errors = [
    'court_id' => '',
    'date' => '',
    'start_time' => '',
    'hours' => '',
    'general' => ''
];

$success = '';

$courtId = '';

if (
    isset($_COOKIE['preferred_court']) &&
    is_string($_COOKIE['preferred_court']) &&
    isset($courts[$_COOKIE['preferred_court']])
) {
    $courtId = $_COOKIE['preferred_court'];
}

$date = '';
$startTime = '';
$hoursRaw = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get user input using filter_input()
    $courtId = trim((string) (filter_input(
        INPUT_POST,
        'court_id',
        FILTER_UNSAFE_RAW
    ) ?? ''));

    $date = trim((string) (filter_input(
        INPUT_POST,
        'date',
        FILTER_UNSAFE_RAW
    ) ?? ''));

    $startTime = trim((string) (filter_input(
        INPUT_POST,
        'start_time',
        FILTER_UNSAFE_RAW
    ) ?? ''));

    $hoursRaw = trim((string) (filter_input(
        INPUT_POST,
        'hours',
        FILTER_UNSAFE_RAW
    ) ?? ''));

    // Validate court ID
    $validCourtId = filter_var(
        $courtId,
        FILTER_VALIDATE_REGEXP,
        ['options' => ['regexp' => '/^C0[1-5]$/']]
    );

    if ($validCourtId === false || !isset($courts[$courtId])) {
        $errors['court_id'] = 'Please select a valid court.';
    }

    // Validate date
    $dateObject = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $date
    );

    $dateErrors = DateTimeImmutable::getLastErrors();

    if (
        $dateObject === false ||
        ($dateErrors !== false &&
            ($dateErrors['warning_count'] > 0 ||
                $dateErrors['error_count'] > 0)) ||
        $dateObject->format('Y-m-d') !== $date
    ) {
        $errors['date'] = 'Please enter a valid booking date.';
    } elseif ($dateObject < new DateTimeImmutable('today')) {
        $errors['date'] = 'Booking date cannot be in the past.';
    }

    // Validate start time
    $validTime = filter_var(
        $startTime,
        FILTER_VALIDATE_REGEXP,
        ['options' => ['regexp' => '/^(0[8-9]|1[0-9]|2[01]):00$/']]
    );

    if ($validTime === false) {
        $errors['start_time'] = 'Start time must be between 08:00 and 21:00 in hourly intervals.';
    }

    // Validate number of hours
    $hours = filter_var($hoursRaw, FILTER_VALIDATE_INT);

    if ($hours === false || $hours < 1 || $hours > 4) {
        $errors['hours'] = 'Booking duration must be between 1 and 4 hours.';
    }

    // Validate booking end time
    if (
        $validTime !== false &&
        $hours !== false &&
        $hours >= 1 &&
        $hours <= 4
    ) {
        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            $errors['start_time'] = 'Booking must end by 22:00.';
        }
    }

    // Store booking if there are no errors
    if (!array_filter($errors)) {

        try {

            $fee = $feeCalculator->calculateBookingFee(
                $courtId,
                $startTime,
                (int) $hours
            );

            $_SESSION['cart'][] = [
                'court_id' => $courtId,
                'court_name' => $courts[$courtId]['name'],
                'date' => $date,
                'start_time' => $startTime,
                'hours' => (int) $hours,
                'fee' => $fee
            ];

            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            $success = 'Booking added to cart successfully.';
        } catch (\InvalidArgumentException $e) {

            error_log(
                date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );

            $errors['general'] = 'Unable to process your booking. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">

        <h2 class="h5 mb-3">Court Booking Form</h2>

        <p>Select a court and enter your booking details.</p>

        <?php if ($success !== ''): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <?php if ($errors['general'] !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="booking_form.php" novalidate>

            <div class="mb-3">
                <label for="court_id" class="form-label">
                    Select Court
                </label>

                <select name="court_id" id="court_id" class="form-select">

                    <option value="">-- Select Court --</option>

                    <?php if ($courtId !== '' && !isset($courts[$courtId])): ?>
                        <option value="<?= htmlspecialchars($courtId, ENT_QUOTES, 'UTF-8') ?>" selected>
                            Invalid selection
                        </option>
                    <?php endif; ?>

                    <?php foreach ($courts as $court): ?>
                        <option
                            value="<?= htmlspecialchars($court['id'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $courtId === $court['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($court['name'], ENT_QUOTES, 'UTF-8') ?>
                            (<?= htmlspecialchars($court['id'], ENT_QUOTES, 'UTF-8') ?>)
                        </option>
                    <?php endforeach; ?>

                </select>

                <?php if ($errors['court_id'] !== ''): ?>
                    <div class="text-danger small mt-1">
                        <?= htmlspecialchars($errors['court_id'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

            </div>

            <div class="mb-3">

                <label for="date" class="form-label">
                    Booking Date
                </label>

                <input
                    type="date"
                    name="date"
                    id="date"
                    class="form-control"
                    value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">

                <?php if ($errors['date'] !== ''): ?>
                    <div class="text-danger small mt-1">
                        <?= htmlspecialchars($errors['date'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

            </div>

            <div class="mb-3">
                <label for="start_time" class="form-label">
                    Start Time
                </label>

                <input
                    type="time"
                    name="start_time"
                    id="start_time"
                    class="form-control"
                    value="<?= htmlspecialchars($startTime, ENT_QUOTES, 'UTF-8') ?>">

                <?php if ($errors['start_time'] !== ''): ?>
                    <div class="text-danger small mt-1">
                        <?= htmlspecialchars($errors['start_time'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="hours" class="form-label">
                    Number of Hours
                </label>

                <input
                    type="number"
                    name="hours"
                    id="hours"
                    class="form-control"
                    min="1"
                    max="4"
                    value="<?= htmlspecialchars($hoursRaw, ENT_QUOTES, 'UTF-8') ?>">

                <?php if ($errors['hours'] !== ''): ?>
                    <div class="text-danger small mt-1">
                        <?= htmlspecialchars($errors['hours'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                Validate Booking
            </button>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>