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

        $breakdown = $this->getBookingBreakdown(
            $courtId,
            $startTime,
            $hours
        );

        return $breakdown['totalFee'];
    }

    public function getBookingBreakdown(
        string $courtId,
        string $startTime,
        int $hours
    ): array {

        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException('Invalid court selected.');
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                'Booking must be between 1 and 4 hours.'
            );
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[01]):00$/', $startTime)) {
            throw new \InvalidArgumentException('Invalid starting time.');
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            throw new \InvalidArgumentException(
                'Booking must end by 22:00.'
            );
        }

        $court = $this->courts[$courtId];

        $normalSubtotal = 0.0;
        $peakSubtotal = 0.0;
        $hourlyBreakdown = [];

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = $startHour + $i;
            $nextHour = $currentHour + 1;

            $isPeak = (
                $currentHour >= 17 &&
                $currentHour < 22
            );

            if ($isPeak) {
                $rate = $court['peakRate'];
                $rateType = 'Peak';
                $peakSubtotal += $rate;
            } else {
                $rate = $court['normalRate'];
                $rateType = 'Normal';
                $normalSubtotal += $rate;
            }

            $hourlyBreakdown[] = [
                'time' => sprintf(
                    '%02d:00–%02d:00',
                    $currentHour,
                    $nextHour
                ),
                'type' => $rateType,
                'rate' => $rate
            ];
        }

        $subtotal = $normalSubtotal + $peakSubtotal;

        $discountRate = ($hours >= 3) ? 0.10 : 0.00;

        $discount = $subtotal * $discountRate;

        $totalFee = round($subtotal - $discount, 2);

        return [
            'hourlyBreakdown' => $hourlyBreakdown,
            'normalSubtotal' => $normalSubtotal,
            'peakSubtotal' => $peakSubtotal,
            'subtotal' => $subtotal,
            'discountRate' => $discountRate,
            'discount' => $discount,
            'totalFee' => $totalFee
        ];
    }
}