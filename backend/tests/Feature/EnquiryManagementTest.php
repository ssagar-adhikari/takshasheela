<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiry;
use App\Mail\EnquiryAcknowledgement;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AccommodationSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\WellnessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class EnquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.enquiry_copy_email' => null]);
        $this->seed([WellnessSeeder::class, AccommodationSeeder::class, ProductSeeder::class]);
        Setting::create(['key' => 'site_name', 'value' => 'Takshasheela Test']);
        Setting::create(['key' => 'contact_email', 'value' => 'admin@example.com']);
    }

    public function test_contact_enquiry_is_sent_to_configured_recipient_and_gmail_copy(): void
    {
        Mail::fake();
        config(['site.enquiry_copy_email' => 'takshashelaa@gmail.com']);
        Setting::create(['key' => 'enquiry_email', 'value' => 'enquiries@example.com']);

        $this->post('/contact', $this->validSubmission())
            ->assertRedirect(route('contact'))
            ->assertSessionHasNoErrors();

        Mail::assertSent(ContactEnquiry::class, function (ContactEnquiry $mail) {
            return $mail->hasTo('enquiries@example.com')
                && $mail->hasTo('takshashelaa@gmail.com')
                && count($mail->to) === 2
                && $mail->envelope()->replyTo[0]->address === 'sita@example.com';
        });
        Mail::assertSentCount(2);
        $this->assertNotNull(Enquiry::firstOrFail()->emailed_at);
    }

    public function test_contact_enquiry_does_not_duplicate_the_copy_recipient(): void
    {
        Mail::fake();
        config(['site.enquiry_copy_email' => 'takshashelaa@gmail.com']);
        Setting::create(['key' => 'enquiry_email', 'value' => 'takshashelaa@gmail.com']);

        $this->post('/contact', $this->validSubmission())
            ->assertRedirect(route('contact'))
            ->assertSessionHasNoErrors();

        Mail::assertSent(ContactEnquiry::class, fn (ContactEnquiry $mail) => $mail->hasTo('takshashelaa@gmail.com') && count($mail->to) === 1
        );
        Mail::assertSentCount(2);
    }

    public function test_customer_receives_acknowledgement_and_can_reply_to_business(): void
    {
        Mail::fake();
        config(['mail.from.address' => 'takshashelaa@gmail.com']);

        $this->post('/contact', $this->validSubmission())
            ->assertRedirect(route('contact'))
            ->assertSessionHasNoErrors();

        Mail::assertSent(EnquiryAcknowledgement::class, function (EnquiryAcknowledgement $mail) {
            $mail->assertSeeInHtml('Thank you for your enquiry');
            $mail->assertSeeInText('We have received your enquiry.');

            return $mail->hasTo('sita@example.com')
                && count($mail->to) === 1
                && $mail->envelope()->replyTo[0]->address === 'takshashelaa@gmail.com';
        });
        Mail::assertSent(ContactEnquiry::class);
        Mail::assertSentCount(2);
    }

    public function test_customer_email_failure_preserves_admin_delivery_and_saved_enquiry(): void
    {
        $notification = Mockery::mock(PendingMail::class);
        $notification->shouldReceive('send')->with(Mockery::type(ContactEnquiry::class))->once()->andReturnNull();
        Mail::shouldReceive('to')->with(['admin@example.com'])->once()->andReturn($notification);
        Mail::shouldReceive('to')->with('sita@example.com')->once()
            ->andThrow(new RuntimeException('Customer email unavailable'));

        $this->post('/contact', $this->validSubmission())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status');

        $enquiry = Enquiry::firstOrFail();
        $this->assertNotNull($enquiry->emailed_at);
        $this->assertNull($enquiry->mail_error);
    }

    public function test_submission_remains_saved_when_admin_email_fails(): void
    {
        Mail::shouldReceive('to')->with(['admin@example.com'])->once()
            ->andThrow(new RuntimeException('SMTP unavailable'));
        $acknowledgement = Mockery::mock(PendingMail::class);
        $acknowledgement->shouldReceive('send')->with(Mockery::type(EnquiryAcknowledgement::class))->once()->andReturnNull();
        Mail::shouldReceive('to')->with('sita@example.com')->once()->andReturn($acknowledgement);

        $this->post('/contact', $this->validSubmission())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status');

        $enquiry = Enquiry::firstOrFail();
        $this->assertSame('Sita Sharma', $enquiry->name);
        $this->assertNull($enquiry->emailed_at);
        $this->assertStringContainsString('SMTP unavailable', $enquiry->mail_error);
    }

    public function test_administrator_can_review_update_resend_and_delete_enquiries(): void
    {
        Mail::fake();
        $enquiry = Enquiry::create([
            'name' => 'Sita Sharma',
            'email' => 'sita@example.com',
            'phone' => '+977 9800000000',
            'enquiry_type' => 'general',
            'enquiry_type_label' => 'General enquiry',
            'message' => 'I would like to discuss a private consultation.',
            'consent' => true,
        ]);

        $this->get(route('admin.enquiries.index'))->assertRedirect('/login');

        $this->actingAs($this->administrator())
            ->get(route('admin.enquiries.index'))
            ->assertOk()
            ->assertSee('Sita Sharma')
            ->assertSee('General enquiry')
            ->assertSee('All statuses')
            ->assertSee('All email delivery')
            ->assertSee('Apply filters');

        $this->get(route('admin.enquiries.index', ['status' => 'new']))
            ->assertOk()
            ->assertSee('Sita Sharma');
        $this->get(route('admin.enquiries.index', ['mail' => 'failed']))
            ->assertOk()
            ->assertDontSee('Sita Sharma');

        $this->get(route('admin.enquiries.show', $enquiry))
            ->assertOk()
            ->assertSee('I would like to discuss a private consultation.')
            ->assertDontSee('ADMIN EMAIL')
            ->assertDontSee('Notification not sent')
            ->assertSee('Resend notification')
            ->assertSee('Email delivery is pending');
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'read']);

        $this->patch(route('admin.enquiries.status', $enquiry), ['status' => 'archived'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'archived']);

        $this->post(route('admin.enquiries.resend', $enquiry))->assertSessionHas('status');
        Mail::assertSent(ContactEnquiry::class, fn (ContactEnquiry $mail) => $mail->hasTo('admin@example.com'));
        Mail::assertNotSent(EnquiryAcknowledgement::class);
        $this->assertNotNull($enquiry->fresh()->emailed_at);
        $this->get(route('admin.enquiries.show', $enquiry))
            ->assertOk()
            ->assertSee('This does not confirm inbox delivery.');

        $this->delete(route('admin.enquiries.destroy', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'));
        $this->assertDatabaseMissing('enquiries', ['id' => $enquiry->id]);
    }

    private function validSubmission(): array
    {
        return [
            'name' => 'Sita Sharma',
            'email' => 'sita@example.com',
            'phone' => '',
            'enquiry_type' => 'general',
            'interest' => '',
            'message' => 'I would like to discuss a private consultation.',
            'consent' => '1',
            'website' => '',
        ];
    }

    private function administrator(): User
    {
        $user = User::factory()->create(['password' => 'CorrectPassword123']);
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }
}
