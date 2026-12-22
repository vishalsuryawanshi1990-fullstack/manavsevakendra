<?php

namespace Tests\Feature;

use App\Mail\OrgMail;
use App\Models\Activity;
use App\Models\BodyMember;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Notice;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ErpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ErpTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);

        $this->admin = User::query()->forceCreate([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'secret-password-1', 'is_admin' => true,
        ]);
    }

    private function application(array $overrides = []): MembershipApplication
    {
        $app = MembershipApplication::query()->create($overrides + [
            'full_name' => 'राम पाटील', 'father_or_husband_name' => 'शंकर', 'dob' => '1980-01-01', 'gender' => 'पुरुष',
            'education' => 'B.A.', 'address' => 'पुणे', 'taluka' => 'मावळ', 'district' => 'पुणे', 'pincode' => '412106',
            'state' => 'महाराष्ट्र', 'mobile' => '9876543210', 'email' => 'ram@example.test', 'registration_type' => 'life_membership',
            'amount' => 10000, 'payment_status' => 'paid', 'declaration_accepted' => true,
        ]);
        $app->forceFill(['application_number' => 'MSK-2026-'.str_pad((string) $app->id, 4, '0', STR_PAD_LEFT)])->save();

        return $app;
    }

    public function test_every_admin_page_renders(): void
    {
        $member = Member::query()->create(['member_number' => 'M-1', 'full_name' => 'सदस्य']);
        $campaign = DonationCampaign::query()->create(['title' => 'Books', 'slug' => 'books', 'goal_amount' => 5000]);
        $activity = Activity::query()->create(['title' => 'आरोग्य शिबिर', 'slug' => 'camp-x', 'activity_date' => now()]);
        $body = BodyMember::query()->create(['name' => 'अध्यक्ष', 'designation' => 'अध्यक्ष']);
        $notice = Notice::query()->create(['title' => 'सभा', 'body' => 'तपशील']);
        $donation = Donation::query()->create(['donor_name' => 'X', 'amount' => 100, 'mode' => 'cash', 'payment_status' => 'paid', 'receipt_number' => 'R1', 'paid_at' => now()]);
        $tx = Transaction::query()->create(['type' => 'expense', 'category' => 'प्रवास', 'amount' => 50, 'transaction_date' => now()]);

        $urls = [
            route('admin.dashboard'),
            route('admin.members.index'), route('admin.members.create'), route('admin.members.show', $member), route('admin.members.edit', $member),
            route('admin.body.index'), route('admin.body.create'), route('admin.body.edit', $body),
            route('admin.activities.index'), route('admin.activities.create'), route('admin.activities.edit', $activity),
            route('admin.campaigns.index'), route('admin.campaigns.create'), route('admin.campaigns.show', $campaign), route('admin.campaigns.edit', $campaign),
            route('admin.donations.index'), route('admin.donations.create'), route('admin.donations.receipt', $donation),
            route('admin.notices.index'), route('admin.notices.create'), route('admin.notices.show', $notice),
            route('admin.social.index'), route('admin.transactions.index'), route('admin.transactions.create'), route('admin.transactions.edit', $tx),
            route('admin.users.index'), route('admin.settings.edit'),
            route('donate.show'), route('donate.show', 'books'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_non_admin_cannot_open_erp_pages(): void
    {
        $user = User::query()->forceCreate(['name' => 'U', 'email' => 'u@example.test', 'password' => 'x', 'is_admin' => false]);

        $this->actingAs($user)->get(route('admin.members.index'))->assertForbidden();
        $this->get(route('admin.transactions.index'))->assertForbidden();
    }

    public function test_approving_a_life_membership_creates_member_and_sends_welcome(): void
    {
        $app = $this->application();

        $this->actingAs($this->admin)->put(route('admin.registrations.update', $app), ['status' => 'approved'])->assertSessionHasNoErrors()->assertRedirect();

        $member = Member::query()->firstOrFail();
        $this->assertSame($app->id, $member->membership_application_id);
        $this->assertSame($member->member_number, $app->fresh()->member_number);
        Mail::assertSent(OrgMail::class, fn ($m) => $m->hasTo('ram@example.test'));

        // Re-saving doesn't create a duplicate.
        $this->actingAs($this->admin)->put(route('admin.registrations.update', $app), ['status' => 'approved']);
        $this->assertSame(1, Member::query()->count());
    }

    public function test_office_fields_on_a_registration_are_actually_saved(): void
    {
        $app = $this->application(['registration_type' => 'donation']);

        $this->actingAs($this->admin)->put(route('admin.registrations.update', $app), [
            'status' => 'rejected', 'rejection_reason' => 'अपूर्ण', 'receipt_number' => 'R-77', 'membership_fee' => 500,
        ])->assertSessionHasNoErrors();

        $app->refresh();
        $this->assertSame('rejected', $app->status);
        $this->assertSame('R-77', $app->receipt_number);
    }

    public function test_public_form_cannot_self_approve(): void
    {
        $app = new MembershipApplication(['status' => 'approved', 'member_number' => 'X']);
        $this->assertNull($app->status);
        $this->assertNull($app->member_number);
    }

    public function test_member_crud_and_csv_export(): void
    {
        $this->actingAs($this->admin)->post(route('admin.members.store'), [
            'member_number' => 'MSK-M-2026-0001', 'full_name' => 'सीता जाधव', 'membership_type' => 'annual', 'status' => 'active', 'mobile' => '9999999999',
        ])->assertRedirect();

        $this->assertDatabaseHas('members', ['full_name' => 'सीता जाधव', 'membership_type' => 'annual']);
        Member::query()->create(['member_number' => 'MSK-M-'.now()->year.'-0007', 'full_name' => 'X']);
        $this->assertSame('MSK-M-'.now()->year.'-0008', Member::nextNumber());

        $csv = $this->actingAs($this->admin)->get(route('admin.members.index', ['export' => 'csv']));
        $csv->assertOk();
        $this->assertStringContainsString('सीता जाधव', $csv->streamedContent());
    }

    public function test_campaign_link_donation_without_gateway_is_recorded_pending(): void
    {
        $this->actingAs($this->admin)->post(route('admin.campaigns.store'), [
            'title' => 'School Kits', 'goal_amount' => 50000, 'is_active' => 1,
        ])->assertRedirect();
        $campaign = DonationCampaign::query()->firstOrFail();
        $this->assertSame('school-kits', $campaign->slug);

        $this->postJson('/api/donations', ['campaign' => 'school-kits', 'donor_name' => 'D', 'mobile' => '9876543210', 'amount' => 500])
            ->assertCreated()->assertJsonPath('razorpay', null);

        $this->assertDatabaseHas('donations', ['donation_campaign_id' => $campaign->id, 'payment_status' => 'pending']);
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_closed_campaign_rejects_donations(): void
    {
        DonationCampaign::query()->create(['title' => 'Old', 'slug' => 'old', 'is_active' => false]);

        $this->postJson('/api/donations', ['campaign' => 'old', 'donor_name' => 'D', 'mobile' => '9876543210', 'amount' => 500])->assertStatus(422);
    }

    public function test_verified_online_donation_gets_receipt_and_ledger_entry(): void
    {
        config(['services.razorpay.key' => 'rzp_test_x', 'services.razorpay.secret' => 'shh']);
        $donation = Donation::query()->create(['donor_name' => 'D', 'email' => 'd@example.test', 'amount' => 1100, 'razorpay_order_id' => 'order_1']);
        $sig = hash_hmac('sha256', 'order_1|pay_1', 'shh');

        $this->postJson('/api/donations/verify', ['donation_id' => $donation->id, 'razorpay_order_id' => 'order_1', 'razorpay_payment_id' => 'pay_1', 'razorpay_signature' => 'bad'])
            ->assertStatus(422);

        $donation->forceFill(['payment_status' => 'pending'])->save();
        $this->postJson('/api/donations/verify', ['donation_id' => $donation->id, 'razorpay_order_id' => 'order_1', 'razorpay_payment_id' => 'pay_1', 'razorpay_signature' => $sig])
            ->assertOk()->assertJsonPath('verified', true);

        $donation->refresh();
        $this->assertSame('paid', $donation->payment_status);
        $this->assertStringStartsWith('MSK-D-', $donation->receipt_number);
        $this->assertDatabaseHas('transactions', ['type' => 'income', 'category' => 'देणगी', 'source_id' => $donation->id, 'amount' => 1100]);
        Mail::assertSent(OrgMail::class, fn ($m) => $m->hasTo('d@example.test'));

        // Replaying the callback is idempotent.
        $this->postJson('/api/donations/verify', ['donation_id' => $donation->id, 'razorpay_order_id' => 'order_1', 'razorpay_payment_id' => 'pay_1', 'razorpay_signature' => $sig])->assertOk();
        $this->assertSame(1, Transaction::query()->count());
    }

    public function test_verified_membership_payment_reaches_ledger(): void
    {
        config(['services.razorpay.key' => 'rzp_test_x', 'services.razorpay.secret' => 'shh']);
        $app = $this->application(['payment_status' => 'pending', 'razorpay_order_id' => 'order_9']);

        $this->postJson('/api/payments/verify', [
            'application_id' => $app->id, 'razorpay_order_id' => 'order_9', 'razorpay_payment_id' => 'pay_9',
            'razorpay_signature' => hash_hmac('sha256', 'order_9|pay_9', 'shh'),
        ])->assertOk();

        $this->assertDatabaseHas('transactions', ['category' => 'आजीव सदस्यत्व शुल्क', 'amount' => 10000, 'mode' => 'online']);
    }

    public function test_offline_donation_gets_receipt_and_ledger_entry(): void
    {
        $this->actingAs($this->admin)->post(route('admin.donations.store'), ['donor_name' => 'Cash Donor', 'amount' => 2100, 'mode' => 'cash'])
            ->assertRedirect();

        $donation = Donation::query()->firstOrFail();
        $this->assertSame('paid', $donation->payment_status);
        $this->assertDatabaseHas('transactions', ['source_id' => $donation->id, 'mode' => 'cash', 'amount' => 2100]);

        $this->actingAs($this->admin)->delete(route('admin.donations.destroy', $donation))->assertRedirect();
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_notice_emails_only_opted_in_active_members(): void
    {
        Member::query()->create(['member_number' => 'A', 'full_name' => 'A', 'email' => 'a@example.test', 'status' => 'active', 'mobile' => '9000000001']);
        Member::query()->create(['member_number' => 'B', 'full_name' => 'B', 'email' => 'b@example.test', 'status' => 'inactive']);
        Member::query()->create(['member_number' => 'C', 'full_name' => 'C', 'email' => 'c@example.test', 'status' => 'active', 'notify_email' => false]);

        $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'सभा', 'body' => 'रविवारी सभा', 'audience' => 'active_members', 'send_email' => 1, 'show_on_website' => 1,
        ])->assertRedirect();

        Mail::assertSent(OrgMail::class, 1);
        Mail::assertSent(OrgMail::class, fn ($m) => $m->hasTo('a@example.test'));
        $notice = Notice::query()->firstOrFail();
        $this->assertSame(1, $notice->email_sent_count);

        $this->actingAs($this->admin)->get(route('admin.notices.show', $notice))->assertOk()->assertSee('https://wa.me/919000000001', false);
        $this->getJson('/api/notices')->assertJsonPath('data.0.title', 'सभा');
    }

    public function test_auto_generated_ledger_entries_are_locked(): void
    {
        $donation = Donation::query()->create(['donor_name' => 'D', 'amount' => 10, 'payment_status' => 'paid']);
        $tx = app(ErpService::class)->recordIncome($donation);

        $this->actingAs($this->admin)->get(route('admin.transactions.edit', $tx))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('admin.transactions.destroy', $tx))->assertForbidden();
    }

    public function test_ledger_totals_for_period(): void
    {
        Transaction::query()->create(['type' => 'income', 'category' => 'देणगी', 'amount' => 1000, 'transaction_date' => now()]);
        Transaction::query()->create(['type' => 'expense', 'category' => 'प्रवास', 'amount' => 300, 'transaction_date' => now()]);
        Transaction::query()->create(['type' => 'expense', 'category' => 'प्रवास', 'amount' => 999, 'transaction_date' => now()->subYears(3)]);

        $res = $this->actingAs($this->admin)->get(route('admin.transactions.index'));
        $res->assertViewHas('income', 1000.0)->assertViewHas('expense', 300.0);
    }

    public function test_public_body_api_hides_contact_details(): void
    {
        BodyMember::query()->create(['name' => 'अध्यक्ष नाव', 'designation' => 'अध्यक्ष', 'mobile' => '9123456789', 'email' => 'p@example.test']);
        BodyMember::query()->create(['name' => 'Hidden', 'designation' => 'सदस्य', 'show_on_website' => false]);

        $res = $this->getJson('/api/body')->assertOk()->assertJsonCount(1, 'data');
        $this->assertStringNotContainsString('9123456789', $res->getContent());
        $this->assertStringNotContainsString('p@example.test', $res->getContent());
    }

    public function test_social_links_and_activity_apis(): void
    {
        $this->actingAs($this->admin)->post(route('admin.social.store'), [
            'platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/msk', 'is_active' => 1,
        ])->assertRedirect();
        $this->getJson('/api/social-links')->assertJsonPath('data.0.url', 'https://facebook.com/msk');

        $this->actingAs($this->admin)->post(route('admin.activities.store'), [
            'title' => 'वृक्षारोपण', 'status' => 'completed', 'beneficiaries' => 120, 'is_published' => 1,
        ])->assertRedirect();
        $slug = Activity::query()->value('slug');
        $this->getJson('/api/activities')->assertJsonPath('data.0.beneficiaries', 120);
        $this->getJson("/api/activities/{$slug}")->assertOk()->assertJsonPath('title', 'वृक्षारोपण');
        $this->getJson('/api/stats')->assertJsonPath('beneficiaries', 120);
    }

    public function test_admin_user_management(): void
    {
        $this->actingAs($this->admin)->post(route('admin.users.store'), ['name' => 'Second', 'email' => 's@example.test', 'password' => 'long-password-123'])
            ->assertRedirect();
        $second = User::query()->where('email', 's@example.test')->firstOrFail();
        $this->assertTrue((bool) $second->is_admin);

        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin))->assertSessionHasErrors('user');
        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $second));
        $this->assertFalse((bool) $second->fresh()->is_admin);
    }
}
