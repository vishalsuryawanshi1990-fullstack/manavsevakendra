@extends('admin.layout')

@section('title', 'डॅशबोर्ड')

@section('content')
    <div class="admin-topbar">
        <h2>डॅशबोर्ड</h2>
    </div>

    <div class="stat-grid">
        <div class="stat-card green"><div class="value">{{ $stats['members_active'] }}</div><div class="label">सक्रिय सदस्य</div></div>
        <div class="stat-card"><div class="value">{{ $stats['body_active'] }}</div><div class="label">पदाधिकारी</div></div>
        <div class="stat-card"><div class="value">{{ $stats['activities'] }}</div><div class="label">सामाजिक उपक्रम</div></div>
        <div class="stat-card"><div class="value">{{ number_format($stats['beneficiaries']) }}</div><div class="label">लाभार्थी</div></div>
        <div class="stat-card maroon"><div class="value">{{ $stats['campaigns_open'] }}</div><div class="label">सुरू देणगी मोहीम</div></div>
        <div class="stat-card green"><div class="value">₹{{ number_format($stats['donations_paid'], 0) }}</div><div class="label">एकूण देणग्या</div></div>
        <div class="stat-card light"><div class="value">₹{{ number_format($stats['fy_income'], 0) }}</div><div class="label">या आर्थिक वर्षात जमा</div></div>
        <div class="stat-card light"><div class="value">₹{{ number_format($stats['fy_expense'], 0) }}</div><div class="label">या आर्थिक वर्षात खर्च</div></div>
    </div>

    <div class="card actions">
        <strong style="margin-right:.5rem;">जलद कृती:</strong>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary btn-sm">सदस्यांना सूचना पाठवा</a>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-secondary btn-sm">देणगी लिंक तयार करा</a>
        <a href="{{ route('admin.donations.create') }}" class="btn btn-secondary btn-sm">ऑफलाइन देणगी</a>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-secondary btn-sm">उपक्रम नोंदवा</a>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-secondary btn-sm">खर्च नोंदवा</a>
    </div>

    <h3>ऑनलाइन नोंदणी अर्ज</h3>
    <div class="stat-grid">
        <div class="stat-card">
            <div class="value">{{ $stats['total'] }}</div>
            <div class="label">एकूण अर्ज</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['life_membership'] }}</div>
            <div class="label">आजीव सदस्यत्व</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['donation'] }}</div>
            <div class="label">देणगी नोंदणी</div>
        </div>
        <div class="stat-card">
            <div class="value">₹{{ number_format($stats['amount_collected'], 0) }}</div>
            <div class="label">जमा रक्कम (Paid)</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['paid'] }} / {{ $stats['pending_payment'] }}</div>
            <div class="label">Paid / Payment Pending</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['pending_review'] }}</div>
            <div class="label">पुनरावलोकन प्रलंबित</div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">अलीकडील अर्ज</h3>
        <table>
            <thead>
                <tr>
                    <th>अर्ज क्र.</th>
                    <th>नाव</th>
                    <th>प्रकार</th>
                    <th>रक्कम</th>
                    <th>पेमेंट</th>
                    <th>स्थिती</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recent as $app)
                    <tr>
                        <td>{{ $app->application_number }}</td>
                        <td>{{ $app->full_name }}</td>
                        <td>{{ $app->registration_type === 'life_membership' ? 'आजीव सदस्यत्व' : 'देणगी' }}</td>
                        <td>₹{{ number_format($app->amount, 0) }}</td>
                        <td><span class="badge badge-{{ $app->payment_status }}">{{ $app->payment_status }}</span></td>
                        <td><span class="badge badge-{{ $app->status }}">{{ $app->status }}</span></td>
                        <td><a href="{{ route('admin.registrations.show', $app) }}" class="btn btn-secondary btn-sm">पहा</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">अद्याप कोणतेही अर्ज नाहीत.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="two-col">
        <div class="card">
            <h3 style="margin-top:0;">अलीकडील देणग्या</h3>
            <table>
                @forelse ($recentDonations as $d)
                    <tr><td>{{ $d->donor_name }}<div class="muted">{{ $d->campaign?->title ?? 'सर्वसाधारण' }}</div></td><td class="amount-in text-right">₹{{ number_format($d->amount) }}</td><td class="muted">{{ optional($d->paid_at)->format('d-M') }}</td></tr>
                @empty
                    <tr><td>अद्याप देणगी नाही.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="card">
            <h3 style="margin-top:0;">नियोजित / चालू उपक्रम</h3>
            <table>
                @forelse ($upcoming as $a)
                    <tr><td><a href="{{ route('admin.activities.edit', $a) }}">{{ $a->title }}</a><div class="muted">{{ optional($a->activity_date)->format('d-M-Y') }} · {{ $a->location }}</div></td></tr>
                @empty
                    <tr><td>नियोजित उपक्रम नाहीत.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
@endsection
