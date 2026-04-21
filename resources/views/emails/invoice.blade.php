<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:20px;">

    <div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.08);">

        <h2 style="color:#2c3e50;text-align:center;">
            🎉 Thank You for Your Purchase!
        </h2>

        <p style="font-size:15px;color:#555;">
            Dear <strong>{{ $order->name }}</strong>,
        </p>

        <p style="font-size:14px;color:#555;">
            We have successfully received your payment. Below are your invoice details:
        </p>

        <table width="100%" cellpadding="8" style="border-collapse:collapse;margin-top:15px;">
            <tr style="background:#f8f9fa;">
                <td><strong>Invoice Number</strong></td>
                <td>{{ $order->invoice_number }}</td>
            </tr>
            <tr>
                <td><strong>Amount Paid</strong></td>
                <td>₹{{ number_format($order->final_price,2) }}</td>
            </tr>
            <!-- <tr style="background:#f8f9fa;">
                <td><strong>Tax (GST)</strong></td>
                <td>₹{{ number_format($order->tax_amount,2) }}</td>
            </tr> -->
        </table>

        <p style="margin-top:20px;font-size:14px;color:#555;">
            📎 Your detailed invoice PDF is attached with this email.
        </p>

        <hr style="margin:25px 0;">

        <p style="font-size:13px;color:#888;text-align:center;">
            Thanks & Regards,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>

    </div>

</body>

</html>