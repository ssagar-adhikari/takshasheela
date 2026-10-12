<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>We received your enquiry — {{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f1e7;color:#314640;font-family:Arial,Helvetica,sans-serif;-webkit-text-size-adjust:100%;">
    <div style="display:none;font-size:1px;line-height:1px;color:#f6f1e7;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;">Your enquiry #{{ $enquiry->id }} is with our team. Thank you for connecting with {{ $siteName }}.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f6f1e7" style="width:100%;background-color:#f6f1e7;">
        <tr><td align="center" style="padding:32px 12px;">
            <!--[if mso]><table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background-color:#fffdf8;border:1px solid #e9dfcd;border-radius:16px;">
                <tr><td align="center" style="padding:30px 24px 24px;border-top:5px solid #78a92d;">
                    @if($logoPath)
                        <img src="{{ $message->embed($logoPath) }}" width="250" alt="{{ $settings->get('logo_alt') ?: $siteName }}" style="display:block;width:250px;max-width:100%;height:auto;border:0;">
                    @else
                        <p style="margin:0;font-family:Georgia,serif;font-size:26px;color:#173f36;">{{ $siteName }}</p>
                    @endif
                    @if($settings->get('tagline'))
                        <p style="margin:16px 0 0;font-size:12px;line-height:20px;letter-spacing:1px;color:#687871;">{{ $settings->get('tagline') }}</p>
                    @endif
                </td></tr>
                <tr><td bgcolor="#173f36" style="padding:32px 28px;background-color:#173f36;">
                    <p style="margin:0 0 12px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:2px;color:#c6df9e;">ENQUIRY RECEIVED</p>
                    <h1 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:32px;line-height:40px;font-weight:normal;color:#ffffff;">Thank you for your enquiry</h1>
                    <p style="margin:12px 0 0;font-size:15px;line-height:25px;color:#e3ece5;">Your next step towards wellbeing starts with a conversation.</p>
                </td></tr>
                <tr><td style="padding:30px 28px 12px;">
                    <p style="margin:0 0 16px;font-size:16px;line-height:26px;color:#173f36;">Hello {{ $enquiry->name }},</p>
                    <p style="margin:0;font-size:15px;line-height:26px;">We have received your enquiry at <strong>{{ $siteName }}</strong>. Thank you for taking the time to get in touch.</p>
                </td></tr>
                <tr><td style="padding:12px 28px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f6f1e7" style="width:100%;background-color:#f6f1e7;border:1px solid #e9dfcd;border-radius:10px;">
                        <tr><td style="padding:20px 20px 8px;font-size:11px;font-weight:bold;line-height:18px;letter-spacing:1.5px;color:#557f19;">YOUR ENQUIRY</td></tr>
                        <tr><td style="padding:0 20px 16px;font-family:Georgia,'Times New Roman',serif;font-size:23px;line-height:30px;color:#173f36;">Reference #{{ $enquiry->id }}</td></tr>
                        <tr><td style="padding:0 20px 18px;font-size:14px;line-height:24px;">
                            <strong style="color:#173f36;">{{ $enquiry->enquiry_type_label }}</strong>
                            @if($enquiry->interest)<br>{{ $enquiry->interest }}@endif
                            @if($enquiry->created_at)<br><span style="font-size:12px;color:#687871;">Received {{ $enquiry->created_at->format('d M Y') }}</span>@endif
                        </td></tr>
                    </table>
                </td></tr>
                <tr><td style="padding:16px 28px 8px;">
                    <h2 style="margin:0 0 10px;font-family:Georgia,'Times New Roman',serif;font-size:23px;line-height:30px;font-weight:normal;color:#173f36;">What happens next?</h2>
                    <p style="margin:0;font-size:15px;line-height:26px;">Our team will review your message and get back to you with the information you need.</p>
                    @if($settings->get('response_time'))
                        <p style="margin:12px 0 0;font-size:13px;line-height:22px;color:#687871;"><strong>Usual response time:</strong> {{ $settings->get('response_time') }}</p>
                    @endif
                </td></tr>
                <tr><td style="padding:16px 28px 28px;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                        <tr><td align="center" bgcolor="#557f19" style="background-color:#557f19;border-radius:6px;mso-padding-alt:14px 24px;">
                            <a href="mailto:{{ $replyAddress }}?subject={{ rawurlencode('Re: Enquiry #'.$enquiry->id) }}" style="display:inline-block;padding:14px 24px;border:1px solid #557f19;border-radius:6px;font-size:14px;line-height:20px;font-weight:bold;color:#ffffff;text-decoration:none;">Add to your enquiry &rarr;</a>
                        </td></tr>
                    </table>
                    <p style="margin:14px 0 0;font-size:13px;line-height:22px;color:#687871;">You can also reply directly to this email to reach our team.</p>
                    <p style="margin:24px 0 0;font-size:15px;line-height:25px;">Warm regards,<br><strong style="color:#173f36;">The {{ $siteName }} team</strong></p>
                </td></tr>
                <tr><td bgcolor="#edf1e6" style="padding:24px 28px;background-color:#edf1e6;border-top:1px solid #dde4d3;border-radius:0 0 16px 16px;">
                    <p style="margin:0 0 8px;font-size:14px;line-height:22px;font-weight:bold;color:#173f36;">Here to help you feel at home.</p>
                    <p style="margin:0;font-size:13px;line-height:24px;color:#506258;">
                        <a href="mailto:{{ $replyAddress }}" style="color:#173f36;text-decoration:underline;">{{ $replyAddress }}</a>
                        @if($settings->get('contact_phone'))<br><a href="tel:{{ preg_replace('/[^+0-9]/', '', $settings->get('contact_phone')) }}" style="color:#173f36;text-decoration:underline;">{{ $settings->get('contact_phone') }}</a>@endif
                        @if($settings->get('address'))<br>{{ $settings->get('address') }}@endif
                        @if($settings->get('business_hours'))<br>{{ $settings->get('business_hours') }}@endif
                    </p>
                </td></tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
            <p style="max-width:560px;margin:20px 0 0;font-size:11px;line-height:18px;color:#687871;">You received this confirmation because an enquiry was submitted using your email address.<br>&copy; {{ now()->year }} {{ $siteName }}</p>
        </td></tr>
    </table>
</body>
</html>
