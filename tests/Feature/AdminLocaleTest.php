<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\BodyMember;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLocaleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::query()->forceCreate([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'secret-password-1', 'is_admin' => true,
        ]);
    }

    public function test_marathi_is_the_default_and_the_switch_changes_language(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertSee('डॅशबोर्ड')->assertSee('सदस्य यादी');

        $this->get(route('admin.locale', 'en'))->assertRedirect();
        $this->get(route('admin.dashboard'))->assertSee('Dashboard')->assertSee('Members')->assertDontSee('सदस्य यादी');

        $this->get(route('admin.locale', 'mr'));
        $this->get(route('admin.dashboard'))->assertSee('सदस्य यादी');
    }

    public function test_unknown_locale_is_rejected(): void
    {
        $this->get(route('admin.locale', 'fr'))->assertNotFound();
    }

    public function test_login_page_has_the_switch(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('English')->assertSee('मराठी');
        $this->withSession(['admin_locale' => 'en'])->get(route('admin.login'))->assertSee('Log in');
    }

    public function test_flash_messages_are_translated_with_placeholders(): void
    {
        $this->actingAs($this->admin)->withSession(['admin_locale' => 'en'])
            ->post(route('admin.donations.store'), ['donor_name' => 'Asha', 'amount' => 500, 'mode' => 'cash'])
            ->assertSessionHas('status', 'Donation recorded — receipt '.Donation::query()->value('receipt_number').'.');
    }

    public function test_public_donation_page_stays_marathi(): void
    {
        $this->withSession(['admin_locale' => 'en'])->get(route('donate.show'))->assertSee('लिंक कॉपी');
    }

    /** Every admin page rendered in English must contain no leftover Marathi text. */
    public function test_every_admin_page_is_fully_english(): void
    {
        $app = MembershipApplication::query()->create([
            'full_name' => 'Ram Patil', 'father_or_husband_name' => 'Shankar', 'dob' => '1980-01-01', 'gender' => 'इतर',
            'education' => 'BA', 'address' => 'Pune', 'taluka' => 'Maval', 'district' => 'Pune', 'pincode' => '412106',
            'state' => 'Maharashtra', 'mobile' => '9876543210', 'email' => 'ram@example.test', 'registration_type' => 'life_membership',
            'amount' => 10000, 'declaration_accepted' => true,
        ]);
        $member = Member::query()->create(['member_number' => 'M-1', 'full_name' => 'Sita', 'membership_application_id' => $app->id]);
        $campaign = DonationCampaign::query()->create(['title' => 'Books', 'slug' => 'books', 'goal_amount' => 5000]);
        $activity = Activity::query()->create(['title' => 'Health camp', 'slug' => 'camp', 'activity_date' => now(), 'category' => 'आरोग्य', 'status' => 'planned']);
        $body = BodyMember::query()->create(['name' => 'Ravi', 'designation' => 'अध्यक्ष', 'member_id' => $member->id]);
        $notice = Notice::query()->create(['title' => 'AGM', 'body' => 'Sunday', 'audience' => 'body_members']);
        $donation = Donation::query()->create(['donor_name' => 'X', 'amount' => 100, 'mode' => 'cash', 'payment_status' => 'paid', 'receipt_number' => 'R1', 'paid_at' => now(), 'donation_campaign_id' => $campaign->id, 'member_id' => $member->id]);
        $tx = Transaction::query()->create(['type' => 'expense', 'category' => 'प्रवास', 'amount' => 50, 'transaction_date' => now(), 'mode' => 'cash', 'activity_id' => $activity->id]);
        Transaction::query()->create(['type' => 'income', 'category' => 'देणगी', 'amount' => 100, 'transaction_date' => now(), 'mode' => 'online', 'source_type' => $donation->getMorphClass(), 'source_id' => $donation->id]);
        SocialLink::query()->create(['platform' => 'other', 'label' => 'Site', 'url' => 'https://example.test']);
        Setting::set('address', 'Pune');
        Setting::set('reg_trust_number', 'F-1');
        Setting::set('reg_society_number', 'S-1');

        $urls = [
            route('admin.dashboard'), route('admin.registrations.index'), route('admin.registrations.show', $app),
            route('admin.members.index'), route('admin.members.create'), route('admin.members.show', $member), route('admin.members.edit', $member),
            route('admin.body.index'), route('admin.body.index', ['past' => 1]), route('admin.body.create'), route('admin.body.edit', $body),
            route('admin.activities.index'), route('admin.activities.create'), route('admin.activities.edit', $activity),
            route('admin.campaigns.index'), route('admin.campaigns.create'), route('admin.campaigns.show', $campaign), route('admin.campaigns.edit', $campaign),
            route('admin.donations.index'), route('admin.donations.create'), route('admin.donations.receipt', $donation),
            route('admin.notices.index'), route('admin.notices.create'), route('admin.notices.show', $notice),
            route('admin.social.index'), route('admin.social.index', ['edit' => 1, 'share' => 'https://example.test', 'share_text' => 'Hi']),
            route('admin.transactions.index'), route('admin.transactions.create'), route('admin.transactions.edit', $tx),
            route('admin.users.index'), route('admin.settings.edit'), route('admin.cms.index'),
        ];

        foreach ($urls as $url) {
            $html = $this->actingAs($this->admin)->withSession(['admin_locale' => 'en'])->get($url)->assertOk()->getContent();
            // Ignore the language switch itself (it names मराठी on purpose) and applicant-entered data.
            $html = str_replace(['मराठी', 'इतर'], '', $html);
            // Values inside editable inputs are the record's own data.
            $html = preg_replace('#(<(?:input|option)[^>]*?)value="[^"]*"#u', '$1', $html);
            // Suggestion lists keep the stored (Marathi) value and show an English label.
            $html = preg_replace_callback('#<datalist.*?</datalist>#su', fn ($d) => preg_replace('/value="[^"]*"/u', '', $d[0]), $html);
            preg_match_all('/[\x{0900}-\x{097F}][^<"]{0,40}/u', $html, $m);
            $this->assertSame([], $m[0], "Untranslated text on {$url}");
        }
    }
}
