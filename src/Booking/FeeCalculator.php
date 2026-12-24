<?php

class FeeCalculator
{
    public static function calculate(
        $startTime,
        $duration,
        $normalRate,
        $peakRate
    ) {
        $total = 0;

        $startHour = (int) substr($startTime, 0, 2);

        for ($i = 0; $i < $duration; $i++) {

            $currentHour = $startHour + $i;

            if ($currentHour >= 17) {
                $total += $peakRate;
            } else {
                $total += $normalRate;
            }
        }

        $discount = 0;

        if ($duration >= 3) {
            $discount = $total * 0.10;
        }

        $finalTotal = $total - $discount;

        return [
            'subtotal' => $total,
            'discount' => $discount,
            'total' => $finalTotal
        ];
    }
}