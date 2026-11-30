<?php

namespace App\Support;

final class PdfContactPhone
{
    public static function withVendors(string $primary, string $vendors): string
    {
        $vendorNumbers = array_filter(array_map('trim', explode(',', $vendors)), fn ($number) => $number !== '');
        if ($vendorNumbers === []) {
            return $primary;
        }

        if (trim($primary) !== '' && trim($primary) !== '--') {
            array_unshift($vendorNumbers, $primary);
        }

        return implode(', ', $vendorNumbers);
    }
}
