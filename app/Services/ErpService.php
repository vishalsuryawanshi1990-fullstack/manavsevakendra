<?php

namespace App\Services;

use App\Mail\OrgMail;
use App\Models\Donation;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Glue between modules: keeps the ledger and member register in step with
 * online payments and approvals, and sends the related emails.
 */
class ErpService
{
    /** Records a paid membership application or donation in the ledger, once. */
    public function recordIncome(MembershipApplication|Donation $source): Transaction
    {
        $isApplication = $source instanceof MembershipApplication;

        $category = $isApplication
            ? ($source->registration_type === 'life_membership' ? 'आजीव सदस्यत्व शुल्क' : 'देणगी')
            : 'देणगी';

        return Transaction::query()->firstOrCreate(
            ['source_type' => $source->getMorphClass(), 'source_id' => $source->getKey()],
            [
                'type' => 'income',
                'category' => $category,
                'amount' => $source->amount,
                'transaction_date' => now()->toDateString(),
                'mode' => $isApplication ? 'online' : ($source->mode ?? 'online'),
                'reference' => $isApplication
                    ? ($source->razorpay_payment_id ?: $source->application_number)
                    : ($source->razorpay_payment_id ?: $source->receipt_number),
                'party_name' => $isApplication ? $source->full_name : $source->donor_name,
                'description' => $isApplication
                    ? "ऑनलाइन अर्ज {$source->application_number}"
                    : 'देणगी'.($source->campaign ? ' — '.$source->campaign->title : ''),
            ]
        );
    }

    /** Creates (or returns) the member record for an approved life-membership application. */
    public function memberFromApplication(MembershipApplication $application): Member
    {
        if ($existing = $application->member) {
            return $existing;
        }

        $member = Member::query()->create([
            'member_number' => $application->member_number ?: Member::nextNumber(),
            'membership_application_id' => $application->id,
            'full_name' => $application->full_name,
            'mobile' => $application->mobile,
            'whatsapp' => $application->whatsapp,
            'email' => $application->email,
            'address' => $application->address,
            'taluka' => $application->taluka,
            'district' => $application->district,
            'blood_group' => $application->blood_group,
            'occupation' => $application->occupation,
            'membership_type' => 'life',
            'joined_on' => $application->resolution_date ?? now()->toDateString(),
            'photo_path' => $application->photo_path,
        ]);

        if (! $application->member_number) {
            $application->forceFill(['member_number' => $member->member_number])->save();
        }

        $this->mail($member->email, 'मानव सेवा केंद्र — सदस्यत्व मंजूर', implode("\n\n", [
            "नमस्कार {$member->full_name},",
            'आपला आजीव सदस्यत्व अर्ज मंजूर झाला आहे. मानव सेवा केंद्र परिवारात आपले हार्दिक स्वागत!',
            "आपला सदस्य क्रमांक: {$member->member_number}",
        ]));

        return $member;
    }

    public function nextDonationReceipt(): string
    {
        $year = now()->format('Y');
        $prefix = "MSK-D-{$year}-";
        $last = Donation::query()->where('receipt_number', 'like', $prefix.'%')->orderByDesc('receipt_number')->value('receipt_number');
        $seq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /** Emails the office about something that happened on the public site. */
    public function alertOffice(string $subject, string $body): void
    {
        $to = Setting::get('notify_email') ?: config('admin.email');
        $this->mail($to, $subject, $body);
    }

    /** Sends one email; never lets a mail failure break the request that triggered it. */
    public function mail(?string $to, string $subject, string $body, ?string $link = null): bool
    {
        if (! $to || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($to)->send(new OrgMail($subject, $body, $link));

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
