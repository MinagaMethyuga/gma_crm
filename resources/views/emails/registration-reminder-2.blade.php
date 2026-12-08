<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your GMA Membership Is Waiting</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#001e40;padding:28px 32px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#40e0d0;margin-bottom:6px;">
                                Global Mobile Association
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;line-height:1.3;">
                                Your GMA Account Is Still Waiting
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155;">
                                Hi <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#334155;">
                                It's been 7 days since you registered with the Global Mobile Association, and your profile is all set up — you just need to choose a membership plan to activate full portal access.
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#334155;">
                                Don't miss upcoming GMA workshops, member-only research insights, and networking opportunities across the global secondary mobile industry.
                            </p>
                            <div style="text-align:center;margin-bottom:24px;">
                                <a href="{{ $pricingUrl }}" style="display:inline-block;padding:14px 28px;background-color:#006a6a;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;border-radius:12px;">
                                    Choose Your Plan &rarr;
                                </a>
                            </div>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                Need any assistance getting started? Reply directly to this email anytime.<br><br>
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
