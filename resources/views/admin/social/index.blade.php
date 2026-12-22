@extends('admin.layout')

@section('title', __('सोशल मीडिया'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('सोशल मीडिया लिंक') }}</h2>
    </div>

    <div class="card">
        <table>
            <thead><tr><th>{{ __('क्रम') }}</th><th>{{ __('प्लॅटफॉर्म') }}</th><th>{{ __('नाव') }}</th><th>{{ __('लिंक') }}</th><th>{{ __('स्थिती') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($links as $l)
                    <tr>
                        <td>{{ $l->sort_order }}</td>
                        <td><span class="share-buttons" style="margin:0;"><span class="sh-{{ $l->platform }}" style="padding:.25rem .7rem; border-radius:999px; color:#fff; background:{{ in_array($l->platform, ['whatsapp','facebook','x','telegram','linkedin']) ? '' : 'var(--navy-700)' }}">{{ \App\Models\SocialLink::PLATFORMS[$l->platform] ?? $l->platform }}</span></span></td>
                        <td>{{ $l->label }}</td>
                        <td><a href="{{ $l->url }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($l->url, 45) }}</a></td>
                        <td><span class="badge badge-{{ $l->is_active ? 'active' : 'inactive' }}">{{ $l->is_active ? __('दिसते') : __('लपवले') }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.social.index', ['edit' => $l->id]) }}" class="btn btn-secondary btn-sm">{{ __('संपादन') }}</a>
                            <form method="POST" action="{{ route('admin.social.destroy', $l) }}" class="inline" onsubmit="return confirm('{{ __('हटवायची?') }}');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('हटवा') }}</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">{{ __('अद्याप लिंक नाहीत.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <p class="hint">{{ __('वेबसाईट फूटर / देणगी पेजवर या लिंक दिसतात. API:') }} <code>/api/social-links</code></p>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ $editing ? __('लिंक संपादन') : __('नवीन लिंक जोडा') }}</h3>
        <form method="POST" action="{{ $editing ? route('admin.social.update', $editing) : route('admin.social.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="form-grid">
                <div class="field"><label>{{ __('प्लॅटफॉर्म') }}</label>
                    <select name="platform">
                        @foreach (\App\Models\SocialLink::PLATFORMS as $k => $v)
                            <option value="{{ $k }}" @selected(old('platform', $editing?->platform) === $k)>{{ __($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('नाव') }}</label><input type="text" name="label" value="{{ old('label', $editing?->label) }}" placeholder="{{ __('उदा. Facebook पेज') }}" required /></div>
                <div class="field span-2"><label>{{ __('लिंक (URL)') }}</label><input type="url" name="url" value="{{ old('url', $editing?->url) }}" placeholder="https://" required />
                    <p class="hint">{{ __('WhatsApp ग्रुप/चॅनलसाठी invite लिंक, किंवा https://wa.me/91XXXXXXXXXX') }}</p></div>
                <div class="field"><label>{{ __('क्रम') }}</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order', $editing?->sort_order ?? 0) }}" /></div>
            </div>
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true)) /> {{ __('वेबसाईटवर दाखवा') }}</label>
            <div class="actions">
                <button type="submit" class="btn btn-primary">{{ $editing ? __('अद्ययावत करा') : __('जोडा') }}</button>
                @if ($editing)<a href="{{ route('admin.social.index') }}" class="btn btn-secondary">{{ __('रद्द') }}</a>@endif
            </div>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ __('कोणतीही लिंक शेअर करा') }}</h3>
        <p class="hint" style="margin-bottom:.75rem;">{{ __('वेबसाईटचे कोणतेही पान, बातमी किंवा फॉर्म एका क्लिकमध्ये सोशल मीडियावर पाठवा.') }}</p>
        <form method="GET" class="filters" style="margin-bottom:.5rem;">
            <input type="url" name="share" value="{{ request('share') }}" placeholder="https://..." style="flex:1;" />
            <input type="text" name="share_text" value="{{ request('share_text') }}" placeholder="{{ __('संदेश') }}" style="flex:1;" />
            <button class="btn btn-primary btn-sm">{{ __('शेअर बटणे तयार करा') }}</button>
        </form>
        @if (request('share') && filter_var(request('share'), FILTER_VALIDATE_URL))
            @include('admin.partials.share', ['url' => request('share'), 'text' => request('share_text') ?: __('मानव सेवा केंद्र')])
        @endif
    </div>
@endsection
