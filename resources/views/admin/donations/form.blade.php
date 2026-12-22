@extends('admin.layout')

@section('title', __('ऑफलाइन देणगी नोंद'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('ऑफलाइन देणगी नोंद (रोख / धनादेश / बँक / UPI)') }}</h2>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" action="{{ route('admin.donations.store') }}">
        @csrf
        <div class="card">
            <div class="form-grid">
                <div class="field"><label>{{ __('देणगीदाराचे नाव *') }}</label><input type="text" name="donor_name" value="{{ old('donor_name') }}" required /></div>
                <div class="field"><label>{{ __('रक्कम (₹) *') }}</label><input type="number" min="1" step="0.01" name="amount" value="{{ old('amount') }}" required /></div>
                <div class="field"><label>{{ __('पद्धत *') }}</label>
                    <select name="mode">
                        @foreach (['cash', 'cheque', 'bank', 'upi'] as $m)
                            <option value="{{ $m }}" @selected(old('mode', $donation->mode) === $m)>{{ __(\App\Models\Donation::MODES[$m]) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('प्राप्त दिनांक') }}</label><input type="date" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('मोहीम') }}</label>
                    <select name="donation_campaign_id">
                        <option value="">{{ __('सर्वसाधारण देणगी') }}</option>
                        @foreach ($campaigns as $c)
                            <option value="{{ $c->id }}" @selected((string) old('donation_campaign_id', $donation->donation_campaign_id) === (string) $c->id)>{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('सदस्य असल्यास') }}</label>
                    <select name="member_id">
                        <option value="">—</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}" @selected((string) old('member_id') === (string) $m->id)>{{ $m->full_name }} ({{ $m->member_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('मोबाईल') }}</label><input type="text" name="mobile" value="{{ old('mobile') }}" /></div>
                <div class="field"><label>{{ __('ई-मेल') }}</label><input type="email" name="email" value="{{ old('email') }}" /></div>
                <div class="field"><label>{{ __('PAN (80G साठी)') }}</label><input type="text" name="pan_number" maxlength="10" value="{{ old('pan_number') }}" /></div>
                <div class="field span-2"><label>{{ __('पत्ता') }}</label><textarea name="address" rows="2">{{ old('address') }}</textarea></div>
                <div class="field span-2"><label>{{ __('टीप (धनादेश क्र., बँक संदर्भ इ.)') }}</label><input type="text" name="message" value="{{ old('message') }}" /></div>
            </div>
            <p class="hint">{{ __('जतन केल्यावर पावती क्रमांक आपोआप दिला जाईल व जमा-खर्च हिशेबात "देणगी" म्हणून नोंद होईल.') }}</p>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('जतन करा व पावती तयार करा') }}</button>
    </form>
@endsection
