@extends('admin.layout')

@section('title', $member->exists ? __('सदस्य संपादन') : __('नवीन सदस्य'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ $member->exists ? $member->full_name.__(' — संपादन') : __('नवीन सदस्य') }}</h2>
        <a href="{{ $member->exists ? route('admin.members.show', $member) : route('admin.members.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div class="card">
            <h3 style="margin-top:0;">{{ __('सदस्यत्व') }}</h3>
            <div class="form-grid">
                <div class="field"><label>{{ __('सदस्य क्रमांक *') }}</label><input type="text" name="member_number" value="{{ old('member_number', $member->member_number) }}" required /></div>
                <div class="field"><label>{{ __('सदस्यत्व प्रकार *') }}</label>
                    <select name="membership_type">
                        @foreach (\App\Models\Member::TYPES as $k => $v)
                            <option value="{{ $k }}" @selected(old('membership_type', $member->membership_type) === $k)>{{ __($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('सामील दिनांक') }}</label><input type="date" name="joined_on" value="{{ old('joined_on', optional($member->joined_on)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('वैधता (वार्षिक सदस्यांसाठी)') }}</label><input type="date" name="valid_until" value="{{ old('valid_until', optional($member->valid_until)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('स्थिती') }}</label>
                    <select name="status">
                        <option value="active" @selected(old('status', $member->status) === 'active')>{{ __('सक्रिय') }}</option>
                        <option value="inactive" @selected(old('status', $member->status) === 'inactive')>{{ __('निष्क्रिय') }}</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">{{ __('वैयक्तिक व संपर्क माहिती') }}</h3>
            <div class="form-grid">
                <div class="field"><label>{{ __('पूर्ण नाव *') }}</label><input type="text" name="full_name" value="{{ old('full_name', $member->full_name) }}" required /></div>
                <div class="field"><label>{{ __('मोबाईल') }}</label><input type="text" name="mobile" value="{{ old('mobile', $member->mobile) }}" /></div>
                <div class="field"><label>{{ __('व्हॉट्सअॅप') }}</label><input type="text" name="whatsapp" value="{{ old('whatsapp', $member->whatsapp) }}" /></div>
                <div class="field"><label>{{ __('ई-मेल') }}</label><input type="email" name="email" value="{{ old('email', $member->email) }}" /></div>
                <div class="field"><label>{{ __('तालुका') }}</label><input type="text" name="taluka" value="{{ old('taluka', $member->taluka) }}" /></div>
                <div class="field"><label>{{ __('जिल्हा') }}</label><input type="text" name="district" value="{{ old('district', $member->district) }}" /></div>
                <div class="field"><label>{{ __('रक्तगट') }}</label><input type="text" name="blood_group" value="{{ old('blood_group', $member->blood_group) }}" /></div>
                <div class="field"><label>{{ __('व्यवसाय') }}</label><input type="text" name="occupation" value="{{ old('occupation', $member->occupation) }}" /></div>
                <div class="field span-2"><label>{{ __('पत्ता') }}</label><textarea name="address" rows="2">{{ old('address', $member->address) }}</textarea></div>
                <div class="field"><label>{{ __('फोटो') }}</label><input type="file" name="photo" accept="image/*" />
                    @if ($member->photo_path)<p class="hint">{{ __('सध्याचा फोटो आहे — नवीन निवडल्यास बदलेल.') }}</p>@endif
                </div>
                <div class="field span-2"><label>{{ __('नोंदी') }}</label><textarea name="notes" rows="2">{{ old('notes', $member->notes) }}</textarea></div>
            </div>
            <label class="check"><input type="checkbox" name="notify_email" value="1" @checked(old('notify_email', $member->notify_email)) /> {{ __('ई-मेल सूचना पाठवा') }}</label>
            <label class="check"><input type="checkbox" name="notify_whatsapp" value="1" @checked(old('notify_whatsapp', $member->notify_whatsapp)) /> {{ __('व्हॉट्सअॅप सूचना यादीत समाविष्ट करा') }}</label>
        </div>

        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('जतन करा') }}</button>
    </form>
@endsection
