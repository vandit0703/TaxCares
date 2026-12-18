<?php

/**
 * GSTR-1 Filing – Index Page
 * Shows GSTIN/FP inputs, 6 table cards with row counts, and export preparation actions
 */
$status = $tableStatus ?? [];
$meta   = $meta ?? [];
$name   = esc((string) ($party['party_name'] ?? 'Selected Party'));
$pgstin = esc((string) ($party['party_gstin'] ?? '-'));
$pid    = esc((string) ($party['id'] ?? ''));
$gstin  = esc($meta['gstin'] ?? $party['party_gstin'] ?? '');
$fp     = esc($meta['fp'] ?? '');
?>

<style>
  .gt-shell {
    padding: 1.3rem;
  }

  /* ── Hero ── */
  .gt-hero {
    border-radius: var(--radius-lg);
    padding: 1.6rem 1.7rem;
    background: linear-gradient(135deg, var(--brand-teal-start) 0%, var(--brand-blue-start) 55%, var(--brand-purple-start) 100%);
    color: #fff;
    margin-bottom: 1.3rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-md);
  }

  .gt-hero::before,
  .gt-hero::after {
    content: "";
    position: absolute;
    border-radius: 999px;
    background: rgba(255, 255, 255, .12);
  }

  .gt-hero::before {
    width: 180px;
    height: 180px;
    right: -70px;
    top: -80px;
  }

  .gt-hero::after {
    width: 120px;
    height: 120px;
    left: 48%;
    bottom: -60px;
  }

  .gt-hero h2 {
    margin: 0;
    font-size: clamp(1.15rem, 2.3vw, 1.6rem);
    font-family: var(--font-display);
    font-weight: 800;
    color: #fff !important;
    position: relative;
    z-index: 1;
  }

  .gt-hero p {
    margin: .35rem 0 0;
    font-size: .9rem;
    color: rgba(255, 255, 255, .9);
    position: relative;
    z-index: 1;
  }


  .gt-back {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    font-size: .86rem;
    font-weight: 700;
    color: var(--ink-soft);
    text-decoration: none;
    margin-bottom: .75rem;
  }

  .gt-back:hover {
    color: var(--brand-blue-start);
  }

  .gt-chip {
    background: rgba(255, 255, 255, .16);
    border: 1px solid rgba(255, 255, 255, .25);
    color: #fff;
    border-radius: 999px;
    padding: .25rem .6rem;
    font-size: .75rem;
    font-weight: 700;
  }


  /* ── Toast ── */
  .gt-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    padding: .75rem 1.25rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: .88rem;
    color: #fff;
    z-index: 9999;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .18);
    transform: translateY(120%);
    opacity: 0;
    transition: transform .35s ease, opacity .35s ease;
  }

  .gt-toast.show {
    transform: translateY(0);
    opacity: 1;
  }

  .gt-toast.success {
    background: linear-gradient(135deg, #00b09b, #56ab2f);
  }

  .gt-toast.error {
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
  }
</style>


<?php
/**
 * GSTR-1 Temp – B2B Invoices (4A, 4B, 6B, 6C)
 * Inline editable table, AJAX save to temp file
 */
$rows = $rows ?? [];

$states = [
  '01' => 'Jammu & Kashmir',
  '02' => 'Himachal Pradesh',
  '03' => 'Punjab',
  '04' => 'Chandigarh',
  '05' => 'Uttarakhand',
  '06' => 'Haryana',
  '07' => 'Delhi',
  '08' => 'Rajasthan',
  '09' => 'Uttar Pradesh',
  '10' => 'Bihar',
  '11' => 'Sikkim',
  '12' => 'Arunachal Pradesh',
  '13' => 'Nagaland',
  '14' => 'Manipur',
  '15' => 'Mizoram',
  '16' => 'Tripura',
  '17' => 'Meghalaya',
  '18' => 'Assam',
  '19' => 'West Bengal',
  '20' => 'Jharkhand',
  '21' => 'Odisha',
  '22' => 'Chhattisgarh',
  '23' => 'Madhya Pradesh',
  '24' => 'Gujarat',
  '25' => 'Daman & Diu',
  '26' => 'Dadra & Nagar Haveli',
  '27' => 'Maharashtra',
  '29' => 'Karnataka',
  '30' => 'Goa',
  '31' => 'Lakshadweep',
  '32' => 'Kerala',
  '33' => 'Tamil Nadu',
  '34' => 'Puducherry',
  '35' => 'Andaman & Nicobar',
  '36' => 'Telangana',
  '37' => 'Andhra Pradesh',
  '38' => 'Ladakh',
  '97' => 'Other Territory'
];

$uqcOptions = [
  'BAG'=>'BAG-Bags','BAL'=>'BAL-Bale','BDL'=>'BDL-Bundles','BOX'=>'BOX-Box','BTL'=>'BTL-Bottles',
  'BUN'=>'BUN-Bunches','CAN'=>'CAN-Cans','CBM'=>'CBM-Cubic Meters','CMS'=>'CMS-Centimeters',
  'CTN'=>'CTN-Cartons','DOZ'=>'DOZ-Dozens','DRM'=>'DRM-Drums','GMS'=>'GMS-Grammes',
  'GRS'=>'GRS-Gross','KGS'=>'KGS-Kilograms','KLR'=>'KLR-Kilolitre','KME'=>'KME-Kilometre',
  'LTR'=>'LTR-Litres','MLT'=>'MLT-Mililitre','MTR'=>'MTR-Meters','MTS'=>'MTS-Metric Ton',
  'NOS'=>'NOS-Numbers','OTH'=>'OTH-Others','PAC'=>'PAC-Packs','PCS'=>'PCS-Pieces',
  'PRS'=>'PRS-Pairs','QTL'=>'QTL-Quintal','ROL'=>'ROL-Rolls','SET'=>'SET-Sets',
  'SQF'=>'SQF-Square Feet','SQM'=>'SQM-Square Meters','SQY'=>'SQY-Square Yards',
  'TBS'=>'TBS-Tablets','THD'=>'THD-Thousands','TON'=>'TON-Tonnes','TUB'=>'TUB-Tubes',
  'UNT'=>'UNT-Units','YDS'=>'YDS-Yards'
];
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<style>
  /* Date picker input styling */
  .flatpickr-input {
    cursor: pointer !important;
  }

  input.date-picker-input.flatpickr-input,
  .date-picker-input {
    background-image: none !important;
    background-color: #fff !important;
  }

  .date-picker-input::placeholder {
    color: #2193b0 !important;
    opacity: .7 !important;
    font-size: .74rem;
  }

  .date-picker-input::-webkit-input-placeholder {
    color: #2193b0 !important;
    opacity: .7 !important;
  }

  .date-picker-input::-ms-input-placeholder {
    color: #2193b0 !important;
    opacity: .7 !important;
  }

  /* Colorful Flatpickr calendar theme */
  .flatpickr-calendar {
    box-shadow: 0 12px 40px rgba(33, 147, 176, .25) !important;
    border-radius: 14px !important;
    border: 2px solid rgba(33, 147, 176, .3) !important;
    overflow: hidden;
    font-family: inherit !important;
  }

  .flatpickr-months {
    background: linear-gradient(135deg, #2193b0 0%, #00b09b 50%, #8e2de2 100%) !important;
    border-radius: 12px 12px 0 0 !important;
    padding: 4px 0 !important;
  }

  .flatpickr-months .flatpickr-month {
    height: 38px !important;
  }

  .flatpickr-current-month {
    color: #fff !important;
    font-weight: 700 !important;
    font-size: 1rem !important;
  }

  .flatpickr-current-month .flatpickr-monthDropdown-months {
    background: transparent !important;
    color: #fff !important;
    font-weight: 700 !important;
    border: none !important;
  }

  .flatpickr-current-month .flatpickr-monthDropdown-months option {
    background: #fff;
    color: #172234;
  }

  .flatpickr-current-month input.cur-year {
    color: #fff !important;
    font-weight: 700 !important;
  }

  .flatpickr-months .flatpickr-prev-month,
  .flatpickr-months .flatpickr-next-month {
    fill: #fff !important;
    color: #fff !important;
  }

  .flatpickr-months .flatpickr-prev-month:hover,
  .flatpickr-months .flatpickr-next-month:hover {
    background: rgba(255, 255, 255, .2) !important;
    border-radius: 50% !important;
  }

  .flatpickr-months .flatpickr-prev-month svg,
  .flatpickr-months .flatpickr-next-month svg {
    fill: #fff !important;
  }

  span.flatpickr-weekday {
    color: #2193b0 !important;
    font-weight: 800 !important;
    font-size: .8rem !important;
    text-transform: uppercase !important;
  }

  .flatpickr-day {
    border-radius: 8px !important;
    font-weight: 600 !important;
    color: #172234 !important;
    transition: all .15s ease !important;
  }

  .flatpickr-day:hover {
    background: linear-gradient(135deg, rgba(33, 147, 176, .15), rgba(0, 176, 155, .15)) !important;
    border-color: rgba(33, 147, 176, .3) !important;
  }

  .flatpickr-day.today {
    border: 2px solid #00b09b !important;
    background: rgba(0, 176, 155, .08) !important;
    color: #00b09b !important;
    font-weight: 800 !important;
  }

  .flatpickr-day.selected,
  .flatpickr-day.selected:hover {
    background: linear-gradient(135deg, #2193b0, #00b09b) !important;
    border-color: transparent !important;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(33, 147, 176, .35) !important;
    font-weight: 800 !important;
  }

  .flatpickr-day.flatpickr-disabled {
    color: #ccc !important;
  }

  .flatpickr-innerContainer {
    padding: 6px 8px !important;
  }

  .invoice-header {
    padding: 2rem 1rem;
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    border-bottom: none;
    margin-bottom: 1.5rem;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
  }

  .invoice-header-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }

  .invoice-header-text h1 {
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-family: var(--font-display);
    font-weight: 800;
    color: #fff !important;
    margin: 0 0 .3rem;
    display: flex;
    align-items: center;
    gap: .75rem;
  }

  .invoice-header-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: rgba(255, 255, 255, .2);
    border: 1px solid rgba(255, 255, 255, .28);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex: 0 0 auto;
  }

  .invoice-header-text p {
    color: rgba(255, 255, 255, .85);
    font-size: .95rem;
    margin: 0;
  }

  input[type=number]::-webkit-outer-spin-button,
  input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  input[type=number] {
    -moz-appearance: textfield;
    appearance: textfield;
  }

  .invoice-container {
    max-width: 100%;
    padding: 0 1rem 3rem;
  }

  .invoice-table-wrapper {
    background: linear-gradient(135deg, rgba(42, 160, 255, .05), rgba(17, 153, 142, .04));
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-lg);
    overflow-x: auto;
    box-shadow: var(--shadow-sm);
    transition: all .3s;
  }

  .invoice-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .8rem;
    table-layout: fixed;
    min-width: 1650px;
  }

  .invoice-table thead {
    background: linear-gradient(135deg, #2193b0 0%, #00b09b 50%, #8e2de2 100%);
    position: sticky;
    top: 0;
    z-index: 20;
  }

  .invoice-table thead th {
    padding: .7rem .4rem;
    color: #fff;
    font-weight: 800;
    text-transform: uppercase;
    font-size: .7rem;
    letter-spacing: .3px;
    text-shadow: 0 1px 2px rgba(0, 0, 0, .1);
    white-space: normal;
    text-align: center;
    line-height: 1.15;
  }

  .invoice-table tbody tr {
    border-bottom: 1px solid rgba(0, 176, 155, .08);
    background: #fff;
    height: 42px;
    transition: background .18s;
  }

  .invoice-table tbody tr:nth-child(even) {
    background: rgba(0, 176, 155, .02);
  }

  .invoice-table tbody tr:hover {
    background: rgba(0, 176, 155, .06) !important;
  }

  .invoice-table tbody td {
    padding: .4rem .3rem;
    color: #516276;
    vertical-align: middle;
    font-size: .8rem;
    text-align: center;
  }

  .invoice-table tfoot tr {
    background: linear-gradient(135deg, rgba(33, 147, 176, .12), rgba(142, 45, 226, .08));
    border-top: 2px solid rgba(0, 176, 155, .28);
  }

  .invoice-table tfoot td {
    padding: .55rem .35rem;
    font-weight: 800;
    color: #172234;
    font-size: .82rem;
  }

  .invoice-total-label {
    text-align: center;
  }

  .invoice-total-value {
    text-align: center;
    font-family: 'Courier New', monospace;
  }

  .invoice-total-money {
    white-space: nowrap;
  }

  .invoice-total-money::before {
    content: '₹';
    color: #172234;
    font-weight: 800;
  }

  /* 16 columns: Chk | S.No | GSTIN | Trade Name | Inv No | Inv Date | Taxable | GST% | IGST | CGST | SGST | CESS | Inv Value | POS | Inv Type | RCM */
  .invoice-table th:nth-child(1),
  .invoice-table td:nth-child(1) {
    width: 3%;
  }

  .invoice-table th:nth-child(2),
  .invoice-table td:nth-child(2) {
    width: 3.5%;
  }

  .invoice-table th:nth-child(3),
  .invoice-table td:nth-child(3) {
    width: 10%;
  }

  .invoice-table th:nth-child(4),
  .invoice-table td:nth-child(4) {
    width: 10%;
  }

  .invoice-table th:nth-child(5),
  .invoice-table td:nth-child(5) {
    width: 8%;
  }

  .invoice-table th:nth-child(6),
  .invoice-table td:nth-child(6) {
    width: 7%;
  }

  .invoice-table th:nth-child(7),
  .invoice-table td:nth-child(7) {
    width: 8%;
  }

  .invoice-table th:nth-child(8),
  .invoice-table td:nth-child(8) {
    width: 5%;
  }

  .invoice-table th:nth-child(9),
  .invoice-table td:nth-child(9) {
    width: 7%;
  }

  .invoice-table th:nth-child(10),
  .invoice-table td:nth-child(10) {
    width: 7%;
  }

  .invoice-table th:nth-child(11),
  .invoice-table td:nth-child(11) {
    width: 7%;
  }

  .invoice-table th:nth-child(12),
  .invoice-table td:nth-child(12) {
    width: 6%;
  }

  .invoice-table th:nth-child(13),
  .invoice-table td:nth-child(13) {
    width: 8%;
  }

  .invoice-table th:nth-child(14),
  .invoice-table td:nth-child(14) {
    width: 8%;
  }

  .invoice-table th:nth-child(15),
  .invoice-table td:nth-child(15) {
    width: 10%;
  }

  .invoice-table th:nth-child(16),
  .invoice-table td:nth-child(16) {
    width: 8%;
  }

  .ie-input,
  .ie-select {
    width: 100%;
    padding: .35rem .3rem;
    border: 1.5px solid var(--border-strong);
    border-radius: var(--radius-sm);
    font-size: .76rem;
    background: #fff;
    color: var(--ink);
    outline: none;
    box-sizing: border-box;
    transition: border-color .18s;
    text-align: center;
  }

  .ie-input:focus,
  .ie-select:focus {
    border-color: var(--brand-blue-start);
    box-shadow: 0 0 0 3px rgba(91, 124, 250, .14);
    background: #f8fbff;
  }

  .ie-input[readonly] {
    background: rgba(33, 147, 176, .04);
    color: #516276;
    cursor: default;
    border-color: rgba(0, 0, 0, .06);
  }

  .ie-input.ie-number {
    text-align: center;
    font-family: 'Courier New', monospace;
  }

  .ie-input.ie-money {
    padding-left: 1.2rem;
    text-align: left;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Ctext x='2' y='14' font-size='14' font-family='Segoe UI, Arial, sans-serif' fill='%23516276'%3E%E2%82%B9%3C/text%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: .35rem center;
    background-size: 12px 12px;
  }

  .ie-select {
    cursor: pointer;
  }

  .select-cell input {
    width: 14px;
    height: 14px;
    accent-color: #2193b0;
    cursor: pointer;
  }

  .invoice-action-bar {
    margin-top: 1.2rem;
    padding: 1rem 1.2rem;
    background: linear-gradient(135deg, rgba(42, 160, 255, .07), rgba(17, 153, 142, .05));
    border-top: 2px solid var(--border-strong);
    border-radius: var(--radius-md);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: .6rem;
  }

  .action-group {
    display: flex;
    gap: .6rem;
    flex-wrap: wrap;
    align-items: center;
  }

  .btn-invoice-primary {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: 10px;
    border: 0;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
    color: #fff;
    box-shadow: 0 4px 14px rgba(42, 160, 255, .2);
    transition: transform .2s, filter .2s;
  }

  .btn-invoice-primary:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
  }

  .btn-invoice-outline {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .55rem 1rem;
    border-radius: var(--radius-sm);
    border: 1.5px solid rgba(255, 255, 255, .5);
    background: rgba(255, 255, 255, .15);
    color: #fff;
    font-weight: 700;
    font-size: .83rem;
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
  }

  .btn-invoice-outline:hover {
    background: rgba(255, 255, 255, .25);
    border-color: rgba(255, 255, 255, .7);
    transform: translateY(-2px);
    color: #fff;
  }

  .btn-invoice-danger {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: var(--radius-sm);
    border: 0;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    box-shadow: 0 4px 14px rgba(239, 68, 68, .2);
    transition: transform .2s, filter .2s;
  }

  .btn-invoice-danger:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
  }

  .btn-invoice-warning {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: var(--radius-sm);
    border: 0;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    background: linear-gradient(135deg, var(--brand-orange-start), var(--brand-orange-end));
    color: #1f2937;
    box-shadow: 0 4px 14px rgba(247, 151, 30, .2);
    transition: transform .2s, filter .2s;
  }

  .btn-invoice-warning:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
  }

  .btn-invoice-info {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: 10px;
    border: 0;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    box-shadow: 0 4px 14px rgba(102, 126, 234, .2);
    transition: transform .2s, filter .2s;
  }

  .btn-invoice-info:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
  }

  .btn-invoice-export {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: 10px;
    border: 0;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: #fff;
    box-shadow: 0 4px 14px rgba(17, 153, 142, .2);
    transition: transform .2s, filter .2s;
  }

  .btn-invoice-export:hover {
    transform: translateY(-2px);
    filter: brightness(1.08);
  }

  .btn-invoice-exit {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .6rem 1.1rem;
    border-radius: 10px;
    border: 1.5px solid var(--border-strong);
    background: #fff;
    color: var(--ink-soft);
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    text-decoration: none;
    transition: all .2s;
  }

  .btn-invoice-exit:hover {
    background: #f8fafc;
    color: var(--ink);
    border-color: #cbd5e1;
    transform: translateY(-2px);
  }

  input.hsn-locked {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: left 8px center !important;
    background-size: 14px 14px !important;
    padding-left: 28px !important;
  }

  input.hsn-unlocked {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2310b981' viewBox='0 0 16 16'%3E%3Cpath d='M11 1a2 2 0 0 0-2 2v4a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h5V3a3 3 0 0 1 6 0v4h-1V3a2 2 0 0 0-2-2z'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: left 8px center !important;
    background-size: 14px 14px !important;
    padding-left: 28px !important;
  }



  .validation-error,
  .ie-input.validation-error,
  .ie-select.validation-error,
  .ie-input.validation-error[readonly] {
    border-color: #b91c1c !important;
    background: #dc2626 !important;
    color: #fff !important;
  }

  .validation-error::placeholder,
  .ie-input.validation-error::placeholder {
    color: rgba(255, 255, 255, .88) !important;
  }

  .validation-ok,
  .ie-input.validation-ok,
  .ie-select.validation-ok,
  .ie-input.validation-ok[readonly] {
    border-color: #15803d !important;
    background: #16a34a !important;
    color: #fff !important;
  }

  .gstin-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8px;
    color: #fff;
    font-weight: 900;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
  }

  .gstin-cell-wrap {
    position: relative;
  }

  .gt-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    padding: .75rem 1.25rem;
    border-radius: var(--radius-sm);
    font-weight: 700;
    font-size: .88rem;
    color: #fff;
    z-index: 9999;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .18);
    transform: translateY(120%);
    opacity: 0;
    transition: transform .35s, opacity .35s;
  }

  .gt-toast.show {
    transform: translateY(0);
    opacity: 1;
  }

  .gt-toast.success {
    background: linear-gradient(135deg, #00b09b, #56ab2f);
  }

  .gt-toast.error {
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
  }

  /* Read-only / disabled inputs styling inside table to make them look like plain text */
  .invoice-table tbody tr.editable-row td input.ie-input[readonly]:not(.validation-error):not(.validation-ok),
  .invoice-table tbody tr.editable-row td select.ie-select[disabled]:not(.validation-error):not(.validation-ok),
  .invoice-table tbody tr.editable-row td input.ie-input.date-picker-input[disabled]:not(.validation-error):not(.validation-ok) {
    background-color: transparent !important;
    border: none !important;
    color: #516276 !important;
    pointer-events: none !important;
    box-shadow: none !important;
    text-align: center !important;
    padding: 0 !important;
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
  }

  .invoice-table tbody tr.editable-row td select.ie-select[disabled] {
    background-image: none !important;
  }

  /* 17th column width (Action) */
  .invoice-table th:nth-child(17),
  .invoice-table td:nth-child(17) {
    width: 5%;
  }

  .btn-edit-row {
    color: var(--brand-blue-start);
    border-color: rgba(33, 147, 176, 0.3);
    background-color: rgba(33, 147, 176, 0.05);
    border-radius: 6px;
    transition: all 0.2s;
  }

  .btn-edit-row:hover {
    color: #fff !important;
    background-color: var(--brand-blue-start) !important;
    border-color: var(--brand-blue-start) !important;
  }

  /* ── Modern Modal Styling ── */
  #invoiceModal .modal-content {
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1), 0 5px 15px rgba(0, 0, 0, 0.05);
    border: none;
    overflow: hidden;
  }

  #invoiceModal .modal-header {
    background: linear-gradient(135deg, var(--brand-teal-start) 0%, var(--brand-blue-start) 55%, var(--brand-purple-start) 100%);
    padding: 1.2rem 1.5rem;
  }

  #invoiceModal .modal-title {
    font-family: var(--font-display);
    font-weight: 800;
    font-size: 1.2rem;
  }

  #invoiceModal .modal-body {
    background-color: #f8fafc;
    padding: 1.75rem;
  }

  #invoiceModal .card {
    border: 1px solid rgba(0, 0, 0, 0.04);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    margin-bottom: 1.25rem;
  }

  #invoiceModal .form-label {
    font-weight: 700;
    color: #475569;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.4rem;
  }

  #invoiceModal .form-control,
  #invoiceModal .form-select {
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.55rem 0.75rem;
    font-size: 0.88rem;
    transition: all 0.2s ease-in-out;
  }

  #invoiceModal .form-control:focus,
  #invoiceModal .form-select:focus {
    border-color: var(--brand-blue-start);
    box-shadow: 0 0 0 3px rgba(91, 124, 250, 0.15);
    background-color: #fff;
  }

  #invoiceModal .form-control[readonly] {
    background-color: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
  }

  #invoiceModal .input-group-text {
    background-color: #f1f5f9;
    border: 1.5px solid #e2e8f0;
    border-right: none;
    color: #64748b;
    font-weight: 600;
    font-size: 0.88rem;
  }

  #invoiceModal .modal-footer {
    background-color: #f1f5f9;
    border-top: 1px solid rgba(0, 0, 0, 0.05);
    padding: 1rem 1.5rem;
  }

  #invoiceModal .is-invalid {
    border-color: #ef4444 !important;
    background-image: none !important;
  }

  #invoiceModal .is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
  }

  #invoiceModal .is-valid {
    border-color: #22c55e !important;
    background-image: none !important;
  }

  #invoiceModal .is-valid:focus {
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15) !important;
  }

  /* Hide validation feedback inside modal by default */
  #invoiceModal .invalid-feedback {
    display: none !important;
  }

  /* Preview Modal custom styling */
  #excelPreviewModal .modal-content {
    border-radius: 16px;
    border: none;
    overflow: hidden;
  }
  
  #excelPreviewModal .badge {
    font-size: 0.75rem;
    font-weight: 600;
  }
  
  #excelPreviewModal .bg-success-subtle {
    background-color: rgba(22, 163, 74, 0.1) !important;
  }
  #excelPreviewModal .text-success {
    color: #16a34a !important;
  }
  
  #excelPreviewModal .bg-danger-subtle {
    background-color: rgba(220, 53, 69, 0.1) !important;
  }
  #excelPreviewModal .text-danger {
    color: #dc3545 !important;
  }

  /* HSN dynamic items table inside modal */
  #hsnItemsTable th {
    background-color: #f1f5f9;
    color: #475569;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
    padding: 0.5rem;
    border-color: #e2e8f0;
    text-align: center;
  }
  #hsnItemsTable td {
    padding: 0.4rem;
    border-color: #e2e8f0;
    vertical-align: middle;
  }
  #invoiceModal .form-control-sm,
  #invoiceModal .form-select-sm {
    padding: 0.35rem 0.5rem;
    font-size: 0.82rem;
    border-radius: 6px;
  }
