<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>New enquiry #{{ $enquiry->id }} — {{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f1e7;color:#314640;font-family:Arial,Helvetica,sans-serif;-webkit-text-size-adjust:100%;">
    <div style="display:none;font-size:1px;line-height:1px;color:#f6f1e7;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;">New {{ $enquiry->enquiry_type_label }} enquiry from {{ $enquiry->name }}. Reference #{{ $enquiry->id }}.</div>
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
                <tr><td bgcolor="#173f36" style="padding:30px 28px;background-color:#173f36;">
                    <p style="margin:0 0 12px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:2px;color:#c6df9e;">WEBSITE ENQUIRY &bull; #{{ $enquiry->id }}</p>
                    <h1 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:32px;line-height:40px;font-weight:normal;color:#ffffff;">A new conversation awaits.</h1>
                    <p style="margin:12px 0 0;font-size:15px;line-height:25px;color:#e3ece5;">{{ $enquiry->name }} has contacted your team.</p>
                </td></tr>
                <tr><td style="padding:28px 28px 12px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f6f1e7" style="width:100%;table-layout:fixed;background-color:#f6f1e7;border:1px solid #e9dfcd;border-radius:10px;">
                        <tr><td style="padding:20px 20px 8px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:1.5px;color:#557f19;">ENQUIRY DETAILS</td></tr>
                        <tr><td style="padding:0 20px 10px;font-family:Georgia,'Times New Roman',serif;font-size:24px;line-height:32px;color:#173f36;word-wrap:break-word;overflow-wrap:anywhere;">{{ $enquiry->enquiry_type_label }}</td></tr>
                        <tr><td style="padding:0 20px 20px;font-size:14px;line-height:24px;word-wrap:break-word;overflow-wrap:anywhere;">
                            <strong style="color:#173f36;">Specific interest:</strong><br>{{ $enquiry->interest ?: 'Not specified' }}
                            @if($enquiry->created_at)<br><span style="font-size:12px;color:#687871;">Received {{ $enquiry->created_at->format('d M Y, g:i A') }} {{ $enquiry->created_at->timezoneName }}</span>@endif
                        </td></tr>
                    </table>
                </td></tr>
                <tr><td style="padding:16px 28px;">
                    <h2 style="margin:0 0 16px;font-family:Georgia,'Times New Roman',serif;font-size:24px;line-height:32px;font-weight:normal;color:#173f36;">Customer details</h2>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;table-layout:fixed;">
                        <tr><td style="padding:0 0 4px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:1px;color:#687871;">NAME</td></tr>
                        <tr><td style="padding:0 0 16px;font-size:16px;line-height:25px;font-weight:bold;color:#173f36;word-wrap:break-word;overflow-wrap:anywhere;">{{ $enquiry->name }}</td></tr>
                        <tr><td style="padding:0 0 4px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:1px;color:#687871;">EMAIL</td></tr>
                        <tr><td style="padding:0 0 16px;font-size:15px;line-height:25px;word-wrap:break-word;overflow-wrap:anywhere;"><a href="mailto:{{ $enquiry->email }}" style="color:#557f19;text-decoration:underline;">{{ $enquiry->email }}</a></td></tr>
                        <tr><td style="padding:0 0 4px;font-size:11px;line-height:18px;font-weight:bold;letter-spacing:1px;color:#687871;">PHONE</td></tr>
                        <tr><td style="padding:0;font-size:15px;line-height:25px;word-wrap:break-word;overflow-wrap:anywhere;">@if($enquiry->phone)<a href="tel:{{ preg_replace('/[^+0-9]/', '', $enquiry->phone) }}" style="color:#557f19;text-decoration:underline;">{{ $enquiry->phone }}</a>@else<span style="color:#687871;">Not provided</span>@endif</td></tr>
                    </table>
                </td></tr>
                <tr><td style="padding:12px 28px 20px;">
                    <h2 style="margin:0 0 14px;font-family:Georgia,'Times New Roman',serif;font-size:24px;line-height:32px;font-weight:normal;color:#173f36;">Their message</h2>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#edf1e6" style="width:100%;table-layout:fixed;background-color:#edf1e6;">
                        <tr><td style="padding:20px;border-left:3px solid #78a92d;font-size:15px;line-height:27px;color:#314640;word-wrap:break-word;overflow-wrap:anywhere;">{!! nl2br(e($enquiry->message)) !!}</td></tr>
                    </table>
                </td></tr>
                <tr><td style="padding:4px 28px 30px;">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                        <tr><td align="center" bgcolor="#557f19" style="background-color:#557f19;border-radius:6px;mso-padding-alt:14px 24px;">
                            <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: Your '.$siteName.' enquiry #'.$enquiry->id) }}" style="display:inline-block;padding:14px 24px;border:1px solid #557f19;border-radius:6px;font-size:14px;line-height:20px;font-weight:bold;color:#ffffff;text-decoration:none;">Reply to customer &rarr;</a>
                        </td></tr>
                    </table>
                    <p style="margin:14px 0 0;font-size:13px;line-height:22px;color:#687871;">You can also use Reply in your email app to respond directly to {{ $enquiry->name }}.</p>
                </td></tr>
                <tr><td bgcolor="#edf1e6" style="padding:22px 28px;background-color:#edf1e6;border-top:1px solid #dde4d3;border-radius:0 0 16px 16px;">
                    <p style="margin:0 0 6px;font-size:13px;line-height:22px;font-weight:bold;color:#173f36;">{{ $siteName }}</p>
                    <p style="margin:0;font-size:12px;line-height:21px;color:#687871;">Sent to your team from the website contact form.<br>Keep reference #{{ $enquiry->id }} with your response.</p>
                </td></tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
            <p style="max-width:560px;margin:20px 0 0;font-size:11px;line-height:18px;color:#687871;">Enquiry notification &bull; {{ $siteName }}<br>&copy; {{ now()->year }} {{ $siteName }}</p>
        </td></tr>
    </table>
</body>
</html>
