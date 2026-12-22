@extends('admin.layout')

@section('title', __('डॅशबोर्ड'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('डॅशबोर्ड') }}</h2>
    </div>

    <div class="stat-grid">
        <div class="stat-card green"><x-icon name="users" class="stat-icon" /><div class="value">{{ $stats['members_active'] }}</div><div class="label">{{ __('सक्रिय सदस्य') }}</div></div>
        <div class="stat-card"><x-icon name="landmark" class="stat-icon" /><div class="value">{{ $stats['body_active'] }}</div><div class="label">{{ __('पदाधिकारी') }}</div></div>
        <div class="stat-card"><x-icon name="sprout" class="stat-icon" /><div class="value">{{ $stats['activities'] }}</div><div class="label">{{ __('सामाजिक उपक्रम') }}</div></div>
        <div class="stat-card"><x-icon name="heart" class="stat-icon" /><div class="value">{{ number_format($stats['beneficiaries']) }}</div><div class="label">{{ __('लाभार्थी') }}</div></div>
        <div class="stat-card maroon"><x-icon name="megaphone" class="stat-icon" /><div class="value">{{ $stats['campaigns_open'] }}</div><div class="label">{{ __('सुरू देणगी मोहीम') }}</div></div>
        <div class="stat-card green"><x-icon name="rupee" class="stat-icon" /><div class="value">₹{{ number_format($stats['donations_paid'], 0) }}</div><div class="label">{{ __('एकूण देणग्या') }}</div></div>
        <div class="stat-card light"><x-icon name="trending-up" class="stat-icon" /><div class="value">₹{{ number_format($stats['fy_income'], 0) }}</div><div class="label">{{ __('या आर्थिक वर्षात जमा') }}</div></div>
        <div class="stat-card light"><x-icon name="trending-down" class="stat-icon" /><div class="value">₹{{ number_format($stats['fy_expense'], 0) }}</div><div class="label">{{ __('या आर्थिक वर्षात खर्च') }}</div></div>
    </div>

    <div class="card actions">
        <strong style="margin-right:.5rem;">{{ __('जलद कृती:') }}</strong>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary btn-sm"><x-icon name="bell" />{{ __('सदस्यांना सूचना पाठवा') }}</a>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-secondary btn-sm"><x-icon name="megaphone" />{{ __('देणगी लिंक तयार करा') }}</a>
        <a href="{{ route('admin.donations.create') }}" class="btn btn-secondary btn-sm"><x-icon name="receipt" />{{ __('ऑफलाइन देणगी') }}</a>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-secondary btn-sm"><x-icon name="sprout" />{{ __('उपक्रम नोंदवा') }}</a>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-secondary btn-sm"><x-icon name="wallet" />{{ __('खर्च नोंदवा') }}</a>
    </div>

    <h3>{{ __('ऑनलाइन नोंदणी अर्ज') }}</h3>
    <div class="stat-grid">
        <div class="stat-card"><x-icon name="file-text" class="stat-icon" />
            <div class="value">{{ $stats['total'] }}</div>
            <div class="label">{{ __('एकूण अर्ज') }}</div>
        </div>
        <div class="stat-card"><x-icon name="users" class="stat-icon" />
            <div class="value">{{ $stats['life_membership'] }}</div>
            <div class="label">{{ __('आजीव सदस्यत्व') }}</div>
        </div>
        <div class="stat-card"><x-icon name="heart" class="stat-icon" />
            <div class="value">{{ $stats['donation'] }}</div>
            <div class="label">{{ __('देणगी नोंदणी') }}</div>
        </div>
        <div class="stat-card"><x-icon name="rupee" class="stat-icon" />
            <div class="value">₹{{ number_format($stats['amount_collected'], 0) }}</div>
            <div class="label">{{ __('जमा रक्कम (Paid)') }}</div>
        </div>
        <div class="stat-card"><x-icon name="check" class="stat-icon" />
            <div class="value">{{ $stats['paid'] }} / {{ $stats['pending_payment'] }}</div>
            <div class="label">Paid / Payment Pending</div>
        </div>
        <div class="stat-card"><x-icon name="clock" class="stat-icon" />
            <div class="value">{{ $stats['pending_review'] }}</div>
            <div class="label">{{ __('पुनरावलोकन प्रलंबित') }}</div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ __('अलीकडील अर्ज') }}</h3>
        <table>
            <thead>
                <tr>
                    <th>{{ __('अर्ज क्र.') }}</th>
                    <th>{{ __('नाव') }}</th>
                    <th>{{ __('प्रकार') }}</th>
                    <th>{{ __('रक्कम') }}</th>
                    <th>{{ __('पेमेंट') }}</th>
                    <th>{{ __('स्थिती') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recent as $app)
                    <tr>
                        <td>{{ $app->application_number }}</td>
                        <td>{{ $app->full_name }}</td>
                        <td>{{ $app->registration_type === 'life_membership' ? __('आजीव सदस्यत्व') : __('देणगी') }}</td>
                        <td>₹{{ number_format($app->amount, 0) }}</td>
                        <td><span class="badge badge-{{ $app->payment_status }}">{{ $app->payment_status }}</span></td>
                        <td><span class="badge badge-{{ $app->status }}">{{ $app->status }}</span></td>
                        <td><a href="{{ route('admin.registrations.show', $app) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" />{{ __('पहा') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">{{ __('अद्याप कोणतेही अर्ज नाहीत.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="two-col">
        <div class="card">
            <h3 style="margin-top:0;">{{ __('अलीकडील देणग्या') }}</h3>
            <table>
                @forelse ($recentDonations as $d)
                    <tr><td>{{ $d->donor_name }}<div class="muted">{{ $d->campaign?->title ?? __('सर्वसाधारण') }}</div></td><td class="amount-in text-right">₹{{ number_format($d->amount) }}</td><td class="muted">{{ optional($d->paid_at)->format('d-M') }}</td></tr>
                @empty
                    <tr><td>{{ __('अद्याप देणगी नाही.') }}</td></tr>
                @endforelse
            </table>
        </div>
        <div class="card">
            <h3 style="margin-top:0;">{{ __('नियोजित / चालू उपक्रम') }}</h3>
            <table>
                @forelse ($upcoming as $a)
                    <tr><td><a href="{{ route('admin.activities.edit', $a) }}">{{ $a->title }}</a><div class="muted">{{ optional($a->activity_date)->format('d-M-Y') }} · {{ $a->location }}</div></td></tr>
                @empty
                    <tr><td>{{ __('नियोजित उपक्रम नाहीत.') }}</td></tr>
                @endforelse
            </table>
        </div>
    </div>
@endsection