</style>



<div class="gt-shell">
  <a href="<?= site_url('tax/gst-return/' . $pid) ?>" class="gt-back">
    <i class="bi bi-arrow-left-circle"></i> Back to Return Types
  </a>

  <!-- Hero -->
  <div class="gt-hero">

    <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.5rem;position:relative;z-index:1;">
      <h2><i class="bi bi-file-earmark-text"></i> <?= strtoupper((string) ($returnType ?? 'GSTR1')) === 'GSTR1A' ? 'GSTR-1A' : 'GSTR-1' ?> Filing</h2>
      <span class="gt-chip"><?= $name ?></span>
      <span class="gt-chip">GSTIN: <?= $pgstin ?></span>
    </div>
  </div>


  <!-- Table -->
  <div class="invoice-container">
    <div class="invoice-table-wrapper">
      <table class="invoice-table" id="b2bTable">
        <thead>
          <tr>
            <th><input type="checkbox" id="selectAll"></th>
            <th>S.No</th>
            <th>GSTIN/UIN</th>
            <th>Trade Name</th>
            <th>Invoice No</th>
            <th>Invoice Date</th>
            <th>Taxable Value</th>
            <th>GST %</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
            <th>CESS</th>
            <th>Invoice Value</th>
            <th>Place of Supply</th>
            <th>Invoice Type</th>
            <th>RCM Applicable</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="b2bBody"></tbody>
        <tfoot>
          <tr>
            <td colspan="4" class="invoice-total-label">Total</td>
            <td style="text-align:center" id="totB2bCount">0 Invoices</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bTaxable">0.00</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bIgst">0.00</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bCgst">0.00</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bSgst">0.00</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bCess">0.00</td>
            <td class="invoice-total-value invoice-total-money" id="totB2bInvoice">0.00</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
            <td class="invoice-total-value" style="text-align:center;color:#aaa">&mdash;</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Actions -->
    <div class="invoice-action-bar">
      <div class="action-group">
        <button class="btn-invoice-primary" onclick="addRow()"><i class="bi bi-plus-lg"></i> Add Row</button>
        <a class="btn-invoice-info text-white" href="<?= base_url('excel/B2B-excel-formate.xlsx') ?>" download="B2B-excel-formate.xlsx" style="text-decoration:none;"><i class="bi bi-download"></i> Download Excel Format</a>
        <button class="btn-invoice-warning text-dark" onclick="triggerExcelUpload()"><i class="bi bi-upload"></i> Import Excel Sheet</button>
        <input type="file" id="excelFileInput" accept=".xlsx, .xls" style="display:none;" onchange="handleExcelUpload(event)">
      </div>
      <div class="action-group">
        <button class="btn-invoice-warning" onclick="validateAll()"><i class="bi bi-check2-all"></i> Validate All</button>
        <button class="btn-invoice-export" onclick="exportCSV()"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</button>
        <button class="btn-invoice-danger" onclick="deleteSelected()"><i class="bi bi-trash3"></i> Delete</button>
        <button class="btn-invoice-primary" onclick="saveAll()"><i class="bi bi-floppy"></i> Save & Close</button>
        <a class="btn-invoice-exit" href="<?= site_url('tax/gst-return/' . $pid . (strtoupper((string) ($returnType ?? 'GSTR1')) === 'GSTR1A' ? '/gstr1a' : '/gstr1')) ?>"><i class="bi bi-x-circle"></i> Exit</a>
      </div>
    </div>
  </div>

  <div class="gt-toast" id="gtToast"></div>

  <!-- Modern Invoice Entry Modal -->
  <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0 text-white">
          <h5 class="modal-title" id="invoiceModalLabel">
            <i class="bi bi-file-earmark-plus"></i> <span id="modalActionTitle">Add Invoice</span>
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="modalForm" novalidate onsubmit="return false;">
            <!-- Section 1: Party Details -->
            <div class="card border-0 p-3 mb-3">
              <h6 class="text-uppercase text-secondary font-weight-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px; border-bottom: 2px solid rgba(33, 147, 176, 0.1); padding-bottom: 0.4rem;">
                <i class="bi bi-person-badge text-primary"></i> Party Details
              </h6>
              <div class="row g-3">
                <div class="col-md-4">
                  <label for="m_gstin" class="form-label">GSTIN/UIN <span class="text-danger">*</span></label>
                  <div class="position-relative">
                    <input type="text" id="m_gstin" class="form-control text-uppercase" placeholder="e.g. 27AABCU9603R1ZM" maxlength="15">
                    <span id="m_gstin_loading" class="spinner-border spinner-border-sm text-primary position-absolute d-none" style="right: 12px; top: 12px;" role="status"></span>
                    <span id="m_gstin_success" class="bi bi-check-circle-fill text-success position-absolute d-none" style="right: 12px; top: 8px; font-size: 1.1rem;"></span>
                  </div>
                  <div class="invalid-feedback" id="m_gstin_feedback">Invalid GSTIN format.</div>
                </div>
                <div class="col-md-4">
                  <label for="m_trade_name" class="form-label">Trade Name</label>
                  <input type="text" id="m_trade_name" class="form-control" placeholder="Auto-fetched from GSTIN" readonly>
                </div>
                <div class="col-md-4">
                  <label for="m_place_of_supply" class="form-label">Place of Supply <span class="text-danger">*</span></label>
                  <select id="m_place_of_supply" class="form-select"></select>
                  <div class="invalid-feedback">Please select Place of Supply.</div>
                </div>
              </div>
            </div>

            <!-- Section 2: Invoice Details -->
            <div class="card border-0 p-3 mb-3">
              <h6 class="text-uppercase text-secondary font-weight-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px; border-bottom: 2px solid rgba(33, 147, 176, 0.1); padding-bottom: 0.4rem;">
                <i class="bi bi-receipt text-primary"></i> Invoice Details
              </h6>
              <div class="row g-3">
                <div class="col-md-3">
                  <label for="m_invoice_no" class="form-label">Invoice No <span class="text-danger">*</span></label>
                  <input type="text" id="m_invoice_no" class="form-control text-uppercase" placeholder="e.g. INV-001">
                  <div class="invalid-feedback">Please enter Invoice Number.</div>
                </div>
                <div class="col-md-3">
                  <label for="m_invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                  <input type="text" id="m_invoice_date" class="form-control date-picker-input bg-white" placeholder="dd-mm-yyyy">
                  <div class="invalid-feedback">Please select a valid Invoice Date.</div>
                </div>
                <div class="col-md-3">
                  <label for="m_invoice_type" class="form-label">Invoice Type <span class="text-danger">*</span></label>
                  <select id="m_invoice_type" class="form-select"></select>
                  <div class="invalid-feedback">Please select Invoice Type.</div>
                </div>
                <div class="col-md-3">
                  <label for="m_rcm" class="form-label">RCM Applicable <span class="text-danger">*</span></label>
                  <select id="m_rcm" class="form-select"></select>
                  <div class="invalid-feedback">Please select RCM status.</div>
                </div>
              </div>
            </div>

            <!-- Section HSN: Item Details -->
            <div class="card border-0 p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-3" style="border-bottom: 2px solid rgba(33, 147, 176, 0.1); padding-bottom: 0.4rem;">
                <h6 class="text-uppercase text-secondary font-weight-bold m-0" style="font-size: 0.78rem; letter-spacing: 0.5px;">
                  <i class="bi bi-box-seam text-primary"></i> HSN / Item Details
                </h6>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addHsnRow()" style="border-radius: 6px; font-size: 0.75rem;">
                  <i class="bi bi-plus-circle"></i> Add Row
                </button>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0" id="hsnItemsTable" style="font-size: 0.82rem; min-width: 800px;">
                  <thead>
                    <tr>
                      <th style="width: 18%;">HSN Code</th>
                      <th style="width: 32%;">Description</th>
                      <th style="width: 15%;">UQC</th>
                      <th style="width: 12%;">Quantity</th>
                      <th style="width: 12%;">Price (Unit)</th>
                      <th style="width: 12%;">Total</th>
                      <th style="width: 5%;"></th>
                    </tr>
                  </thead>
                  <tbody id="hsnItemsBody">
                    <!-- Dynamic Rows go here -->
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Section 3: Tax & Values -->
            <div class="card border-0 p-3 mb-3">
              <h6 class="text-uppercase text-secondary font-weight-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px; border-bottom: 2px solid rgba(33, 147, 176, 0.1); padding-bottom: 0.4rem;">
                <i class="bi bi-calculator text-primary"></i> Tax & Values
              </h6>
              <div class="row g-3">
                <div class="col-md-3">
                  <label for="m_taxable_value" class="form-label">Taxable Value <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="text" id="m_taxable_value" class="form-control" placeholder="10,000" style="font-family: 'Courier New', monospace; font-weight: bold;">
                    <div class="invalid-feedback">Please enter a valid Taxable Value > 0.</div>
                  </div>
                </div>
                <div class="col-md-2">
                  <label for="m_gst_percent" class="form-label">GST % <span class="text-danger">*</span></label>
                  <select id="m_gst_percent" class="form-select"></select>
                  <div class="invalid-feedback">GST% must be > 0.</div>
                </div>
                <div class="col-md-2">
                  <label for="m_igst" class="form-label">IGST</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="text" id="m_igst" class="form-control font-monospace" readonly>
                  </div>
                </div>
                <div class="col-md-2">
                  <label for="m_cgst" class="form-label">CGST</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="text" id="m_cgst" class="form-control font-monospace" readonly>
                  </div>
                </div>
                <div class="col-md-3">
                  <label for="m_sgst" class="form-label">SGST</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="text" id="m_sgst" class="form-control font-monospace" readonly>
                  </div>
                </div>
              </div>
              <div class="row g-3 mt-1">
                <div class="col-md-4">
                  <label for="m_cess" class="form-label">CESS</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="text" id="m_cess" class="form-control" placeholder="0" style="font-family: 'Courier New', monospace; font-weight: bold;">
                    <div class="invalid-feedback">CESS must be a valid number >= 0.</div>
                  </div>
                </div>
                <div class="col-md-8">
                  <label for="m_invoice_value" class="form-label">Invoice Value (Total)</label>
                  <div class="input-group">
                    <span class="input-group-text" style="background-color: var(--brand-blue-start); border-color: var(--brand-blue-start); color: #fff;">₹</span>
                    <input type="text" id="m_invoice_value" class="form-control text-dark font-monospace" readonly style="font-size: 1.05rem; font-weight: 800; border-color: var(--brand-blue-start); border-width: 1.5px;">
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-outline-secondary font-weight-bold px-3 py-2" data-bs-dismiss="modal" style="border-radius: 8px; border: 1.5px solid rgba(0,0,0,0.15); font-family: var(--font-display);">Cancel</button>
          <button type="button" class="btn btn-warning font-weight-bold px-3 py-2 text-dark" onclick="validateModalFields(true)" style="border-radius: 8px; font-family: var(--font-display);"><i class="bi bi-check-circle"></i> Validate Only</button>
          <button type="button" class="btn btn-primary font-weight-bold px-4 py-2" onclick="saveModal()" style="border-radius: 8px; font-family: var(--font-display); background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end)); border: 0; box-shadow: 0 4px 12px rgba(42, 160, 255, 0.2);"><i class="bi bi-save"></i> Save & Apply</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Excel Import Preview Modal -->
  <div class="modal fade" id="excelPreviewModal" tabindex="-1" aria-labelledby="excelPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
        <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, var(--brand-teal-start) 0%, var(--brand-blue-start) 55%, var(--brand-purple-start) 100%); padding: 1.25rem 1.5rem;">
          <h5 class="modal-title font-weight-bold" id="excelPreviewModalLabel" style="font-family: var(--font-display); font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">
            <i class="bi bi-file-earmark-spreadsheet"></i> Excel Import Preview
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4" style="background-color: #f8fafc;">
          <div class="alert alert-info border-0 mb-3" style="border-radius: 10px; background-color: rgba(33, 147, 176, 0.08); color: #1d4ed8;">
            <i class="bi bi-info-circle-fill me-2"></i> Review the rows parsed from your excel file below. Checked rows will be imported to the main table. Rows with validation errors cannot be selected.
          </div>
          
          <div class="table-responsive" style="max-height: 450px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff;">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem; min-width: 1000px;">
              <thead class="table-light sticky-top" style="z-index: 10;">
                <tr>
                  <th style="width: 50px; text-align: center;"><input type="checkbox" id="previewSelectAll" checked onclick="togglePreviewAll(this)"></th>
                  <th style="width: 70px; text-align: center;">Row</th>
                  <th style="width: 150px;">GSTIN/UIN</th>
                  <th style="width: 120px;">Invoice No</th>
                  <th style="width: 110px;">Date</th>
                  <th style="width: 120px; text-align: right;">Taxable Value</th>
                  <th style="width: 80px; text-align: center;">Rate</th>
                  <th style="width: 100px; text-align: center;">POS</th>
                  <th>Validation Status / Errors</th>
                </tr>
              </thead>
              <tbody id="excelPreviewTableBody"></tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer border-0 p-3" style="background-color: #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
          <div class="text-secondary font-weight-bold" style="font-size: 0.88rem;" id="excelImportSummaryText">
            0 of 0 Invoices selected for import
          </div>
          <div style="display: flex; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary font-weight-bold px-3 py-2" data-bs-dismiss="modal" style="font-size: 0.85rem; border-radius: 8px;">Cancel</button>
            <button type="button" class="btn btn-primary font-weight-bold px-4 py-2" id="btnExcelImportApply" onclick="applyExcelImport()" style="font-size: 0.85rem; border-radius: 8px; background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end)); border: 0; box-shadow: 0 4px 12px rgba(42, 160, 255, 0.2);"><i class="bi bi-file-earmark-arrow-down"></i> Import Selected Invoices</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Excel Import Loader Overlay -->
  <div id="excelImportLoader" class="d-none" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.7); z-index: 99999; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; backdrop-filter: blur(4px); transition: all 0.3s;">
    <div class="spinner-border text-light" style="width: 3.5rem; height: 3.5rem;" role="status"></div>
    <h4 class="mt-4" style="font-family: var(--font-display); font-weight: 700;">Importing Excel Invoices</h4>
    <p class="text-white-50 mt-2" id="excelLoaderText">Parsing excel sheet...</p>
  </div>

