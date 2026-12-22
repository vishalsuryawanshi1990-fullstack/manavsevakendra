@extends('admin.layout')

@section('title', $campaign->exists ? __('मोहीम संपादन') : __('नवीन मोहीम'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ $campaign->exists ? __('मोहीम संपादन') : __('नवीन देणगी मोहीम') }}</h2>
        <a href="{{ $campaign->exists ? route('admin.campaigns.show', $campaign) : route('admin.campaigns.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('परत') }}</a>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $campaign->exists ? route('admin.campaigns.update', $campaign) : route('admin.campaigns.store') }}">
        @csrf
        @if ($campaign->exists) @method('PUT') @endif
        <div class="card">
            <div class="form-grid">
                <div class="field span-2"><label>{{ __('मोहिमेचे नाव *') }}</label><input type="text" name="title" value="{{ old('title', $campaign->title) }}" required /></div>
                <div class="field"><label>{{ __('लिंकमधील नाव (इंग्रजी, ऐच्छिक)') }}</label><input type="text" name="slug" value="{{ old('slug', $campaign->slug) }}" placeholder="school-kits-2027" />
                    <p class="hint">{{ url('donate') }}/<strong>{{ $campaign->slug ?: 'school-kits-2027' }}</strong></p></div>
                <div class="field"><label>{{ __('उद्दिष्ट रक्कम (₹)') }}</label><input type="number" min="1" name="goal_amount" value="{{ old('goal_amount', $campaign->goal_amount) }}" /></div>
                <div class="field"><label>{{ __('किमान देणगी (₹)') }}</label><input type="number" min="1" name="min_amount" value="{{ old('min_amount', $campaign->min_amount) }}" /></div>
                <div class="field"><label>{{ __('सुचवलेल्या रकमा') }}</label><input type="text" name="suggested_amounts" value="{{ old('suggested_amounts', $campaign->suggested_amounts) }}" placeholder="501,1100,2100,5100" />
                    <p class="hint">{{ __('रिकामे ठेवल्यास सेटिंग्समधील रकमा वापरल्या जातील.') }}</p></div>
                <div class="field"><label>{{ __('शेवटची तारीख') }}</label><input type="date" name="ends_on" value="{{ old('ends_on', optional($campaign->ends_on)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>{{ __('फोटो / बॅनर') }}</label><input type="file" name="cover" accept="image/*" /></div>
                <div class="field span-2"><label>{{ __('वर्णन (देणगी पेजवर दिसेल)') }}</label><textarea name="description" rows="6">{{ old('description', $campaign->description) }}</textarea></div>
            </div>
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $campaign->is_active)) /> {{ __('मोहीम सुरू (देणग्या स्वीकारा)') }}</label>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="save" />{{ __('जतन करा') }}</button>
    </form>

    @if ($campaign->exists)
        <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}" style="margin-top:1rem;" onsubmit="return confirm('{{ __('ही मोहीम हटवायची?') }}');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('हटवा') }}</button>
        </form>
    @endif
@endsection
