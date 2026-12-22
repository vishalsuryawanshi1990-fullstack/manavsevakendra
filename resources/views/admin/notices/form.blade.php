@extends('admin.layout')

@section('title', __('नवीन सूचना'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('नवीन सूचना पाठवा') }}</h2>
        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" action="{{ route('admin.notices.store') }}" onsubmit="return document.getElementById('send_email').checked ? confirm('{{ __('निवडलेल्या सर्व सदस्यांना आत्ता ई-मेल जाईल. पुढे जायचे?') }}') : true;">
        @csrf
        <div class="card">
            <div class="field"><label>{{ __('शीर्षक *') }}</label><input type="text" name="title" value="{{ old('title') }}" required placeholder="{{ __('उदा. वार्षिक सर्वसाधारण सभा — २६ जानेवारी') }}" /></div>
            <div class="field"><label>{{ __('संदेश *') }}</label><textarea name="body" rows="8" required>{{ old('body') }}</textarea></div>
            <div class="field"><label>{{ __('लिंक (ऐच्छिक — उदा. देणगी मोहीम, Google Meet, फॉर्म)') }}</label><input type="url" name="link" value="{{ old('link') }}" /></div>
            <div class="field"><label>{{ __('कोणाला *') }}</label>
                <select name="audience">
                    @foreach (\App\Models\Notice::AUDIENCES as $k => $v)
                        <option value="{{ $k }}" @selected(old('audience', $notice->audience) === $k)>{{ __($v) }} @if ($k !== 'public_only')({{ $audienceCounts[$k] }})@endif</option>
                    @endforeach
                </select>
            </div>
            <label class="check"><input type="checkbox" id="send_email" name="send_email" value="1" @checked(old('send_email', $notice->send_email)) /> {{ __('निवडलेल्या सदस्यांना ई-मेल पाठवा') }}</label>
            <label class="check"><input type="checkbox" name="show_on_website" value="1" @checked(old('show_on_website', $notice->show_on_website)) /> {{ __('वेबसाईट सूचना फलकावर दाखवा') }}</label>
            <p class="hint">{{ __('जतन केल्यानंतर पुढील पानावर प्रत्येक सदस्यासाठी एक-क्लिक WhatsApp संदेश लिंक मिळेल.') }}</p>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="send" />{{ __('प्रसिद्ध करा') }}</button>
    </form>
@endsection