</div>

<script>
  const BASE = <?= json_encode((string) ($gstBaseUrl ?? site_url('gst'))) ?>;
  const GSTIN_SEARCH_URL = '<?= site_url("tax/gst-parties/search-gstin") ?>';
  const STATES = <?= json_encode($states) ?>;
  const UQC = <?= json_encode($uqcOptions) ?>;
  const INIT_ROWS = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  const PARTY_GSTIN = '<?= esc(strtoupper((string) (($meta['gstin'] ?? '') ?: ''))) ?>';
  const PARTY_STATE_CODE = PARTY_GSTIN.slice(0, 2);
  const gstinTradeNameCache = new Map();
  let rowCounter = 0;
  let activeEditRow = null;

  function showToast(msg, type) {
    const t = document.getElementById('gtToast');
    t.textContent = msg;
    t.className = 'gt-toast ' + type + ' show';
    setTimeout(() => t.classList.remove('show'), 3000);
  }

  function isValidGstinFormat(value) {
    return /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test((value || '').trim().toUpperCase());
  }

  function fetchTradeNameByGstin(gstin) {
    const normalizedGstin = (gstin || '').trim().toUpperCase();
    if (gstinTradeNameCache.has(normalizedGstin)) {
      return Promise.resolve(gstinTradeNameCache.get(normalizedGstin));
    }

    console.log("GSTIN API Search started for:", normalizedGstin);
    return fetch(GSTIN_SEARCH_URL + '?gstin=' + encodeURIComponent(normalizedGstin), {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(async response => {
        const text = await response.text();
        console.log(`GSTIN API Response status for ${normalizedGstin}: ${response.status} ${response.statusText}`);
        try {
          const data = JSON.parse(text);
          console.log(`GSTIN API Parsed JSON data for ${normalizedGstin}:`, data);
          if (data.ok) {
            gstinTradeNameCache.set(normalizedGstin, data);
          } else {
            console.warn(`GSTIN API returned unsuccessful status for ${normalizedGstin}:`, data.message || data);
          }
          return data;
        } catch (e) {
          console.error(`Failed to parse GSTIN API response for ${normalizedGstin} as JSON:`, e);
          console.error("Raw response body:", text);
          return { ok: false, message: "Server error or invalid response format." };
        }
      })
      .catch(err => {
        console.error(`GSTIN API network/connection error for ${normalizedGstin}:`, err);
        return { ok: false, message: "API connection error. Check console for logs." };
      });
  }

  function applyTradeNameLookup(tr, showError) {
    const gstinEl = tr.querySelector('[data-col="gstin"]');
    const tradeNameEl = tr.querySelector('[data-col="trade_name"]');
    const normalizedGstin = (gstinEl.value || '').trim().toUpperCase();

    if (!isValidGstinFormat(normalizedGstin)) {
      return;
    }

    if (tr.dataset.lookupResolvedGstin === normalizedGstin || tr.dataset.lookupPendingGstin === normalizedGstin) {
      return;
    }

    tr.dataset.lookupPendingGstin = normalizedGstin;
    fetchTradeNameByGstin(normalizedGstin)
      .then(data => {
        tr.dataset.lookupPendingGstin = '';
        if ((gstinEl.value || '').trim().toUpperCase() !== normalizedGstin) {
          return;
        }

        if (!data.ok) {
          tr.dataset.lookupResolvedGstin = '';
          if (showError) {
            showToast(data.message || 'Unable to fetch trade name for this GSTIN.', 'error');
          }
          return;
        }

        const resolvedTradeName = (data.trade_name || data.legal_name || '').trim();
        if (!resolvedTradeName) {
          tr.dataset.lookupResolvedGstin = '';
          return;
        }

        tr.dataset.lookupResolvedGstin = normalizedGstin;
        tradeNameEl.value = resolvedTradeName;
        tradeNameEl.dataset.autoFilledName = resolvedTradeName;
      })
      .catch(() => {
        tr.dataset.lookupPendingGstin = '';
        tr.dataset.lookupResolvedGstin = '';
        if (showError) {
          showToast('Unable to fetch trade name for this GSTIN.', 'error');
        }
      });
  }

  function posOptions(sel) {
    let h = '<option value="">-- Select --</option>';
    for (const [c, n] of Object.entries(STATES)) h += `<option value="${c}"${sel===c?' selected':''}>${c} - ${n}</option>`;
    return h;
  }

  function gstOptions(sel) {
    return [0, 0.25, 1.5, 3, 5, 12, 18, 28].map(r => `<option value="${r}"${parseFloat(sel)===r?' selected':''}>${r}%</option>`).join('');
  }

  function invoiceTypeOptions(sel) {
    const options = [
      ['R', 'Regular'],
      ['SEWP', 'SEZ WP'],
      ['SEWOP', 'SEZ WOP'],
      ['DE', 'Deemed Exp'],
      ['CBW', 'CBW']
    ];
    return options.map(([value, label]) => `<option value="${value}"${sel===value?' selected':''}>${label}</option>`).join('');
  }

  function rcmOptions(sel) {
    return [
      ['N', 'No'],
      ['Y', 'Yes']
    ].map(([value, label]) => `<option value="${value}"${sel===value?' selected':''}>${label}</option>`).join('');
  }

  function fmtInd(n) {
    n = parseFloat(n) || 0;
    const [int, dec] = n.toFixed(2).split('.');
    const sign = int.startsWith('-') ? '-' : '';
    const abs = int.replace('-', '');
    if (abs.length <= 3) return sign + abs + '.' + dec;
    const last3 = abs.slice(-3);
    const rest = abs.slice(0, -3);
    return sign + rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + ',' + last3 + '.' + dec;
  }

  function parseMoney(v) {
    return parseFloat(String(v).replace(/,/g, '')) || 0;
  }

  function resolveInvoiceStateCode(tr) {
    const gstin = (tr.querySelector('[data-col="gstin"]').value || '').trim().toUpperCase();
    if (gstin.length >= 2) {
      return gstin.substring(0, 2);
    }

    return (tr.querySelector('[data-col="place_of_supply"]').value || '').trim();
  }

  function isInterStateSupply(tr) {
    const invoiceStateCode = resolveInvoiceStateCode(tr);

    if (PARTY_STATE_CODE && invoiceStateCode) {
      return PARTY_STATE_CODE !== invoiceStateCode;
    }

    const pos = (tr.querySelector('[data-col="place_of_supply"]').value || '').trim();
    const gstin = (tr.querySelector('[data-col="gstin"]').value || '').trim().toUpperCase();
    const gstinState = gstin.substring(0, 2);

    return !!(pos && gstinState && pos !== gstinState);
  }

  function createRow(d) {
    d = d || {};
    rowCounter++;
    const tr = document.createElement('tr');
    tr.className = 'editable-row';
    tr.hsnRows = d.hsn_rows || [];
    tr.innerHTML = `
    <td class="select-cell"><input type="checkbox" class="row-chk"></td>
    <td style="text-align:center;font-weight:700">${rowCounter}</td>
    <td><input class="ie-input" data-col="gstin" value="${esc(d.gstin)}" readonly></td>
    <td><input class="ie-input" data-col="trade_name" value="${esc(d.trade_name)}" readonly></td>
    <td><input class="ie-input" data-col="invoice_no" value="${esc(d.invoice_no)}" readonly></td>
    <td><input class="ie-input date-picker-input" data-col="invoice_date" type="text" value="${fmtDate(d.invoice_date)}" disabled></td>
    <td><input class="ie-input ie-number ie-money" data-col="taxable_value" type="text" value="${d.taxable_value?fmtInd(d.taxable_value):'0.00'}" readonly></td>
    <td><select class="ie-select" data-col="gst_percent" disabled>${gstOptions(d.gst_percent!=null?d.gst_percent:0)}</select></td>
    <td><input class="ie-input ie-number ie-money" data-col="igst" readonly value="${d.igst?fmtInd(d.igst):'0.00'}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cgst" readonly value="${d.cgst?fmtInd(d.cgst):'0.00'}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="sgst" readonly value="${d.sgst?fmtInd(d.sgst):'0.00'}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="cess" readonly value="${fmtInd(d.cess||0)}"></td>
    <td><input class="ie-input ie-number ie-money" data-col="invoice_value" readonly value="${d.invoice_value?fmtInd(d.invoice_value):'0.00'}"></td>
    <td><select class="ie-select" data-col="place_of_supply" disabled>${posOptions(d.place_of_supply||'')}</select></td>
    <td><select class="ie-select" data-col="invoice_type" disabled>${invoiceTypeOptions(d.invoice_type || 'R')}</select></td>
    <td><select class="ie-select" data-col="rcm" disabled>${rcmOptions(d.rcm || 'N')}</select></td>
    <td style="text-align:center">
      <button type="button" class="btn btn-sm btn-edit-row py-0 px-2" onclick="openEditModal(this)">
        <i class="bi bi-pencil-square"></i>
      </button>
    </td>
  `;
    tr.addEventListener('dblclick', function(e) {
      if (e.target.tagName !== 'INPUT' || !e.target.classList.contains('row-chk')) {
        openEditModal(tr.querySelector('.btn-edit-row'));
      }
    });
    document.getElementById('b2bBody').appendChild(tr);
    return tr;
  }

  function calcRow(tr) {
    const tv = parseMoney(tr.querySelector('[data-col="taxable_value"]').value);
    const rate = parseFloat(tr.querySelector('[data-col="gst_percent"]').value) || 0;
    const cess = parseMoney(tr.querySelector('[data-col="cess"]').value);
    const isInter = isInterStateSupply(tr);
    const tax = +(tv * rate / 100).toFixed(2);
    if (isInter) {
      tr.querySelector('[data-col="igst"]').value = fmtInd(tax);
      tr.querySelector('[data-col="cgst"]').value = fmtInd(0);
      tr.querySelector('[data-col="sgst"]').value = fmtInd(0);
    } else {
      tr.querySelector('[data-col="igst"]').value = fmtInd(0);
      tr.querySelector('[data-col="cgst"]').value = fmtInd(tax / 2);
      tr.querySelector('[data-col="sgst"]').value = fmtInd(tax / 2);
    }
    tr.querySelector('[data-col="invoice_value"]').value = fmtInd(tv + tax + cess);
    updateTotals();
  }

  function updateTotals() {
    let taxable = 0,
      igst = 0,
      cgst = 0,
      sgst = 0,
      cess = 0,
      invoice = 0;
    let invoiceCount = 0;
    const rows = document.querySelectorAll('#b2bBody tr');
    rows.forEach(tr => {
      if ((tr.querySelector('[data-col="invoice_no"]').value || '').trim()) invoiceCount++;
      taxable += parseMoney(tr.querySelector('[data-col="taxable_value"]').value);
      igst += parseMoney(tr.querySelector('[data-col="igst"]').value);
      cgst += parseMoney(tr.querySelector('[data-col="cgst"]').value);
      sgst += parseMoney(tr.querySelector('[data-col="sgst"]').value);
      cess += parseMoney(tr.querySelector('[data-col="cess"]').value);
      invoice += parseMoney(tr.querySelector('[data-col="invoice_value"]').value);
    });
    document.getElementById('totB2bCount').textContent = invoiceCount + (invoiceCount === 1 ? ' Invoice' : ' Invoices');
    document.getElementById('totB2bTaxable').textContent = fmtInd(taxable);
    document.getElementById('totB2bIgst').textContent = fmtInd(igst);
    document.getElementById('totB2bCgst').textContent = fmtInd(cgst);
    document.getElementById('totB2bSgst').textContent = fmtInd(sgst);
    document.getElementById('totB2bCess').textContent = fmtInd(cess);
    document.getElementById('totB2bInvoice').textContent = fmtInd(invoice);
  }

  function addRow() {
    openAddModal();
  }

  function deleteSelected() {
    document.querySelectorAll('#b2bBody .row-chk:checked').forEach(cb => cb.closest('tr').remove());
    renumber();
    updateTotals();
  }

  function renumber() {
    let i = 1;
    document.querySelectorAll('#b2bBody tr').forEach(tr => {
      tr.children[1].textContent = i++;
    });
    rowCounter = i - 1;
  }

  function collectRows() {
    const out = [];
    document.querySelectorAll('#b2bBody tr').forEach(tr => {
      const row = {};
      tr.querySelectorAll('[data-col]').forEach(el => {
        row[el.dataset.col] = el.classList.contains('ie-money') ? el.value.replace(/,/g, '') : el.value;
      });
      row.hsn_rows = tr.hsnRows || [];
      out.push(row);
    });
    return out;
  }

  function saveAll() {
    const rows = collectRows();
    console.log("Saving rows to GSTR-1:", rows);
    if (rows.length === 0) {
      showToast('No rows to save', 'error');
      return;
    }
    fetch(BASE + '/save/b2b', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(rows)
      })
      .then(async response => {
        const text = await response.text();
        console.log(`Save response status: ${response.status} ${response.statusText}`);
        console.log("Save raw response body:", text);
        try {
          return JSON.parse(text);
        } catch (e) {
          console.error("Failed to parse save response as JSON:", e);
          throw new Error("Invalid response format from server (expected JSON, got HTML or text)");
        }
      })
      .then(d => {
        if (d.success) {
          showToast(d.message, 'success');
          // setTimeout(() => { window.location.href = '<?= site_url('tax/gst-return/' . $pid) ?>'; }, 600);
        } else {
          console.error("Save rejected by server:", d);
          showToast(d.message || 'Save failed', 'error');
        }
      })
      .catch(err => {
        console.error("Save failed with network or server error:", err);
        showToast('Save failed. Check console for logs.', 'error');
      });
  }

  function validateAll() {
    let errors = 0;
    document.querySelectorAll('#b2bBody .validation-error').forEach(el => el.classList.remove('validation-error'));
    document.querySelectorAll('#b2bBody .validation-ok').forEach(el => el.classList.remove('validation-ok'));

    const mark = (el, isValid) => {
      el.classList.remove('validation-error', 'validation-ok');
      el.classList.add(isValid ? 'validation-ok' : 'validation-error');
      if (!isValid) errors++;
    };
    const isValidDate = (value) => {
      const match = /^(\d{2})-(\d{2})-(\d{4})$/.exec((value || '').trim());
      if (!match) return false;
      const day = Number(match[1]);
      const month = Number(match[2]);
      const year = Number(match[3]);
      const dt = new Date(year, month - 1, day);
      return dt.getFullYear() === year && dt.getMonth() === month - 1 && dt.getDate() === day;
    };
    const isMoneyFormat = (value) => /^\d+(\.\d{1,2})?$/.test(String(value || '').replace(/,/g, '').trim());

    document.querySelectorAll('#b2bBody tr').forEach((tr) => {
      const gstin = tr.querySelector('[data-col="gstin"]');
      const tradeName = tr.querySelector('[data-col="trade_name"]');
      const invNo = tr.querySelector('[data-col="invoice_no"]');
      const invDate = tr.querySelector('[data-col="invoice_date"]');
      const taxable = tr.querySelector('[data-col="taxable_value"]');
      const gstPercent = tr.querySelector('[data-col="gst_percent"]');
      const igst = tr.querySelector('[data-col="igst"]');
      const cgst = tr.querySelector('[data-col="cgst"]');
      const sgst = tr.querySelector('[data-col="sgst"]');
      const cess = tr.querySelector('[data-col="cess"]');
      const invoiceValue = tr.querySelector('[data-col="invoice_value"]');
      const pos = tr.querySelector('[data-col="place_of_supply"]');
      const invoiceType = tr.querySelector('[data-col="invoice_type"]');
      const rcm = tr.querySelector('[data-col="rcm"]');

      const gstVal = (gstin.value || '').trim().toUpperCase();
      const tradeNameVal = (tradeName.value || '').trim();
      const invNoVal = (invNo.value || '').trim();
      const taxableVal = parseMoney(taxable.value);
      const cessVal = parseMoney(cess.value);
      const rateVal = parseFloat(gstPercent.value) || 0;
      const posVal = (pos.value || '').trim();
      const expectedTax = +(taxableVal * rateVal / 100).toFixed(2);
      const isInter = isInterStateSupply(tr);
      const invoiceExpected = +(taxableVal + expectedTax + cessVal).toFixed(2);

      mark(gstin, /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstVal));
      mark(tradeName, tradeNameVal !== '');
      mark(invNo, invNoVal !== '');
      mark(invDate, isValidDate(invDate.value));
      mark(taxable, isMoneyFormat(taxable.value) && taxableVal > 0);
      mark(gstPercent, parseFloat(gstPercent.value) > 0);
      mark(cess, isMoneyFormat(cess.value) && cessVal >= 0);
      mark(pos, posVal !== '');
      mark(invoiceType, invoiceType.value !== '');
      mark(rcm, rcm.value !== '');
      mark(igst, Math.abs(parseMoney(igst.value) - (isInter ? expectedTax : 0)) < 0.01);
      mark(cgst, Math.abs(parseMoney(cgst.value) - (isInter ? 0 : expectedTax / 2)) < 0.01);
      mark(sgst, Math.abs(parseMoney(sgst.value) - (isInter ? 0 : expectedTax / 2)) < 0.01);
      mark(invoiceValue, Math.abs(parseMoney(invoiceValue.value) - invoiceExpected) < 0.01);
    });

    if (errors === 0) {
      showToast('All rows validated successfully!', 'success');
    } else {
      showToast(errors + ' validation error(s) found. Check highlighted fields.', 'error');
    }
  }

  function exportCSV() {
    const rows = collectRows();
    if (rows.length === 0) {
      showToast('No data to export', 'error');
      return;
    }

    const headers = ['S.No', 'GSTIN/UIN', 'Trade Name', 'Invoice No', 'Invoice Date', 'Taxable Value', 'GST %', 'IGST', 'CGST', 'SGST', 'CESS', 'Invoice Value', 'Place of Supply', 'Invoice Type', 'RCM Applicable'];
    const csvRows = [headers.join(',')];

    rows.forEach((r, i) => {
      const pos = r.place_of_supply ? (r.place_of_supply + ' - ' + (STATES[r.place_of_supply] || '')) : '';
      csvRows.push([
        i + 1,
        '"' + (r.gstin || '') + '"',
        '"' + (r.trade_name || '').replace(/"/g, '""') + '"',
        '"' + (r.invoice_no || '') + '"',
        '"' + (r.invoice_date || '') + '"',
        r.taxable_value || 0,
        r.gst_percent || 0,
        r.igst || 0,
        r.cgst || 0,
        r.sgst || 0,
        r.cess || 0,
        r.invoice_value || 0,
        '"' + pos + '"',
        '"' + (r.invoice_type || 'R') + '"',
        '"' + (r.rcm || 'N') + '"'
      ].join(','));
    });

    const blob = new Blob([csvRows.join('\n')], {
      type: 'text/csv;charset=utf-8;'
    });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'B2B_Invoices_' + new Date().toISOString().slice(0, 10) + '.csv';
    link.click();
    URL.revokeObjectURL(link.href);
    showToast('CSV exported successfully!', 'success');
  }

  function esc(v) {
    return (v || '').toString().replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function fmtDate(v) {
    if (!v) return '';
    // yyyy-mm-dd -> dd-mm-yyyy
    if (/^\d{4}-\d{2}-\d{2}$/.test(v)) return v.split('-').reverse().join('-');
    return v;
  }

  function initDatePicker(el) {
    return flatpickr(el, {
      dateFormat: 'd-m-Y',
      allowInput: false,
      disableMobile: true,
      animate: true,
      clickOpens: true,
      defaultDate: el.value || null,
      onReady: function(selectedDates, dateStr, instance) {
        instance.input.setAttribute('readonly', 'readonly');
        if (!dateStr) instance.input.setAttribute('placeholder', 'dd-mm-yyyy');
      },
      onChange: function(selectedDates, dateStr, instance) {
        instance.input.setAttribute('readonly', 'readonly');
      }
    });
  }

  // ── Modal UI Functions ──

  function isModalInterState() {
    const gstin = document.getElementById('m_gstin').value.trim().toUpperCase();
    const pos = document.getElementById('m_place_of_supply').value.trim();
    const invoiceStateCode = gstin.length >= 2 ? gstin.substring(0, 2) : pos;
    if (PARTY_STATE_CODE && invoiceStateCode) {
      return PARTY_STATE_CODE !== invoiceStateCode;
    }
    return false;
  }

  function calcModal() {
    const tv = parseMoney(document.getElementById('m_taxable_value').value);
    const rate = parseFloat(document.getElementById('m_gst_percent').value) || 0;
    const cess = parseMoney(document.getElementById('m_cess').value);
    const isInter = isModalInterState();
    const tax = +(tv * rate / 100).toFixed(2);
    if (isInter) {
      document.getElementById('m_igst').value = fmtInd(tax);
      document.getElementById('m_cgst').value = fmtInd(0);
      document.getElementById('m_sgst').value = fmtInd(0);
    } else {
      document.getElementById('m_igst').value = fmtInd(0);
      document.getElementById('m_cgst').value = fmtInd(tax / 2);
      document.getElementById('m_sgst').value = fmtInd(tax / 2);
    }
    document.getElementById('m_invoice_value').value = fmtInd(tv + tax + cess);
  }

  function addHsnRow(data = {}) {
    const tbody = document.getElementById('hsnItemsBody');
    const tr = document.createElement('tr');
    
    const hsnCode = (data.hsn_code || '').toString();
    const description = data.description || '';
    const uqc = data.uqc || 'UNT';
    const qty = data.qty || '';
    const total = data.total || '';
    const price = (qty && total && parseFloat(qty) > 0) ? (parseFloat(total) / parseFloat(qty)).toFixed(2) : (data.price ? parseFloat(data.price).toFixed(2) : '');
    
    const hasHsn = hsnCode.trim().length >= 4 && hsnCode.trim().length <= 8;
    const disabledAttr = hasHsn ? '' : 'disabled';
    const bgClass = hasHsn ? '' : 'bg-light';
    const lockClass = hasHsn ? 'hsn-unlocked' : 'hsn-locked';
    const isValidClass = hasHsn ? 'is-valid' : '';
    
    // Generate UQC options dynamically from the UQC object
    let uqcOptionsHtml = '<option value="">Select UQC</option>';
    for (const [code, desc] of Object.entries(UQC)) {
      uqcOptionsHtml += `<option value="${code}" ${uqc === code ? 'selected' : ''}>${desc}</option>`;
    }
    
    tr.innerHTML = `
      <td>
        <input type="text" class="form-control form-control-sm hsn-code-input text-uppercase font-monospace ${isValidClass}" placeholder="HSN Code" maxlength="8" value="${hsnCode}" oninput="handleHsnCodeChange(this)" onchange="handleHsnCodeChange(this)" style="text-align: center;">
        <small class="hsn-status-message d-block mt-1" style="font-size:.7rem;"></small>
      </td>
      <td>
        <input type="text" class="form-control form-control-sm hsn-desc-input" placeholder="Description (Editable)" value="${description}" oninput="this.dataset.edited='true'">
      </td>
      <td>
        <select class="form-select form-select-sm hsn-uqc-select" onchange="this.dataset.edited='true'">
          ${uqcOptionsHtml}
        </select>
      </td>
      <td>
        <input type="number" class="form-control form-control-sm hsn-qty-input font-monospace text-end ${bgClass} ${lockClass}" placeholder="0" value="${qty}" oninput="calcHsnRowPrice(this)" min="0" step="any" ${disabledAttr}>
      </td>
      <td>
        <input type="number" class="form-control form-control-sm hsn-price-input font-monospace text-end bg-light" readonly placeholder="0.00" value="${price}" min="0" step="any">
      </td>
      <td>
        <input type="number" class="form-control form-control-sm hsn-total-input font-monospace text-end ${bgClass} ${lockClass}" placeholder="0.00" value="${total}" oninput="calcHsnRowPrice(this)" min="0" step="any" ${disabledAttr}>
      </td>
      <td class="text-center">
        <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeHsnRow(this)">
          <i class="bi bi-trash"></i>
        </button>
      </td>
    `;
    
    tbody.appendChild(tr);

    if (hsnCode.trim().length >= 4) {
      handleHsnCodeChange(tr.querySelector('.hsn-code-input'));
    }
  }



  function removeHsnRow(button) {
    const row = button.closest('tr');
    row.remove();
    calcHsnTableTotals();
  }

  function clearHsnTable() {
    document.getElementById('hsnItemsBody').innerHTML = '';
  }

  function fetchHsnDescription(input, eventType) {
    const val = input.value.trim();
    if (val.length < 2) return;
    
    if (eventType === 'input') {
      // Auto-trigger only on standard HSN lengths during typing
      if (val.length !== 4 && val.length !== 6 && val.length !== 8) {
        return;
      }
    }
    
    triggerHsnSearch(input, val);
  }

  function triggerHsnSearch(input, val) {
    fetch(BASE + '/search-hsn?q=' + encodeURIComponent(val))
      .then(res => res.json())
      .then(data => {
        if (data.ok && data.results && data.results.length > 0) {
          let match = data.results.find(r => r.code === val);
          if (!match) {
            match = data.results[0];
          }
          if (match) {
            const row = input.closest('tr');
            const descInput = row.querySelector('.hsn-desc-input');
            if (descInput) {
              descInput.value = match.description || '';
            }
          }
        }
      })
      .catch(err => console.error("Error searching HSN:", err));
  }

  function setHsnRowState(row, isEnabled) {
    const qtyInput = row.querySelector('.hsn-qty-input');
    const totalInput = row.querySelector('.hsn-total-input');
    const priceInput = row.querySelector('.hsn-price-input');
    
    if (isEnabled) {
      qtyInput.removeAttribute('disabled');
      totalInput.removeAttribute('disabled');
      qtyInput.classList.remove('bg-light', 'hsn-locked');
      totalInput.classList.remove('bg-light', 'hsn-locked');
      qtyInput.classList.add('hsn-unlocked');
      totalInput.classList.add('hsn-unlocked');
    } else {
      qtyInput.setAttribute('disabled', 'true');
      totalInput.setAttribute('disabled', 'true');
      qtyInput.classList.remove('hsn-unlocked');
      totalInput.classList.remove('hsn-unlocked');
      qtyInput.classList.add('bg-light', 'hsn-locked');
      totalInput.classList.add('bg-light', 'hsn-locked');
    }
  }

  function handleHsnCodeChange(input) {
    const val = input.value.trim().replace(/\D/g, '');
    input.value = val;
    const row = input.closest('tr');
    
    // Check if the length is valid (4 to 8 digits)
    const isValidLen = val.length >= 4 && val.length <= 8;
    if (!isValidLen) {
      setHsnRowState(row, false);
      input.classList.remove('is-valid');
      input.classList.add('is-invalid');
      const descInput = row.querySelector('.hsn-desc-input');
      if (descInput) descInput.value = '';
      calcHsnTableTotals();
      return;
    }
    
    const status = row.querySelector('.hsn-status-message');

    fetch(BASE + '/search-hsn?q=' + encodeURIComponent(val))
      .then(res => res.json())
      .then(data => {
        if (input.value !== val || !row.isConnected) return;

        const exactMatch = data.exact || null;
        if (exactMatch) {
          const descInput = row.querySelector('.hsn-desc-input');
          if (descInput && descInput.dataset.edited !== 'true') {
            descInput.value = exactMatch.description || '';
          }
          const uqcSelect = row.querySelector('.hsn-uqc-select');
          if (uqcSelect && uqcSelect.dataset.edited !== 'true' && exactMatch.uqc) {
            uqcSelect.value = exactMatch.uqc;
          }
          setHsnRowState(row, true);
          input.classList.remove('is-invalid');
          input.classList.add('is-valid');
          if (status) {
            status.textContent = 'Valid HSN code';
            status.className = 'hsn-status-message d-block mt-1 text-success';
          }
        } else {
          setHsnRowState(row, false);
          input.classList.remove('is-valid');
          input.classList.add('is-invalid');
          const descInput = row.querySelector('.hsn-desc-input');
          if (descInput && descInput.dataset.edited !== 'true') descInput.value = '';
          if (status) {
            status.textContent = data.message || 'HSN code not found';
            status.className = 'hsn-status-message d-block mt-1 text-danger';
          }
        }
        calcHsnTableTotals();
      })
      .catch(err => {
        console.error("Error searching HSN:", err);
        setHsnRowState(row, false);
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        if (status) {
          status.textContent = 'Unable to verify HSN code. Please try again.';
          status.className = 'hsn-status-message d-block mt-1 text-danger';
        }
        calcHsnTableTotals();
      });
  }


  function calcHsnRowPrice(input) {
    const row = input.closest('tr');
    const qty = parseFloat(row.querySelector('.hsn-qty-input').value) || 0;
    const total = parseFloat(row.querySelector('.hsn-total-input').value) || 0;
    let price = 0;
    if (qty > 0) {
      price = total / qty;
    }
    row.querySelector('.hsn-price-input').value = price.toFixed(2);
    calcHsnTableTotals();
  }

  function calcHsnTableTotals() {
    let sum = 0;
    document.querySelectorAll('#hsnItemsBody tr').forEach(row => {
      const totalInput = row.querySelector('.hsn-total-input');
      if (totalInput) {
        sum += parseFloat(totalInput.value) || 0;
      }
    });
    const tvInput = document.getElementById('m_taxable_value');
    if (tvInput) {
      tvInput.value = fmtInd(sum);
      calcModal();
    }
  }


  function openAddModal() {
    activeEditRow = null;
    document.getElementById('modalActionTitle').textContent = 'Add Invoice';

    // Clear validation styles and hide validation messages
    const modalForm = document.getElementById('modalForm');
    modalForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    modalForm.querySelectorAll('.is-valid').forEach(el => el.classList.remove('is-valid'));
    modalForm.querySelectorAll('.invalid-feedback').forEach(el => {
      el.style.setProperty('display', 'none', 'important');
    });

    // Reset values
    document.getElementById('m_gstin').value = '';
    document.getElementById('m_trade_name').value = '';
    document.getElementById('m_invoice_no').value = '';
    document.getElementById('m_invoice_date').value = '';
    document.getElementById('m_taxable_value').value = '';
    document.getElementById('m_gst_percent').value = '0';
    document.getElementById('m_igst').value = '0.00';
    document.getElementById('m_cgst').value = '0.00';
    document.getElementById('m_sgst').value = '0.00';
    document.getElementById('m_cess').value = '0.00';
    document.getElementById('m_invoice_value').value = '0.00';
    document.getElementById('m_place_of_supply').value = '';
    document.getElementById('m_invoice_type').value = 'R';
    document.getElementById('m_rcm').value = 'N';

    const dateInput = document.getElementById('m_invoice_date');
    if (dateInput._flatpickr) {
      dateInput._flatpickr.clear();
    }

    document.getElementById('m_gstin_success').classList.add('d-none');
    document.getElementById('m_gstin_loading').classList.add('d-none');

    clearHsnTable();
    addHsnRow();

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('invoiceModal'));
    modal.show();
  }

  function openEditModal(btn) {
    activeEditRow = btn.closest('tr');
    document.getElementById('modalActionTitle').textContent = 'Edit Invoice';

    // Clear validation styles and hide validation messages
    const modalForm = document.getElementById('modalForm');
    modalForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    modalForm.querySelectorAll('.is-valid').forEach(el => el.classList.remove('is-valid'));
    modalForm.querySelectorAll('.invalid-feedback').forEach(el => {
      el.style.setProperty('display', 'none', 'important');
    });

    // Get fields
    const cols = ['gstin', 'trade_name', 'invoice_no', 'invoice_date', 'taxable_value', 'gst_percent', 'igst', 'cgst', 'sgst', 'cess', 'invoice_value', 'place_of_supply', 'invoice_type', 'rcm'];
    cols.forEach(col => {
      const rowEl = activeEditRow.querySelector(`[data-col="${col}"]`);
      let val = rowEl ? rowEl.value : '';
      const modalEl = document.getElementById(`m_${col}`);
      if (modalEl) {
        modalEl.value = val;
      }
    });

    // Set datepicker
    const dateInput = document.getElementById('m_invoice_date');
    if (dateInput._flatpickr) {
      dateInput._flatpickr.setDate(dateInput.value);
    }

    // Verify GSTIN status badge
    const gstinVal = document.getElementById('m_gstin').value.trim().toUpperCase();
    const successIcon = document.getElementById('m_gstin_success');
    if (isValidGstinFormat(gstinVal)) {
      successIcon.classList.remove('d-none');
    } else {
      successIcon.classList.add('d-none');
    }

    // Formats
    calcModal();

    clearHsnTable();
    const hsnRows = activeEditRow.hsnRows || [];
    if (hsnRows.length > 0) {
      hsnRows.forEach(hsnData => addHsnRow(hsnData));
    } else {
      addHsnRow();
    }

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('invoiceModal'));
    modal.show();
  }

  function validateModalFields(showSuccessToast) {
    let errors = 0;

    const modalForm = document.getElementById('modalForm');
    modalForm.querySelectorAll('.is-invalid:not(.hsn-code-input)').forEach(el => el.classList.remove('is-invalid'));
    modalForm.querySelectorAll('.is-valid:not(.hsn-code-input)').forEach(el => el.classList.remove('is-valid'));
    modalForm.querySelectorAll('.invalid-feedback').forEach(el => {
      el.style.setProperty('display', 'none', 'important');
    });

    const markField = (el, isValid) => {
      const col = el.closest('div[class*="col-"]');
      const feedback = col ? col.querySelector('.invalid-feedback') : null;
      if (isValid) {
        el.classList.add('is-valid');
        el.classList.remove('is-invalid');
        if (feedback) feedback.style.setProperty('display', 'none', 'important');
      } else {
        el.classList.add('is-invalid');
        el.classList.remove('is-valid');
        if (feedback) feedback.style.setProperty('display', 'block', 'important');
        errors++;
      }
    };

    const isValidDate = (value) => {
      const match = /^(\d{2})-(\d{2})-(\d{4})$/.exec((value || '').trim());
      if (!match) return false;
      const day = Number(match[1]);
      const month = Number(match[2]);
      const year = Number(match[3]);
      const dt = new Date(year, month - 1, day);
      return dt.getFullYear() === year && dt.getMonth() === month - 1 && dt.getDate() === day;
    };

    const isMoneyFormat = (value) => /^\d+(\.\d{1,2})?$/.test(String(value || '').replace(/,/g, '').trim());

    const gstin = document.getElementById('m_gstin');
    const tradeName = document.getElementById('m_trade_name');
    const invNo = document.getElementById('m_invoice_no');
    const invDate = document.getElementById('m_invoice_date');
    const taxable = document.getElementById('m_taxable_value');
    const gstPercent = document.getElementById('m_gst_percent');
    const cess = document.getElementById('m_cess');
    const pos = document.getElementById('m_place_of_supply');
    const invoiceType = document.getElementById('m_invoice_type');
    const rcm = document.getElementById('m_rcm');

    const gstVal = gstin.value.trim().toUpperCase();
    const tradeNameVal = tradeName.value.trim();
    const invNoVal = invNo.value.trim();
    const taxableVal = parseMoney(taxable.value);
    const cessVal = parseMoney(cess.value);

    markField(gstin, /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstVal));
    markField(tradeName, tradeNameVal !== '');
    markField(invNo, invNoVal !== '');
    markField(invDate, isValidDate(invDate.value));
    markField(taxable, isMoneyFormat(taxable.value) && taxableVal > 0);
    markField(gstPercent, parseFloat(gstPercent.value) > 0);
    markField(cess, isMoneyFormat(cess.value) && cessVal >= 0);
    markField(pos, pos.value.trim() !== '');
    markField(invoiceType, invoiceType.value.trim() !== '');
    markField(rcm, rcm.value.trim() !== '');
    // HSN row validation
    document.querySelectorAll('#hsnItemsBody tr').forEach(row => {
      const hsnInput = row.querySelector('.hsn-code-input');
      const qtyInput = row.querySelector('.hsn-qty-input');
      const totalInput = row.querySelector('.hsn-total-input');
      
      const hsnVal = hsnInput ? hsnInput.value.trim() : '';
      const qtyVal = qtyInput ? parseFloat(qtyInput.value) || 0 : 0;
      const totalVal = totalInput ? parseFloat(totalInput.value) || 0 : 0;
      
      if (qtyInput) qtyInput.classList.remove('is-invalid', 'is-valid');
      if (totalInput) totalInput.classList.remove('is-invalid', 'is-valid');
      
      // If the row has any entered value, all mandatory HSN row fields must be valid
      if (hsnVal || qtyVal > 0 || totalVal > 0) {
        if (!hsnInput) {
          errors++;
        } else {
          const hasIsValid = hsnInput.classList.contains('is-valid');
          const hasIsInvalid = hsnInput.classList.contains('is-invalid');
          
          if (hasIsInvalid || !hasIsValid) {
            hsnInput.classList.add('is-invalid');
            hsnInput.classList.remove('is-valid');
            errors++;
          }
        }
        
        if (qtyVal <= 0) {
          if (qtyInput) qtyInput.classList.add('is-invalid');
          errors++;
        } else {
          if (qtyInput) qtyInput.classList.add('is-valid');
        }
        
        if (totalVal <= 0) {
          if (totalInput) totalInput.classList.add('is-invalid');
          errors++;
        } else {
          if (totalInput) totalInput.classList.add('is-valid');
        }
      } else {
        // If completely empty, clean up any validation classes
        if (hsnInput) hsnInput.classList.remove('is-invalid', 'is-valid');
      }
    });

    if (errors === 0) {
      if (showSuccessToast) {
        showToast('All fields validated successfully!', 'success');
      }
      return true;
    } else {
      showToast('Validation error(s) found. Check highlighted fields.', 'error');
      return false;
    }
  }

  function saveModal() {
    if (!validateModalFields(false)) {
      return;
    }

    const hsnRows = [];
    document.querySelectorAll('#hsnItemsBody tr').forEach(row => {
      const hsnInput = row.querySelector('.hsn-code-input');
      const qtyInput = row.querySelector('.hsn-qty-input');
      const totalInput = row.querySelector('.hsn-total-input');
      const priceInput = row.querySelector('.hsn-price-input');
      const descInput = row.querySelector('.hsn-desc-input');
      const uqcSelect = row.querySelector('.hsn-uqc-select');

      const hsn_code = hsnInput ? hsnInput.value.trim() : '';
      const qty = qtyInput ? parseFloat(qtyInput.value) || 0 : 0;
      const total = totalInput ? parseFloat(totalInput.value) || 0 : 0;
      const price = priceInput ? parseFloat(priceInput.value) || 0 : 0;
      const description = descInput ? descInput.value.trim() : '';
      const uqc = uqcSelect ? uqcSelect.value : 'UNT';

      if (hsn_code || qty || total) {
        hsnRows.push({ hsn_code, qty, total, price, description, uqc });
      }
    });

    const gstin = document.getElementById('m_gstin').value.trim().toUpperCase();
    const trade_name = document.getElementById('m_trade_name').value.trim();
    const invoice_no = document.getElementById('m_invoice_no').value.trim().toUpperCase();
    const invoice_date = document.getElementById('m_invoice_date').value.trim();
    const taxable_value = parseMoney(document.getElementById('m_taxable_value').value);
    const gst_percent = parseFloat(document.getElementById('m_gst_percent').value) || 0;
    const igst = parseMoney(document.getElementById('m_igst').value);
    const cgst = parseMoney(document.getElementById('m_cgst').value);
    const sgst = parseMoney(document.getElementById('m_sgst').value);
    const cess = parseMoney(document.getElementById('m_cess').value);
    const invoice_value = parseMoney(document.getElementById('m_invoice_value').value);
    const place_of_supply = document.getElementById('m_place_of_supply').value.trim();
    const invoice_type = document.getElementById('m_invoice_type').value.trim();
    const rcm = document.getElementById('m_rcm').value.trim();

    const d = {
      gstin,
      trade_name,
      invoice_no,
      invoice_date,
      taxable_value,
      gst_percent,
      igst,
      cgst,
      sgst,
      cess,
      invoice_value,
      place_of_supply,
      invoice_type,
      rcm,
      hsn_rows: hsnRows
    };

    if (activeEditRow) {
      activeEditRow.querySelector('[data-col="gstin"]').value = d.gstin;
      activeEditRow.querySelector('[data-col="trade_name"]').value = d.trade_name;
      activeEditRow.querySelector('[data-col="invoice_no"]').value = d.invoice_no;
      activeEditRow.querySelector('[data-col="invoice_date"]').value = d.invoice_date;
      activeEditRow.querySelector('[data-col="taxable_value"]').value = fmtInd(d.taxable_value);
      activeEditRow.querySelector('[data-col="gst_percent"]').value = d.gst_percent;
      activeEditRow.querySelector('[data-col="igst"]').value = fmtInd(d.igst);
      activeEditRow.querySelector('[data-col="cgst"]').value = fmtInd(d.cgst);
      activeEditRow.querySelector('[data-col="sgst"]').value = fmtInd(d.sgst);
      activeEditRow.querySelector('[data-col="cess"]').value = fmtInd(d.cess);
      activeEditRow.querySelector('[data-col="invoice_value"]').value = fmtInd(d.invoice_value);
      activeEditRow.querySelector('[data-col="place_of_supply"]').value = d.place_of_supply;
      activeEditRow.querySelector('[data-col="invoice_type"]').value = d.invoice_type;
      activeEditRow.querySelector('[data-col="rcm"]').value = d.rcm;
      activeEditRow.hsnRows = d.hsn_rows;

      showToast('Invoice updated successfully', 'success');
    } else {
      createRow(d);
      showToast('Invoice added successfully', 'success');
    }

    updateTotals();

    const modal = bootstrap.Modal.getInstance(document.getElementById('invoiceModal'));
    if (modal) {
      modal.hide();
    }
  }

  // Setup options and events on script load
  document.getElementById('m_place_of_supply').innerHTML = posOptions('');
  document.getElementById('m_gst_percent').innerHTML = gstOptions(0);
  document.getElementById('m_invoice_type').innerHTML = invoiceTypeOptions('R');
  document.getElementById('m_rcm').innerHTML = rcmOptions('N');
  initDatePicker(document.getElementById('m_invoice_date'));

  // Events
  document.getElementById('m_taxable_value').addEventListener('focus', function() {
    this.value = this.value.replace(/,/g, '');
  });
  document.getElementById('m_taxable_value').addEventListener('blur', function() {
    const r = this.value.replace(/,/g, '').trim();
    if (r !== '') this.value = fmtInd(parseFloat(r) || 0);
  });
  document.getElementById('m_taxable_value').addEventListener('input', calcModal);

  document.getElementById('m_gst_percent').addEventListener('change', calcModal);

  document.getElementById('m_cess').addEventListener('focus', function() {
    this.value = this.value.replace(/,/g, '');
  });
  document.getElementById('m_cess').addEventListener('blur', function() {
    const r = this.value.replace(/,/g, '').trim();
    if (r !== '') this.value = fmtInd(parseFloat(r) || 0);
  });
  document.getElementById('m_cess').addEventListener('input', calcModal);

  document.getElementById('m_place_of_supply').addEventListener('change', calcModal);

  document.getElementById('m_gstin').addEventListener('input', function() {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 15);
    const v = this.value.trim().toUpperCase();
    if (v.length >= 2) {
      const code = v.substring(0, 2);
      const pos = document.getElementById('m_place_of_supply');
      if (STATES[code]) {
        pos.value = code;
      }
      calcModal();
    }

    const successIcon = document.getElementById('m_gstin_success');
    const loadingSpinner = document.getElementById('m_gstin_loading');

    if (isValidGstinFormat(v)) {
      successIcon.classList.add('d-none');
      loadingSpinner.classList.remove('d-none');

      fetchTradeNameByGstin(v)
        .then(data => {
          loadingSpinner.classList.add('d-none');
          if (data.ok) {
            successIcon.classList.remove('d-none');
            const resolvedTradeName = (data.trade_name || data.legal_name || '').trim();
            document.getElementById('m_trade_name').value = resolvedTradeName;
          }
        })
        .catch(() => {
          loadingSpinner.classList.add('d-none');
        });
    } else {
      successIcon.classList.add('d-none');
      loadingSpinner.classList.add('d-none');
    }
  });

  document.getElementById('m_gstin').addEventListener('blur', function() {
    const v = this.value.trim().toUpperCase();
    if (isValidGstinFormat(v)) {
      fetchTradeNameByGstin(v)
        .then(data => {
          if (!data.ok) {
            showToast(data.message || 'Unable to fetch trade name for this GSTIN.', 'error');
          }
        })
        .catch(() => {
          showToast('Unable to fetch trade name for this GSTIN.', 'error');
        });
    }
  });

  // ── Excel Template Download & Import Functions ──

  function triggerExcelUpload() {
    document.getElementById('excelFileInput').click();
  }

  function getStateCode(val) {
    val = String(val).trim().toUpperCase();
    if (/^\d{2}$/.test(val)) return val;
    if (/^\d{2}-/.test(val)) return val.substring(0, 2);
    for (const [code, name] of Object.entries(STATES)) {
      if (name.toUpperCase() === val || name.toUpperCase().includes(val) || val.includes(name.toUpperCase())) {
        return code;
      }
    }
    return '';
  }

  function parseExcelDate(val) {
    if (!val) return '';
    if (val instanceof Date) return formatDateToDMY(val);
    if (typeof val === 'number') {
      const date = new Date((val - 25569) * 86400 * 1000);
      return formatDateToDMY(date);
    }
    const str = String(val).trim();
    if (/^\d{4}-\d{2}-\d{2}$/.test(str)) return str.split('-').reverse().join('-');
    if (/^\d{2}-\d{2}-\d{4}$/.test(str)) return str;
    const parts = str.split(/[-/ ]+/);
    if (parts.length === 3) {
      let day = parseInt(parts[0]);
      let monthStr = parts[1].toLowerCase();
      let year = parseInt(parts[2]);
      const months = {
        jan: 1,
        feb: 2,
        mar: 3,
        apr: 4,
        may: 5,
        jun: 6,
        jul: 7,
        aug: 8,
        sep: 9,
        oct: 10,
        nov: 11,
        dec: 12,
        january: 1,
        february: 2,
        march: 3,
        april: 4,
        june: 6,
        july: 7,
        august: 8,
        september: 9,
        october: 10,
        november: 11,
        december: 12
      };
      let month = months[monthStr] || parseInt(monthStr);
      if (month >= 1 && month <= 12) {
        if (year < 100) year += (year < 50 ? 2000 : 1900);
        return `${String(day).padStart(2, '0')}-${String(month).padStart(2, '0')}-${year}`;
      }
    }
    const parsed = Date.parse(str);
    if (!isNaN(parsed)) return formatDateToDMY(new Date(parsed));
    return '';
  }

  function formatDateToDMY(date) {
    const d = String(date.getUTCDate()).padStart(2, '0');
    const m = String(date.getUTCMonth() + 1).padStart(2, '0');
    const y = date.getUTCFullYear();
    return `${d}-${m}-${y}`;
  }

  let excelParsedRows = [];

  function togglePreviewAll(masterCb) {
    const checkboxes = document.querySelectorAll('#excelPreviewTableBody .preview-row-chk:not([disabled])');
    checkboxes.forEach(cb => cb.checked = masterCb.checked);
    updateExcelImportSummary();
  }

  function updateExcelImportSummary() {
    const totalCheckboxes = document.querySelectorAll('#excelPreviewTableBody .preview-row-chk');
    const checkedCheckboxes = document.querySelectorAll('#excelPreviewTableBody .preview-row-chk:checked');
    document.getElementById('excelImportSummaryText').textContent = `${checkedCheckboxes.length} of ${totalCheckboxes.length} Invoices selected for import`;
    document.getElementById('btnExcelImportApply').disabled = checkedCheckboxes.length === 0;
  }

  function applyExcelImport() {
    const loader = document.getElementById('excelImportLoader');
    const loaderText = document.getElementById('excelLoaderText');
    loader.classList.remove('d-none');
    loaderText.textContent = "Importing selected rows...";

    const checkedBoxes = document.querySelectorAll('#excelPreviewTableBody .preview-row-chk:checked');
    let importedCount = 0;

    checkedBoxes.forEach(cb => {
      const idx = parseInt(cb.dataset.rowIndex);
      const pr = excelParsedRows[idx];
      if (pr) {
        const isInter = pr.place_of_supply !== PARTY_STATE_CODE;
        const tax = +(pr.taxable_value * pr.gst_percent / 100).toFixed(2);
        
        const d = {
          gstin: pr.gstin,
          trade_name: pr.trade_name,
          invoice_no: pr.invoice_no,
          invoice_date: pr.invoice_date,
          taxable_value: pr.taxable_value,
          gst_percent: pr.gst_percent,
          igst: isInter ? tax : 0,
          cgst: isInter ? 0 : tax / 2,
          sgst: isInter ? 0 : tax / 2,
          cess: pr.cess,
          invoice_value: pr.taxable_value + tax + pr.cess,
          place_of_supply: pr.place_of_supply,
          invoice_type: pr.invoice_type,
          rcm: pr.rcm
        };
        
        createRow(d);
        importedCount++;
      }
    });

    updateTotals();
    loader.classList.add('d-none');
    
    const modal = bootstrap.Modal.getInstance(document.getElementById('excelPreviewModal'));
    if (modal) modal.hide();
    
    showToast(`Successfully imported ${importedCount} invoices!`, 'success');
  }

  async function handleExcelUpload(e) {
    const file = e.target.files[0];
    if (!file) return;
    e.target.value = '';
    
    const loader = document.getElementById('excelImportLoader');
    const loaderText = document.getElementById('excelLoaderText');
    loader.classList.remove('d-none');
    loaderText.textContent = "Reading Excel file...";
    
    const reader = new FileReader();
    reader.onload = async function(evt) {
      try {
        const data = new Uint8Array(evt.target.result);
        const workbook = XLSX.read(data, { type: 'array', cellDates: true });
        
        loaderText.textContent = "Parsing worksheets...";
        const sheetName = workbook.SheetNames[0];
        const sheet = workbook.Sheets[sheetName];
        const rows = XLSX.utils.sheet_to_json(sheet, { header: 1 });
        
        if (rows.length <= 1) {
          throw new Error("The Excel sheet is empty or contains no data rows.");
        }
        
        loaderText.textContent = "Validating data fields...";
        
        let headerRow = [];
        let headerRowIdx = -1;
        for (let idx = 0; idx < rows.length; idx++) {
          const r = rows[idx] || [];
          const hasGstin = r.some(h => String(h || '').toLowerCase().includes('gstin'));
          const hasInvoice = r.some(h => String(h || '').toLowerCase().includes('invoice'));
          if (hasGstin && hasInvoice) {
            headerRow = r;
            headerRowIdx = idx;
            break;
          }
        }
        
        if (headerRowIdx === -1) {
          headerRow = rows[0] || [];
          headerRowIdx = 0;
        }
        
        let gstinIdx = -1, nameIdx = -1, invNoIdx = -1, dateIdx = -1, valIdx = -1;
        let posIdx = -1, rcmIdx = -1, typeIdx = -1, rateIdx = -1, taxValIdx = -1, cessIdx = -1;
        
        headerRow.forEach((h, idx) => {
          const txt = String(h || '').trim().toLowerCase();
          if ((txt.includes('gstin/uin') || txt.includes('recipient') || txt.includes('gstin')) && !txt.includes('e-commerce') && !txt.includes('ecommerce')) gstinIdx = idx;
          else if (txt.includes('receiver') || txt.includes('name')) nameIdx = idx;
          else if (txt.includes('invoice number') || txt.includes('invoice no') || txt.includes('invoice_no')) invNoIdx = idx;
          else if (txt.includes('date')) dateIdx = idx;
          else if (txt.includes('invoice value') || txt.includes('invoice_value')) valIdx = idx;
          else if (txt.includes('place of supply') || txt.includes('pos')) posIdx = idx;
          else if (txt.includes('reverse charge') || txt.includes('rcm')) rcmIdx = idx;
          else if (txt.includes('invoice type') || txt.includes('type')) typeIdx = idx;
          else if ((txt.includes('rate') || txt.includes('percent')) && !txt.includes('applicable')) rateIdx = idx;
          else if (txt.includes('taxable value') || txt.includes('taxable')) taxValIdx = idx;
          else if (txt.includes('cess')) cessIdx = idx;
        });
        
        if (gstinIdx === -1 || invNoIdx === -1 || dateIdx === -1 || taxValIdx === -1 || rateIdx === -1) {
          throw new Error("Missing required columns. Please check the template format.");
        }
        
        excelParsedRows = [];
        const uniqueGstins = new Set();
        
        for (let i = headerRowIdx + 1; i < rows.length; i++) {
          const row = rows[i];
          if (!row || row.length === 0 || row.every(val => val === null || val === undefined || String(val).trim() === '')) {
            continue;
          }
          
          const excelRowNumber = i + 1;
          const gstin = String(row[gstinIdx] || '').trim().toUpperCase();
          const trade_name = String(row[nameIdx] || '').trim();
          const invoice_no = String(row[invNoIdx] || '').trim().toUpperCase();
          const rawDate = row[dateIdx];
          const invoice_date = parseExcelDate(rawDate);
          const taxable_value = parseMoney(row[taxValIdx]);
          
          let gst_percent = parseFloat(row[rateIdx]);
          if (isNaN(gst_percent)) gst_percent = 0;
          if (gst_percent > 0 && gst_percent < 1) {
            const potentialRate = +(gst_percent * 100).toFixed(4);
            const validRates = [0.25, 1.5, 3, 5, 12, 18, 28];
            if (validRates.includes(potentialRate)) {
              gst_percent = potentialRate;
            }
          }
          
          const cess = cessIdx !== -1 ? parseMoney(row[cessIdx]) : 0;
          
          let rawPos = posIdx !== -1 ? String(row[posIdx] || '').trim() : '';
          if (!rawPos && gstin.length >= 2) {
            rawPos = gstin.substring(0, 2);
          }
          const place_of_supply = getStateCode(rawPos);
          
          const rawRcm = rcmIdx !== -1 ? String(row[rcmIdx] || '').trim().toUpperCase() : 'N';
          const rcm = (rawRcm === 'Y' || rawRcm === 'YES') ? 'Y' : 'N';
          
          const rawType = typeIdx !== -1 ? String(row[typeIdx] || '').trim().toUpperCase() : 'R';
          let invoice_type = 'R';
          if (rawType === 'REGULAR' || rawType === 'R') invoice_type = 'R';
          else if (rawType.includes('SEZ WP') || rawType.includes('SEWP')) invoice_type = 'SEWP';
          else if (rawType.includes('SEZ WOP') || rawType.includes('SEWOP')) invoice_type = 'SEWOP';
          else if (rawType.includes('DEEMED') || rawType.includes('DE')) invoice_type = 'DE';
          else if (rawType === 'CBW') invoice_type = 'CBW';
          
          const errors = [];
          
          if (!isValidGstinFormat(gstin)) {
            errors.push(`Invalid GSTIN format: "${gstin}"`);
          } else {
            uniqueGstins.add(gstin);
          }
          
          if (!invoice_no) {
            errors.push("Invoice Number is required.");
          }
          
          if (!invoice_date) {
            errors.push(`Invalid Date: "${rawDate || ''}"`);
          }
          
          if (isNaN(taxable_value) || taxable_value <= 0) {
            errors.push(`Taxable Value must be > 0. Found: "${row[taxValIdx] || ''}"`);
          }
          
          const validRates = [0, 0.25, 1.5, 3, 5, 12, 18, 28];
          if (!validRates.includes(gst_percent)) {
            errors.push(`GST Rate must be one of [0%, 0.25%, 1.5%, 3%, 5%, 12%, 18%, 28%]. Found: "${row[rateIdx] || ''}"`);
          }
          
          if (!place_of_supply) {
            errors.push(`Invalid Place of Supply: "${rawPos || ''}"`);
          }
          
          if (isNaN(cess) || cess < 0) {
            errors.push(`Cess must be >= 0.`);
          }
          
          excelParsedRows.push({
            rowNum: excelRowNumber,
            gstin,
            trade_name,
            invoice_no,
            invoice_date,
            taxable_value,
            gst_percent,
            cess,
            place_of_supply,
            invoice_type,
            rcm,
            isValid: errors.length === 0,
            errors: errors
          });
        }
        
        if (uniqueGstins.size > 0) {
          loaderText.textContent = `Verifying ${uniqueGstins.size} unique GSTINs via GST API...`;
          
          const gstinList = Array.from(uniqueGstins);
          const lookupResults = new Map();
          const lookupErrors = new Map();
          
          for (let k = 0; k < gstinList.length; k++) {
            const gstin = gstinList[k];
            loaderText.textContent = `Verifying GSTIN ${k + 1} of ${gstinList.length} (${gstin})...`;
            
            try {
              const res = await fetchTradeNameByGstin(gstin);
              if (res.ok) {
                lookupResults.set(gstin, res.trade_name || res.legal_name || '');
              } else {
                lookupErrors.set(gstin, res.message || `GSTIN "${gstin}" is invalid or not registered on GST portal.`);
              }
            } catch (err) {
              lookupErrors.set(gstin, `Failed to verify GSTIN "${gstin}" (API connection error).`);
            }
          }
          
          excelParsedRows.forEach(pr => {
            if (pr.isValid) {
              if (lookupErrors.has(pr.gstin)) {
                pr.isValid = false;
                pr.errors.push(lookupErrors.get(pr.gstin));
              } else if (lookupResults.has(pr.gstin)) {
                pr.trade_name = lookupResults.get(pr.gstin);
              }
            }
          });
        }
        
        loaderText.textContent = "Preparing preview data...";
        const tbody = document.getElementById('excelPreviewTableBody');
        tbody.innerHTML = '';
        
        excelParsedRows.forEach((r, idx) => {
          const tr = document.createElement('tr');
          
          let checkboxHtml = '';
          let statusHtml = '';
          
          if (r.isValid) {
            checkboxHtml = `<input type="checkbox" class="preview-row-chk form-check-input" checked onchange="updateExcelImportSummary()" data-row-index="${idx}">`;
            statusHtml = `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill"></i> Valid</span>`;
          } else {
            checkboxHtml = `<input type="checkbox" class="preview-row-chk form-check-input" disabled>`;
            statusHtml = `
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-exclamation-triangle-fill"></i> Invalid</span>
              <div class="text-danger small mt-1 font-weight-bold" style="line-height:1.2;">${r.errors.join('<br>')}</div>
            `;
          }
          
          const posVal = r.place_of_supply ? `${r.place_of_supply} - ${(STATES[r.place_of_supply] || '')}` : 'N/A';
          
          tr.innerHTML = `
            <td style="text-align: center;">${checkboxHtml}</td>
            <td style="text-align: center; font-weight: 700;">${r.rowNum}</td>
            <td class="font-monospace">${esc(r.gstin || 'N/A')}</td>
            <td>${esc(r.invoice_no || 'N/A')}</td>
            <td style="text-align: center;">${esc(r.invoice_date || 'N/A')}</td>
            <td style="text-align: right; font-family: 'Courier New', monospace; font-weight: 700;">${r.taxable_value ? fmtInd(r.taxable_value) : '0.00'}</td>
            <td style="text-align: center;">${r.gst_percent}%</td>
            <td style="text-align: center; font-size: 0.75rem;">${esc(posVal)}</td>
            <td>${statusHtml}</td>
          `;
          
          tbody.appendChild(tr);
        });
        
        const validRows = excelParsedRows.filter(r => r.isValid);
        document.getElementById('previewSelectAll').checked = validRows.length > 0;
        document.getElementById('previewSelectAll').disabled = validRows.length === 0;
        
        updateExcelImportSummary();
        
        loader.classList.add('d-none');
        
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('excelPreviewModal'));
        modal.show();
        
      } catch (err) {
        loader.classList.add('d-none');
        showToast(err.message || "Failed to parse Excel sheet.", "error");
      }
    };
    
    reader.onerror = function() {
      loader.classList.add('d-none');
      showToast("Error reading file.", "error");
    };
    
    reader.readAsArrayBuffer(file);
  }

  // Select all toggle
  document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('#b2bBody .row-chk').forEach(cb => cb.checked = this.checked);
  });

  function hasMeaningfulRowData(row) {
    return !!(
      (row.gstin || '').toString().trim() ||
      (row.trade_name || '').toString().trim() ||
      (row.invoice_no || '').toString().trim() ||
      (row.invoice_date || '').toString().trim() ||
      (row.invoice_type || '').toString().trim() ||
      (row.rcm || '').toString().trim() ||
      parseFloat(row.taxable_value) ||
      parseFloat(row.igst) ||
      parseFloat(row.cgst) ||
      parseFloat(row.sgst) ||
      parseFloat(row.cess) ||
      parseFloat(row.invoice_value) ||
      (row.place_of_supply || '').toString().trim()
    );
  }

  // Init rows
  const initialRows = INIT_ROWS.filter(hasMeaningfulRowData);
  if (initialRows.length) {
    initialRows.forEach(r => createRow(r));
  }
  updateTotals();
</script>
