<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Notice — 24 Hours Left</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#001e40;padding:28px 32px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#fbbf24;margin-bottom:6px;">
                                Action Required &middot; 24 Hours Remaining
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;line-height:1.3;">
                                Your Pending Registration Will Be Removed Tomorrow
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155;">
                                Hi <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#334155;">
                                It's been 13 days since you registered for the Global Mobile Association without completing your membership payment.
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#fffbeb;border:1px solid #fde68a;border-radius:12px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <p style="margin:0;font-size:14px;line-height:1.6;color:#92400e;">
                                            <strong>Please note:</strong> You have <strong>24 hours</strong> to complete your payment before your pending registration is automatically deleted from our system. If it is removed, you are always welcome to come back and register fresh anytime.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <div style="text-align:center;margin-bottom:24px;">
                                <a href="{{ $pricingUrl }}" style="display:inline-block;padding:14px 28px;background-color:#006a6a;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;border-radius:12px;">
                                    Complete Payment Now &rarr;
                                </a>
                            </div>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                We'd love to welcome you into the GMA community.<br><br>
                                Best regards,<br>
                                <strong>Global Mobile Association</strong>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
