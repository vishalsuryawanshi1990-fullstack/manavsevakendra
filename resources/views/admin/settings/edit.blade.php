@extends('admin.layout')

@section('title', __('सेटिंग्स व पेमेंट'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('सेटिंग्स व पेमेंट') }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h3 style="margin-top:0;">{{ __('पेमेंट पॅकेज') }}</h3>
            <div class="field">
                <label for="life_membership_amount">{{ __('आजीव सदस्यत्व शुल्क (₹) — निश्चित रक्कम') }}</label>
                <input type="number" step="1" id="life_membership_amount" name="life_membership_amount"
                    value="{{ old('life_membership_amount', $settings['life_membership_amount']->value ?? 10000) }}" required />
            </div>
            <div class="field">
                <label for="donation_suggested_amounts">{{ __('देणगीसाठी सुचवलेल्या रकमा (स्वल्पविरामाने विभागलेल्या, ₹)') }}</label>
                <input type="text" id="donation_suggested_amounts" name="donation_suggested_amounts"
                    value="{{ old('donation_suggested_amounts', $settings['donation_suggested_amounts']->value ?? '') }}" placeholder="500,1000,2100,5000,10000" />
            </div>
            <p style="font-size:.78rem; color:#64748b;">
                {{ __('Razorpay API keys .env फाईलमध्ये (RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET) सेट करा — सुरक्षिततेसाठी ते इथून बदलता येत नाहीत.') }}
            </p>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">{{ __('होमपेज मजकूर') }}</h3>
            <div class="field">
                <label for="hero_title">{{ __('Hero शीर्षक') }}</label>
                <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $settings['hero_title']->value ?? '') }}" />
            </div>
            <div class="field">
                <label for="hero_location">{{ __('Hero स्थान') }}</label>
                <input type="text" id="hero_location" name="hero_location" value="{{ old('hero_location', $settings['hero_location']->value ?? '') }}" />
            </div>
            <div class="field">
                <label for="hero_description">{{ __('Hero वर्णन') }}</label>
                <textarea id="hero_description" name="hero_description" rows="4">{{ old('hero_description', $settings['hero_description']->value ?? '') }}</textarea>
            </div>
            <div class="field">
                <label for="mission_text">{{ __('ध्येय (Mission) मजकूर') }}</label>
                <textarea id="mission_text" name="mission_text" rows="4">{{ old('mission_text', $settings['mission_text']->value ?? '') }}</textarea>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">{{ __('संस्था तपशील') }}</h3>
            <div class="field">
                <label for="address">{{ __('पत्ता') }}</label>
                <textarea id="address" name="address" rows="2">{{ old('address', filled($settings['address']->value ?? null) ? $settings['address']->value : \App\Models\Setting::DEFAULT_ADDRESS) }}</textarea>
            </div>
            <div class="field">
                <label for="reg_trust_number">{{ __('सार्वजनिक विश्वस्त संस्था नोंदणी क्र.') }}</label>
                <input type="text" id="reg_trust_number" name="reg_trust_number" value="{{ old('reg_trust_number', $settings['reg_trust_number']->value ?? '') }}" />
            </div>
            <div class="field">
                <label for="reg_society_number">{{ __('संस्था नोंदणी क्र.') }}</label>
                <input type="text" id="reg_society_number" name="reg_society_number" value="{{ old('reg_society_number', $settings['reg_society_number']->value ?? '') }}" />
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">{{ __('संपर्क, पावती व सूचना') }}</h3>
            <div class="form-grid">
                <div class="field">
                    <label for="org_phone">{{ __('संस्थेचा फोन') }}</label>
                    <input type="text" id="org_phone" name="org_phone" value="{{ old('org_phone', $settings['org_phone']->value ?? '') }}" />
                </div>
                <div class="field">
                    <label for="org_email">{{ __('संस्थेचा ई-मेल') }}</label>
                    <input type="email" id="org_email" name="org_email" value="{{ old('org_email', $settings['org_email']->value ?? '') }}" />
                </div>
                <div class="field">
                    <label for="pan_80g">{{ __('PAN / 80G नोंदणी (देणगी पावतीवर छापले जाते)') }}</label>
                    <input type="text" id="pan_80g" name="pan_80g" value="{{ old('pan_80g', $settings['pan_80g']->value ?? '') }}" />
                </div>
                <div class="field">
                    <label for="notify_email">{{ __('नवीन अर्ज / देणगीची सूचना या ई-मेलवर पाठवा') }}</label>
                    <input type="email" id="notify_email" name="notify_email" value="{{ old('notify_email', $settings['notify_email']->value ?? '') }}" placeholder="{{ config('admin.email') }}" />
                </div>
            </div>
            <p class="hint">{{ __('ई-मेल पाठवण्यासाठी सर्व्हरच्या .env मध्ये MAIL_MAILER=smtp व MAIL_* सेटिंग्स आवश्यक आहेत.') }}</p>
        </div>

        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('सर्व सेटिंग्स जतन करा') }}</button>
    </form>
@endsection
