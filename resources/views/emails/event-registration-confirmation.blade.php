<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Confirmed — {{ $event->title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#001e40;padding:28px 32px;text-align:left;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#40e0d0;margin-bottom:6px;">
                                Global Mobile Association
                            </div>
                            <h1 style="margin:0;font-size:22px;font-weight:800;color:#ffffff;line-height:1.3;">
                                Your Seat Is Confirmed
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155;">
                                Hi <strong>{{ $attendeeName }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#334155;">
                                Thank you for registering for <strong>{{ $event->title }}</strong>. Below are your event details.
                            </p>

                            <!-- Event Details Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:20px;">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#64748b;margin-bottom:12px;">
                                            Event Details
                                        </div>

                                        <p style="margin:0 0 8px;font-size:14px;color:#0f172a;">
                                            <strong>Event:</strong> {{ $event->title }}
                                        </p>
                                        <p style="margin:0 0 8px;font-size:14px;color:#0f172a;">
                                            <strong>Date &amp; Time:</strong>
                                            {{ $event->start_date->format('M d, Y \a\t g:i A') }}
                                            @if($event->end_date)
                                                – {{ $event->end_date->format('M d, Y \a\t g:i A') }}
                                            @endif
                                            UTC
                                        </p>
                                        <p style="margin:0 0 8px;font-size:14px;color:#0f172a;">
                                            <strong>Format:</strong> {{ $event->isVirtual() ? 'Virtual Event' : 'Physical Event' }}
                                        </p>
                                        @if(! $event->isVirtual() && ($event->hall_name || $event->address))
                                            <p style="margin:0 0 8px;font-size:14px;color:#0f172a;">
                                                <strong>Location:</strong> {{ collect([$event->hall_name, $event->address])->filter()->implode(', ') }}
                                            </p>
                                        @endif
                                        @if($amountPaidCents && $amountPaidCents > 0)
                                            <p style="margin:0;font-size:14px;color:#0f172a;">
                                                <strong>Amount Paid:</strong> ${{ number_format($amountPaidCents / 100, 2) }} USD
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            @if($event->description)
                                <div style="margin-bottom:24px;">
                                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#64748b;margin-bottom:8px;">
                                        About This Event
                                    </div>
                                    <p style="margin:0;font-size:14px;line-height:1.65;color:#334155;white-space:pre-line;">{{ $event->description }}</p>
                                </div>
                            @endif

                            @if($event->isVirtual() && $event->meeting_link)
                                <!-- Virtual Meeting Link CTA -->
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f0fdfa;border:1px solid #99f6e4;border-radius:12px;margin-bottom:24px;">
                                    <tr>
                                        <td style="padding:20px;text-align:center;">
                                            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#0f766e;margin-bottom:8px;">
                                                Virtual Meeting Access
                                            </div>
                                            <p style="margin:0 0 16px;font-size:14px;color:#115e59;">
                                                Use the button below when the event begins:
                                            </p>
                                            <a href="{{ $event->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                               style="display:inline-block;padding:12px 24px;background-color:#006a6a;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;border-radius:10px;">
                                                Join Virtual Meeting
                                            </a>
                                            <p style="margin:14px 0 0;font-size:12px;color:#475569;word-break:break-all;">
                                                Or copy this link: <a href="{{ $event->meeting_link }}" style="color:#006a6a;">{{ $event->meeting_link }}</a>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                                We look forward to seeing you there.<br>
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
