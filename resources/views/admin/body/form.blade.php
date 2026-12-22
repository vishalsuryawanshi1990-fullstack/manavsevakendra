@extends('admin.layout')

@section('title', $body->exists ? __('पदाधिकारी संपादन') : __('पदाधिकारी जोडा'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ $body->exists ? $body->name.__(' — संपादन') : __('पदाधिकारी जोडा') }}</h2>
        <a href="{{ route('admin.body.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $body->exists ? route('admin.body.update', $body) : route('admin.body.store') }}">
        @csrf
        @if ($body->exists) @method('PUT') @endif
        <div class="card">
            <div class="form-grid">
                <div class="field span-2"><label>{{ __('सदस्य यादीतून निवडा (ऐच्छिक)') }}</label>
                    <select name="member_id">
                        <option value="">{{ __('— सदस्य नसलेली व्यक्ती —') }}</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}" @selected((string) old('member_id', $body->member_id) === (string) $m->id)>{{ $m->full_name }} ({{ $m->member_number }})</option>
                        @endforeach
                    </select>
                    <p class="hint">{{ __('सदस्य निवडल्यास रिकामे नाव/मोबाईल/ई-मेल सदस्य माहितीतून भरले जातील.') }}</p>
                </div>
                <div class="field"><label>{{ __('नाव') }}</label><input type="text" name="name" value="{{ old('name', $body->name) }}" /></div>
                <div class="field"><label>{{ __('पद *') }}</label>
                    <input type="text" name="designation" list="designations" value="{{ old('designation', $body->designation) }}" required />
                    <datalist id="designations">@foreach (\App\Models\BodyMember::DESIGNATIONS as $d)<option value="{{ $d }}">{{ __($d) }}</option>@endforeach</datalist>
                </div>
                <div class="field"><label>{{ __('मंडळ *') }}</label>
                    <select name="body_type">
                        @foreach (\App\Models\BodyMember::BODY_TYPES as $k => $v)
                            <option value="{{ $k }}" @selected(old('body_type', $body->body_type) === $k)>{{ __($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('मोबाईल') }}</label><input type="text" name="mobile" value="{{ old('mobile', $body->mobile) }}" /></div>
                <div class="field"><label>{{ __('ई-मेल') }}</label><input type="email" name="email" value="{{ old('email', $body->email) }}" /></div>
                <div class="field"><label>{{ __('कार्यकाळ सुरू') }}</label><input type="date" name="term_start" value="{{ old('term_start', optional($body->term_start)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('कार्यकाळ समाप्त') }}</label><input type="date" name="term_end" value="{{ old('term_end', optional($body->term_end)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('क्रम (लहान आधी)') }}</label><input type="number" name="sort_order" value="{{ old('sort_order', $body->sort_order ?? 0) }}" /></div>
                <div class="field"><label>{{ __('फोटो') }}</label><input type="file" name="photo" accept="image/*" /></div>
                <div class="field span-2"><label>{{ __('परिचय') }}</label><textarea name="bio" rows="3">{{ old('bio', $body->bio) }}</textarea></div>
            </div>
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $body->is_active)) /> {{ __('सध्या पदावर (काढल्यास "माजी पदाधिकारी")') }}</label>
            <label class="check"><input type="checkbox" name="show_on_website" value="1" @checked(old('show_on_website', $body->show_on_website)) /> {{ __('वेबसाईटवर दाखवा') }}</label>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('जतन करा') }}</button>
    </form>

    @if ($body->exists)
        <form method="POST" action="{{ route('admin.body.destroy', $body) }}" style="margin-top:1rem;" onsubmit="return confirm('{{ __('हटवायचे?') }}');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('हटवा') }}</button>
        </form>
    @endif
@endsection
