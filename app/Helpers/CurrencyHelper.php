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
}