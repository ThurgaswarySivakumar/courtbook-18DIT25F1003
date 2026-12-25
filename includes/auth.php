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

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function requireLogin(): void
{
    $timeout = 600;

    if (
        isset($_SESSION['last_activity']) &&
        time() - $_SESSION['last_activity'] >= $timeout
    ) {
        $_SESSION = [];
        session_destroy();

        header('Location: login.php?status=timeout');
        exit;
    }

    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}
