<?php

namespace App\Support;

class Luhn
{
    /** Luhn checksum used by every real card number. */
    public static function isValid(string $number): bool
    {
        if ($number === '' || ! ctype_digit($number)) {
            return false;
        }

        $sum = 0;
        $double = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];

            if ($double) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $double = ! $double;
        }

        return $sum % 10 === 0;
    }
}
