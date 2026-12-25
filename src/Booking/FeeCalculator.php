<?php
/*
 * Full Name: THURGASWARY A/P SIVAKUMAR
 * Student Reg. Number: 18DIT25F1003
 * Class: DIT4C
 * Track & Group: SOFTWARE & G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

namespace App\Booking;

class FeeCalculator
{
    private array $courts;

    public function __construct()
    {
        $this->courts = require dirname(__DIR__, 2) . '/data/courts.php';
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException('Invalid court selected.');
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException('Booking must be between 1 and 4 hours.');
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[01]):00$/', $startTime)) {
            throw new \InvalidArgumentException('Invalid starting time.');
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            throw new \InvalidArgumentException('Booking must end by 22:00.');
        }

        $court = $this->courts[$courtId];
        $totalFee = 0.0;

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = $startHour + $i;

            if ($currentHour >= 17 && $currentHour < 22) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}