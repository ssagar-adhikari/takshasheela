Hello {{ $enquiry->name }},

Thank you for contacting {{ $siteName }}. We have received your enquiry.

YOUR ENQUIRY
Reference: #{{ $enquiry->id }}
Enquiry type: {{ $enquiry->enquiry_type_label }}
@if($enquiry->interest)
Interest: {{ $enquiry->interest }}
@endif
@if($enquiry->created_at)
Received: {{ $enquiry->created_at->format('d M Y') }}
@endif

WHAT HAPPENS NEXT?
Our team will review your message and get back to you with the information you need.
@if($settings->get('response_time'))
Usual response time: {{ $settings->get('response_time') }}
@endif

Reply directly to this email if you would like to add any information, or email {{ $replyAddress }}.

Warm regards,
The {{ $siteName }} team
@if($settings->get('tagline'))
{{ $settings->get('tagline') }}
@endif

Email: {{ $replyAddress }}
@if($settings->get('contact_phone'))
Phone: {{ $settings->get('contact_phone') }}
@endif
@if($settings->get('address'))
Address: {{ $settings->get('address') }}
@endif
@if($settings->get('business_hours'))
Hours: {{ $settings->get('business_hours') }}
@endif

You received this confirmation because an enquiry was submitted using your email address.
