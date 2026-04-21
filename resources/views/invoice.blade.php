@php
use App\Models\Setting;

$settings = cache()->remember('settings', 3600, function () {
return Setting::first();
});
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .invoice-box {
            padding: 30px;
            border: 1px solid #ddd;
        }

        .header-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .logo {
            height: 75px;
        }

        .company-details {
            text-align: right;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
        }

        .invoice-title {
            font-size: 18px;
            color: #666;
            margin-top: 5px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        table th {
            background: #f5f5f5;
        }

        .total-row td {
            font-weight: bold;
            background: #f9f9f9;
            font-size: 14px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="invoice-box">

        <!-- HEADER -->
        <table class="header-table">
            <tr>
                <td>
                    @if($settings && $settings->company_logo)
                    <img src="{{ public_path('storage/'.$settings->company_logo) }}" class="logo">
                    @endif
                </td>

                <td class="company-details">
                    <div class="company-name">{{ config('app.name') }}</div>
                    <div class="invoice-title">Official Payment Invoice</div>
                    <div><strong>Invoice #:</strong> {{ $order->invoice_number }}</div>
                    <div><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</div>
                </td>
            </tr>
        </table>

        <!-- COMPANY CONTACT -->
        <div class="section">
            <div class="section-title">Company Contact</div>
            {{ is_array($settings->contact_numbers ?? null) ? implode(', ', $settings->contact_numbers) : ($settings->contact_numbers ?? '+91 8103605971') }} <br>
            {{ is_array($settings->emails ?? null) ? implode(', ', $settings->emails) : ($settings->emails ?? 'info@company.com') }}
        </div>

        <!-- BILL TO -->
        <div class="section">
            <div class="section-title">Billed To</div>
            {{ $order->name }} <br>
            {{ $order->email }} <br>
            {{ $order->mobile }} <br>
            {{ $order->city }}, {{ $order->state }}
        </div>

        <!-- TABLE -->
        <table>
            <tr>
                <th>Description</th>
                <th width="150">Amount (₹)</th>
            </tr>

            <tr>
                <td>{{ $order->course->title ?? 'Course Purchase' }}</td>
                <td>{{ number_format($order->final_price, 2) }}</td>
            </tr>

            <tr class="total-row">
                <td>Total Paid</td>
                <td>{{ number_format($order->final_price, 2) }}</td>
            </tr>
        </table>

        <div class="footer">
            Thank you for choosing {{ config('app.name') }}.<br>
            This is a system generated invoice.
        </div>

    </div>

</body>

</html>