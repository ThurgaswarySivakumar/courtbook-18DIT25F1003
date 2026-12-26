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

$users = require __DIR__ . '/data/users.php';

$error = '';
$timeoutMessage = '';

if (($_GET['status'] ?? '') === 'timeout') {
    $timeoutMessage = 'Your session has expired due to inactivity. Please log in again.';
}
$remainingTime = 0;

$maxAttempts = 3;
$lockoutDuration = 300;

// Check whether login is currently blocked
if (isset($_SESSION['login_blocked_until'])) {
    $remainingTime = $_SESSION['login_blocked_until'] - time();

    if ($remainingTime > 0) {
        $minutes = floor($remainingTime / 60);
        $seconds = $remainingTime % 60;

        $error = "Too many failed attempts. Please try again in 5 minutes.";
    } else {
        unset($_SESSION['login_blocked_until']);
        unset($_SESSION['login_attempts']);
        $remainingTime = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $remainingTime <= 0) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $loginSuccessful = false;

    foreach ($users as $user) {

        if (
            $user['email'] === $email &&
            password_verify($password, $user['password'])
        ) {
            $loginSuccessful = true;

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ];

            unset($_SESSION['login_attempts']);
            unset($_SESSION['login_blocked_until']);

            header('Location: booking_form.php');
            exit;
        }
    }

    if (!$loginSuccessful) {

        $_SESSION['login_attempts'] =
            ($_SESSION['login_attempts'] ?? 0) + 1;

        if ($_SESSION['login_attempts'] >= $maxAttempts) {

            $_SESSION['login_blocked_until'] =
                time() + $lockoutDuration;

            $remainingTime = $lockoutDuration;

            $error = 'Too many failed attempts. Please try again in 5 minutes.';
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'CourtBook - Login';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Student Login</h2>
                <?php if ($timeoutMessage !== ''): ?>
                    <div class="alert alert-warning">
                        <?= htmlspecialchars($timeoutMessage, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($remainingTime > 0): ?>
                    <p class="text-center text-danger">
                        Remaining time:
                        <strong id="lockoutCountdown">
                            <?= sprintf('%02d:%02d', floor($remainingTime / 60), $remainingTime % 60) ?>
                        </strong>
                    </p>
                <?php endif; ?>

                <form method="POST" action="login.php">

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required>
                    </div>

                    <button
                        type="submit"
                        id="loginButton"
                        class="btn btn-primary w-100"
                        <?= $remainingTime > 0 ? 'disabled' : '' ?>>
                        Log In
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let remainingTime = <?= (int) $remainingTime ?>;

    if (remainingTime > 0) {
        const countdown = document.getElementById('lockoutCountdown');
        const loginButton = document.getElementById('loginButton');

        const timer = setInterval(function() {
            remainingTime--;

            const minutes = Math.floor(remainingTime / 60);
            const seconds = remainingTime % 60;

            countdown.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (remainingTime <= 0) {
                clearInterval(timer);
                countdown.textContent = '00:00';
                loginButton.disabled = false;
            }
        }, 1000);
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>