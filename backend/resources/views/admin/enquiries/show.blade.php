@extends('layouts.admin')
@section('title', 'Enquiry #'.$enquiry->id)
@section('content')
<div class="page-heading"><div><p class="eyebrow">CONTACT ENQUIRY</p><h1>{{ $enquiry->name }}</h1><p class="muted">Received {{ $enquiry->created_at->format('d M Y, g:i A') }}</p></div><a class="button button-outline" href="{{ route('admin.enquiries.index') }}">← All enquiries</a></div>
<div class="editor-grid enquiry-detail-grid">
    <div class="stack">
        <section class="panel form-panel"><div><p class="eyebrow">MESSAGE</p><h2>{{ $enquiry->enquiry_type_label }}</h2>@if($enquiry->interest)<p class="muted">Specific interest: {{ $enquiry->interest }}</p>@endif</div><div class="enquiry-message">{{ $enquiry->message }}</div></section>
        <section class="panel form-panel"><div><p class="eyebrow">SENDER</p><h2>Contact details</h2></div><dl class="enquiry-details"><div><dt>Name</dt><dd>{{ $enquiry->name }}</dd></div><div><dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd></div><div><dt>Phone</dt><dd>@if($enquiry->phone)<a href="tel:{{ preg_replace('/[^+0-9]/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a>@else Not provided @endif</dd></div><div><dt>Consent</dt><dd>{{ $enquiry->consent ? 'Accepted' : 'Not recorded' }}</dd></div></dl></section>
    </div>
    <aside class="stack">
        <section class="panel form-panel">
            <div><p class="eyebrow">EMAIL DELIVERY</p><h2>Enquiry notification</h2></div>
            @if($enquiry->emailed_at)
                <p class="muted">Submitted to the mail service {{ $enquiry->emailed_at->format('d M Y, g:i A') }}. This does not confirm inbox delivery.</p>
            @elseif($enquiry->mail_error)
                <p class="muted">Email delivery failed. The enquiry is saved here.</p>
                <p class="muted">{{ $enquiry->mail_error }}</p>
            @else
                <p class="muted">Email delivery is pending. The enquiry is saved here.</p>
            @endif
            <form method="post" action="{{ route('admin.enquiries.resend', $enquiry) }}">
                @csrf
                <button class="button button-outline" type="submit">Resend notification</button>
            </form>
            <p class="muted">Open the notification in your enquiry mailbox and click Reply to respond to the customer.</p>
        </section>
        <section class="panel form-panel"><div><p class="eyebrow">WORKFLOW</p><h2>Enquiry status</h2></div><form method="post" action="{{ route('admin.enquiries.status', $enquiry) }}" class="stack">@csrf @method('PATCH')<label>Status<select name="status">@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>@endforeach</select></label><button class="button" type="submit">Update status</button></form></section>
        <section class="panel form-panel"><div><p class="eyebrow">ACTIONS</p><h2>Delete enquiry</h2><p class="muted">This permanently removes the saved submission.</p></div><form method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')">@csrf @method('DELETE')<button class="text-danger" type="submit">Delete enquiry</button></form></section>
    </aside>
</div>
@endsection
