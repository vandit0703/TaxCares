<?php

/**
 * ITR Filing — Centralised Pricing Engine
 *
 * All amount calculations live here. The server ALWAYS recomputes
 * from the income-source answers stored in the DB — frontend values
 * are never trusted.
 *
 * Pricing rules (FY 2025-26):
 *   Business/Profession (Q3 = yes) → ₹999  (REGARDLESS of Q1/Q2/Q4/Q5)
 *   Non-business (Q3 = no, any other = yes) → ₹499
 *   No source selected → 0 (guard: income_source step already blocks this)
 */

if (! function_exists('itr_calculate_amount_paise')) {
    /**
     * Return the filing fee in paise (integer).
     *
     * @param  array<string,string> $incomeSource  Decoded income_source step data
     *                                              Keys: q1, q2, q3, q4, q5 — values: 'yes'|'no'
     * @return int  Amount in paise. 0 means no income source (invalid state).
     */
    function itr_calculate_amount_paise(array $incomeSource): int
    {
        $settingModel = new \App\Models\AdminSettingModel();
        
        $businessPrice = (int) $settingModel->getValue('itr_business_plan_price', 10);
        $standardPrice = (int) $settingModel->getValue('itr_standard_plan_price', 10);

        $businessPricePaise = $businessPrice * 100;
        $standardPricePaise = $standardPrice * 100;

        if (($incomeSource['q3'] ?? 'no') === 'yes') {
            return $businessPricePaise;
        }

        $nonBusinessAnswers = [
            $incomeSource['q1'] ?? 'no',
            $incomeSource['q2'] ?? 'no',
            $incomeSource['q4'] ?? 'no',
            $incomeSource['q5'] ?? 'no',
        ];

        if (in_array('yes', $nonBusinessAnswers, true)) {
            return $standardPricePaise;
        }

        return 0; // All NO — invalid; income_source validation must catch this earlier
    }
}

if (! function_exists('itr_amount_display')) {
    /**
     * Format paise as a human-readable INR string: "₹499" or "₹999".
     */
    function itr_amount_display(int $paise): string
    {
        $rupees = (int) round($paise / 100);
        return '₹' . number_format($rupees);
    }
}

if (! function_exists('itr_calculate_discounted_paise')) {
    /**
     * Calculate discounted amount in paise given base paise and discount percentage.
     */
    function itr_calculate_discounted_paise(int $basePaise, float $discountPercentage): int
    {
        if ($discountPercentage <= 0 || $basePaise <= 0) {
            return $basePaise;
        }

        $discountPaise = (int) round($basePaise * ($discountPercentage / 100));
        return max(100, $basePaise - $discountPaise);
    }
}

if (! function_exists('itr_plan_label')) {
    /**
     * Return a user-facing plan name based on income source selection.
     *
     * @param  array<string,string> $incomeSource
     */
    function itr_plan_label(array $incomeSource): string
    {
        if (($incomeSource['q3'] ?? 'no') === 'yes') {
            return 'Business / Profession Plan';
        }

        return 'Standard Filing Plan';
    }
}

if (! function_exists('itr_pricing_matrix')) {
    /**
     * Return the full pricing matrix for documentation / test assertions.
     *
     * @return array<int, array{q1:string,q2:string,q3:string,q4:string,q5:string,expected_paise:int}>
     */
    function itr_pricing_matrix(): array
    {
        return [
            // Case 1 — Business selected (₹10)
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'yes', 'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'yes', 'q2' => 'no',  'q3' => 'yes', 'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'yes', 'q2' => 'yes', 'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes', 'expected_paise' => 1000],
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'yes', 'q4' => 'yes', 'q5' => 'yes', 'expected_paise' => 1000],
            // Case 2 — Non-business (₹10)
            ['q1' => 'yes', 'q2' => 'no',  'q3' => 'no',  'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'no',  'q2' => 'yes', 'q3' => 'no',  'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'no',  'q4' => 'yes', 'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'no',  'q4' => 'no',  'q5' => 'yes', 'expected_paise' => 1000],
            ['q1' => 'yes', 'q2' => 'yes', 'q3' => 'no',  'q4' => 'no',  'q5' => 'no',  'expected_paise' => 1000],
            ['q1' => 'yes', 'q2' => 'no',  'q3' => 'no',  'q4' => 'yes', 'q5' => 'yes', 'expected_paise' => 1000],
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'no',  'q4' => 'yes', 'q5' => 'yes', 'expected_paise' => 1000],
            // Case 3 — All NO (invalid → 0)
            ['q1' => 'no',  'q2' => 'no',  'q3' => 'no',  'q4' => 'no',  'q5' => 'no',  'expected_paise' => 0],
        ];
    }
}

