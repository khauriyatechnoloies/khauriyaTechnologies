<?php

namespace App\Helpers;

use App\Models\Order;

/**
 * Utility class for generating invoice numbers and other billing helpers for course orders.
 * 
 * @package App\Helpers
 */
class InvoiceHelper
{
    /**
     * Generate the next sequential invoice number (INV-0001, INV-0002, etc.).
     * 
     * Fetches the latest Order with an invoice_number, extracts the numeric part,
     * increments it, and formats as INV-XXXX.
     * 
     * @return string Formatted invoice number (e.g., "INV-0001")
     */
    public static function generate()
    {
        $last = Order::whereNotNull('invoice_number')
            ->orderBy('id', 'desc')
            ->first();

        if (!$last) {
            return 'INV-0001';
        }

        $num = (int) str_replace('INV-', '', $last->invoice_number);
        $num++;

        return 'INV-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
