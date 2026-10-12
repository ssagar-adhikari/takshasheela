<?php

namespace App\Services;

use App\Mail\ContactEnquiry;
use App\Mail\EnquiryAcknowledgement;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class EnquiryMailService
{
    public function send(Enquiry $enquiry): bool
    {
        $recipient = Setting::where('key', 'enquiry_email')->value('value')
            ?: Setting::where('key', 'contact_email')->value('value')
            ?: config('site.defaults.contact_email');
        $siteName = Setting::where('key', 'site_name')->value('value')
            ?: config('site.defaults.site_name');

        $recipients = array_values(array_unique(array_filter([
            $recipient,
            config('site.enquiry_copy_email'),
        ])));

        try {
            $sentMessage = Mail::to($recipients)->send(new ContactEnquiry($enquiry, $siteName));
            Log::info('Enquiry notification submitted to mailer.', [
                'enquiry_id' => $enquiry->id,
                'recipients' => $recipients,
                'mailer' => config('mail.default'),
                'message_id' => $sentMessage?->getMessageId(),
            ]);
            $enquiry->update(['emailed_at' => now(), 'mail_error' => null]);

            return true;
        } catch (Throwable $exception) {
            report($exception);
            $enquiry->update([
                'emailed_at' => null,
                'mail_error' => Str::limit($exception->getMessage(), 2000, ''),
            ]);

            return false;
        }
    }

    public function sendAcknowledgement(Enquiry $enquiry): bool
    {
        try {
            $siteName = Setting::where('key', 'site_name')->value('value')
                ?: config('site.defaults.site_name');
            $sentMessage = Mail::to($enquiry->email)->send(new EnquiryAcknowledgement($enquiry, $siteName));
            Log::info('Enquiry acknowledgement submitted to mailer.', [
                'enquiry_id' => $enquiry->id,
                'mailer' => config('mail.default'),
                'message_id' => $sentMessage?->getMessageId(),
            ]);

            return true;
        } catch (Throwable $exception) {
            report($exception);
            Log::warning('Enquiry acknowledgement failed.', ['enquiry_id' => $enquiry->id]);

            return false;
        }
    }
}
