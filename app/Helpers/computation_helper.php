<?php

if (! function_exists('formatCurrency')) {
    function formatCurrency($amount): string
    {
        $value = (int) round((float) ($amount ?? 0));
        $sign = $value < 0 ? '- ' : '';

        return $sign . 'Rs. ' . number_format(abs($value));
    }
}

if (! function_exists('calculateTotalIncome')) {
    function calculateTotalIncome(
        array $salaryData,
        array $housePropertyData,
        array $businessData,
        array $otherIncomeData,
        array $deductionData
    ): array {
        $grossTotalIncome = (float) ($salaryData['net'] ?? $salaryData['net_salary'] ?? 0)
            + (float) ($housePropertyData['net'] ?? $housePropertyData['net_income'] ?? 0)
            + (float) ($businessData['profit'] ?? $businessData['declared_profit'] ?? 0)
            + (float) ($otherIncomeData['net'] ?? $otherIncomeData['net_income'] ?? 0);

        $totalDeductions = (float) ($deductionData['total'] ?? 0);
        $totalIncome = max(0, $grossTotalIncome - $totalDeductions);

        return [
            'gross_total_income' => (int) round($grossTotalIncome),
            'total_deductions'   => (int) round($totalDeductions),
            'total_income'       => (int) round($totalIncome),
            'rounded_total_income' => (int) (floor($totalIncome / 10) * 10),
        ];
    }
}

if (! function_exists('calculateTax')) {
    function calculateTax(array $taxData): array
    {
        return [
            'tax_as_per_slab'      => (int) round((float) ($taxData['tax_as_per_slab'] ?? $taxData['tax_on_income'] ?? 0)),
            'rebate_87a'           => (int) round((float) ($taxData['rebate_87a'] ?? $taxData['rebate'] ?? 0)),
            'tax_after_rebate'     => (int) round((float) ($taxData['tax_after_rebate'] ?? 0)),
            'surcharge'            => (int) round((float) ($taxData['surcharge'] ?? 0)),
            'cess'                 => (int) round((float) ($taxData['cess'] ?? 0)),
            'total_tax'            => (int) round((float) ($taxData['total_tax'] ?? $taxData['total_tax_liability'] ?? 0)),
            'rounded_total_income' => (int) round((float) ($taxData['rounded_total_income'] ?? $taxData['total_income'] ?? 0)),
        ];
    }
}