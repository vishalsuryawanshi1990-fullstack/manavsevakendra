<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\BodyMember;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $base = MembershipApplication::query();
        $fyStart = (now()->month >= 4 ? now() : now()->subYear())->copy()->month(4)->startOfMonth()->toDateString();

        $stats = [
            'total' => (clone $base)->count(),
            'life_membership' => (clone $base)->where('registration_type', 'life_membership')->count(),
            'donation' => (clone $base)->where('registration_type', 'donation')->count(),
            'paid' => (clone $base)->where('payment_status', 'paid')->count(),
            'pending_payment' => (clone $base)->where('payment_status', 'pending')->count(),
            'amount_collected' => (clone $base)->where('payment_status', 'paid')->sum('amount'),
            'pending_review' => (clone $base)->where('status', 'pending')->count(),

            'members_active' => Member::query()->where('status', 'active')->count(),
            'body_active' => BodyMember::query()->where('is_active', true)->count(),
            'activities' => Activity::query()->count(),
            'beneficiaries' => (int) Activity::query()->sum('beneficiaries'),
            'campaigns_open' => DonationCampaign::query()->where('is_active', true)->count(),
            'donations_paid' => Donation::query()->where('payment_status', 'paid')->sum('amount'),
            'fy_income' => Transaction::query()->where('type', 'income')->where('transaction_date', '>=', $fyStart)->sum('amount'),
            'fy_expense' => Transaction::query()->where('type', 'expense')->where('transaction_date', '>=', $fyStart)->sum('amount'),
        ];

        $recent = (clone $base)->latest()->take(8)->get();
        $recentDonations = Donation::query()->with('campaign')->where('payment_status', 'paid')->latest('paid_at')->take(6)->get();
        $upcoming = Activity::query()->whereIn('status', ['planned', 'ongoing'])->orderBy('activity_date')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent', 'recentDonations', 'upcoming'));
    }
}
