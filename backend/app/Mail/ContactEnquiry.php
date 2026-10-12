<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

class ContactEnquiry extends Mailable
{
    public function __construct(public Enquiry $enquiry, public string $siteName) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->enquiry->email, $this->enquiry->name)],
            subject: $this->siteName.' enquiry: '.$this->enquiry->enquiry_type_label.($this->enquiry->interest ? ' — '.$this->enquiry->interest : ''),
        );
    }

    public function content(): Content
    {
        $settings = collect(config('site.defaults'))->merge(Setting::pluck('value', 'key'));
        $logoPath = $settings->get('logo_path')
            ? Storage::disk('public')->path($settings->get('logo_path'))
            : public_path('assets/images/logo.png');

        if (! is_readable($logoPath)) {
            $logoPath = public_path('assets/images/logo.png');
        }

        return new Content(
            html: 'emails.contact-enquiry-html',
            text: 'emails.contact-enquiry',
            with: [
                'settings' => $settings,
                'logoPath' => is_readable($logoPath) ? $logoPath : null,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
