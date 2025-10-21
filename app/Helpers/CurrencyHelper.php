<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Format number as currency with proper decimal and thousand separators
     *
     * @param float $amount
     * @param int $decimals
     * @return string
     */
    public static function format($amount, $decimals = 2)
    {
        return '$' . number_format($amount, $decimals, '.', ',');
    }
    
    /**
     * Format without dollar sign
     *
     * @param float $amount
     * @param int $decimals
     * @return string
     */
    public static function formatNumber($amount, $decimals = 2)
    {
        return number_format($amount, $decimals, '.', ',');
    }

    /**
     * Format number as accounting format (negatives in parentheses)
     *
     * @param float $amount
     * @param int $decimals
     * @param bool $includeDollarSign
     * @return string
     */
    public static function formatAccounting($amount, $decimals = 2, $includeDollarSign = false)
    {
        $absValue = abs($amount);
        $formatted = number_format($absValue, $decimals, '.', ',');

        if ($includeDollarSign) {
            $formatted = '$' . $formatted;
        }

        // If negative, wrap in parentheses
        if ($amount < 0) {
            return '(' . $formatted . ')';
        }

        return $formatted;
    }
}