@extends('admin.layout')

@section('title', __('सदस्य यादी'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('सदस्य यादी') }} <span class="muted">({{ $counts['active'] }} {{ __('सक्रिय ·') }} {{ $counts['inactive'] }} {{ __('निष्क्रिय)') }}</span></h2>
        <div class="actions">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-secondary btn-sm"><x-icon name="download" />CSV / Excel</a>
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('नवीन सदस्य') }}</a>
        </div>
    </div>

    <form method="GET" class="filters card">
        <input type="text" name="q" placeholder="{{ __('नाव / सदस्य क्र. / मोबाईल / जिल्हा') }}" value="{{ $filters['q'] ?? '' }}" />
        <select name="type">
            <option value="">{{ __('सर्व प्रकार') }}</option>
            @foreach (\App\Models\Member::TYPES as $k => $v)
                <option value="{{ $k }}" @selected(($filters['type'] ?? '') === $k)>{{ __($v) }}</option>
            @endforeach
        </select>
        <select name="status">
            <option value="">{{ __('सर्व स्थिती') }}</option>
            <option value="active" @selected(($filters['status'] ?? '') === 'active')>{{ __('सक्रिय') }}</option>
            <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>{{ __('निष्क्रिय') }}</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><x-icon name="filter" />{{ __('फिल्टर करा') }}</button>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary btn-sm"><x-icon name="reset" />{{ __('रीसेट') }}</a>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr><th></th><th>{{ __('सदस्य क्र.') }}</th><th>{{ __('नाव') }}</th><th>{{ __('प्रकार') }}</th><th>{{ __('मोबाईल') }}</th><th>{{ __('जिल्हा') }}</th><th>{{ __('सामील') }}</th><th>{{ __('स्थिती') }}</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($members as $m)
                    <tr>
                        <td>@if ($m->photo_path)<img class="thumb" src="{{ asset('storage/'.$m->photo_path) }}" alt="" />@endif</td>
                        <td>{{ $m->member_number }}</td>
                        <td>{{ $m->full_name }}</td>
                        <td>{{ $m->typeLabel() }}</td>
                        <td>{{ $m->mobile }}</td>
                        <td>{{ $m->district }}</td>
                        <td>{{ optional($m->joined_on)->format('d-M-Y') }}</td>
                        <td><span class="badge badge-{{ $m->status }}">{{ $m->status === 'active' ? __('सक्रिय') : __('निष्क्रिय') }}</span></td>
                        <td><a href="{{ route('admin.members.show', $m) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" />{{ __('पहा') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9">{{ __('अद्याप सदस्य नाहीत. ऑनलाइन अर्ज "Approved" केल्यावर सदस्य आपोआप इथे जोडले जातात.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $members->links() }}</div>
    </div>
@endsection
