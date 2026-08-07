<style>
    @page { margin: 12mm 10mm 14mm; }
    body {
        color: #111;
        font-family: 'Times New Roman', Georgia, serif;
        font-size: 11.25px;
        line-height: 1.34;
        margin: 0;
    }
    .page-break {
        page-break-before: always;
    }
    .avoid-break {
        page-break-inside: avoid;
    }
    .document-header {
        border-bottom: 1.5px solid #000;
        margin-bottom: 10px;
        padding-bottom: 5px;
    }
    .document-header__line {
        font-size: 10px;
        text-align: right;
    }
    .document-title {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.03em;
        margin: 8px 0 2px;
        text-align: center;
        text-transform: uppercase;
    }
    .document-subtitle {
        color: #333;
        font-size: 11px;
        font-style: italic;
        margin-bottom: 10px;
        text-align: center;
    }
    .document-banner {
        border: 1px solid #000;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
        padding: 5px 8px;
        text-align: center;
    }
    .page-header {
        border-bottom: 1px solid #8f8f8f;
        color: #444;
        font-size: 10px;
        margin-bottom: 8px;
        padding-bottom: 3px;
    }
    .profile-table,
    .statement-table,
    .data-table,
    .balance-table,
    .balance-wrap {
        border-collapse: collapse;
        table-layout: fixed;
        width: 100%;
    }
    .profile-table {
        margin-bottom: 10px;
    }
    .profile-table td {
        border: 1px solid #525252;
        padding: 5px 6px;
        vertical-align: top;
    }
    .profile-label {
        background: #f2f2f2;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        width: 18%;
    }
    .profile-value {
        width: 32%;
    }
    .section-heading {
        background: #ececec;
        border: 1px solid #525252;
        border-bottom: 0;
        font-size: 12px;
        font-weight: 700;
        margin-top: 10px;
        padding: 6px 8px;
        text-transform: uppercase;
    }
    .section-reference {
        border-left: 1px solid #525252;
        border-right: 1px solid #525252;
        color: #444;
        font-size: 9.75px;
        padding: 3px 8px 0;
    }
    .section-note {
        border-left: 1px solid #525252;
        border-right: 1px solid #525252;
        color: #444;
        font-size: 9.75px;
        padding: 2px 8px 0;
    }
    .statement-table {
        margin-bottom: 10px;
    }
    .statement-table th,
    .statement-table td,
    .data-table th,
    .data-table td,
    .balance-table th,
    .balance-table td {
        border: 1px solid #525252;
        padding: 4px 6px;
        vertical-align: top;
    }
    .statement-table th,
    .data-table th,
    .balance-table th {
        background: #f5f5f5;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
    }
    .statement-table td.reference,
    .statement-table th.reference {
        color: #555;
        font-size: 9.75px;
        width: 20%;
    }
    .statement-table td.amount,
    .statement-table th.amount,
    .data-table td.amount,
    .data-table th.amount,
    .balance-table td.amount,
    .balance-table th.amount {
        text-align: right;
        white-space: nowrap;
        width: 22%;
    }
    .statement-table td.indent {
        padding-left: 20px;
    }
    .statement-table tr.is-total td {
        background: #fafafa;
        font-weight: 700;
    }
    .statement-table tr.is-highlight td {
        background: #f0f0f0;
        font-size: 11.75px;
        font-weight: 700;
    }
    .annexure-heading {
        border-bottom: 1.5px solid #000;
        font-size: 14px;
        font-weight: 700;
        margin: 0 0 10px;
        padding-bottom: 4px;
        text-transform: uppercase;
    }
    .annexure-block {
        margin-bottom: 12px;
        page-break-inside: avoid;
    }
    .inline-note {
        color: #444;
        font-size: 9.75px;
        margin: 4px 0 8px;
    }
    .balance-wrap td {
        padding: 0 6px 0 0;
        vertical-align: top;
        width: 50%;
    }
    .balance-wrap td:last-child {
        padding: 0 0 0 6px;
    }
    .signature-block {
        margin-top: 18px;
        text-align: right;
    }
    .signature-line {
        border-top: 1px solid #000;
        display: inline-block;
        margin-bottom: 4px;
        padding-top: 2px;
        width: 180px;
    }
    .footer-note {
        border-top: 1px solid #8f8f8f;
        color: #444;
        font-size: 9.75px;
        margin-top: 14px;
        padding-top: 5px;
    }
</style>