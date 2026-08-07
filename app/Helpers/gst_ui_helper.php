<?php

if (! function_exists('gst_ui_money')) {
    function gst_ui_money($value): string
    {
        $value = (float) $value;
        $sign = $value < 0 ? '-' : '';
        $value = abs($value);
        $whole = (string) floor($value);
        $decimal = substr(number_format($value, 2, '.', ''), -2);

        if (strlen($whole) > 3) {
            $last3 = substr($whole, -3);
            $rest = substr($whole, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $whole = $rest . ',' . $last3;
        }

        return $sign . $whole . '.' . $decimal;
    }
}

if (! function_exists('gst_ui_card_value')) {
    function gst_ui_card_value(array $card): string
    {
        $value = $card['value'] ?? 0;
        if (($card['format'] ?? '') === 'money') {
            return '₹' . gst_ui_money($value);
        }

        return number_format((float) $value, 0, '.', ',');
    }
}

if (! function_exists('gst_ui_status_class')) {
    function gst_ui_status_class(string $value): string
    {
        $normalized = strtolower(trim($value));

        return match ($normalized) {
            'eligible', 'available', 'active', 'debit' => 'is-positive',
            'review', 'pending', 'warning' => 'is-warning',
            'action', 'credit', 'expired', 'blocked', 'ineligible' => 'is-danger',
            default => 'is-neutral',
        };
    }
}

if (! function_exists('gst_ui_empty_message')) {
    function gst_ui_empty_message(string $context): array
    {
        return match ($context) {
            'gstr2b' => [
                'title' => 'No GSTR-2B data available',
                'detail' => 'We could not find supplier invoices, notes, or import records for the selected period.',
            ],
            'invoices' => [
                'title' => 'No invoices found',
                'detail' => 'There are no invoice records available for this section yet.',
            ],
            'notes' => [
                'title' => 'No credit/debit notes available',
                'detail' => 'No supplier notes were reported for this period.',
            ],
            default => [
                'title' => 'No data available',
                'detail' => 'Nothing is available to show right now. Try refreshing the page.',
            ],
        };
    }
}
