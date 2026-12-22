@extends('admin.layout')

@section('title', $activity->exists ? 'उपक्रम संपादन' : 'नवीन उपक्रम')

@section('content')
    <div class="admin-topbar">
        <h2>{{ $activity->exists ? 'उपक्रम संपादन' : 'नवीन सामाजिक उपक्रम' }}</h2>
        <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary btn-sm">&larr; परत</a>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store') }}">
        @csrf
        @if ($activity->exists) @method('PUT') @endif
        <div class="card">
            <div class="form-grid">
                <div class="field span-2"><label>शीर्षक *</label><input type="text" name="title" value="{{ old('title', $activity->title) }}" required /></div>
                <div class="field"><label>वर्ग</label>
                    <input type="text" name="category" list="cats" value="{{ old('category', $activity->category) }}" />
                    <datalist id="cats">@foreach (\App\Models\Activity::CATEGORIES as $c)<option value="{{ $c }}">@endforeach</datalist>
                </div>
                <div class="field"><label>दिनांक</label><input type="date" name="activity_date" value="{{ old('activity_date', optional($activity->activity_date)->format('Y-m-d')) }}" /></div>
                <div class="field"><label>ठिकाण</label><input type="text" name="location" value="{{ old('location', $activity->location) }}" /></div>
                <div class="field"><label>स्थिती</label>
                    <select name="status">
                        @foreach (\App\Models\Activity::STATUSES as $k => $v)
                            <option value="{{ $k }}" @selected(old('status', $activity->status) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>लाभार्थी संख्या</label><input type="number" min="0" name="beneficiaries" value="{{ old('beneficiaries', $activity->beneficiaries ?? 0) }}" /></div>
                <div class="field"><label>स्वयंसेवक संख्या</label><input type="number" min="0" name="volunteers" value="{{ old('volunteers', $activity->volunteers ?? 0) }}" /></div>
                <div class="field"><label>एकूण खर्च (₹)</label><input type="number" min="0" step="0.01" name="expense" value="{{ old('expense', $activity->expense ?? 0) }}" />
                    <p class="hint">माहितीसाठी. हिशेबात नोंदवण्यासाठी यादीतील "+ खर्च" वापरा.</p></div>
                <div class="field"><label>मुख्य फोटो</label><input type="file" name="cover" accept="image/*" />
                    @if ($activity->cover_path)<img class="cover-thumb" src="{{ asset('storage/'.$activity->cover_path) }}" alt="" />@endif</div>
                <div class="field span-2"><label>थोडक्यात (वेबसाईट कार्डसाठी)</label><input type="text" name="summary" maxlength="500" value="{{ old('summary', $activity->summary) }}" /></div>
                <div class="field span-2"><label>सविस्तर वर्णन</label><textarea name="description" rows="8">{{ old('description', $activity->description) }}</textarea></div>
            </div>
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $activity->is_published)) /> वेबसाईटवर प्रकाशित करा</label>
        </div>
        <button type="submit" class="btn btn-primary">जतन करा</button>
    </form>

    @if ($activity->exists)
        <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" style="margin-top:1rem;" onsubmit="return confirm('हा उपक्रम हटवायचा?');">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">हटवा</button>
        </form>
    @endif
@endsection
