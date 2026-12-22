@extends('admin.layout')

@section('title', __('Admin वापरकर्ते'))

@section('content')
    <div class="admin-topbar"><h2>{{ __('Admin वापरकर्ते') }}</h2></div>

    <div class="card">
        <table>
            <thead><tr><th>{{ __('नाव') }}</th><th>{{ __('ई-मेल') }}</th><th>{{ __('पासवर्ड बदला') }}</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }} @if ($u->is(auth()->user()))<span class="muted">{{ __('(आपण)') }}</span>@endif</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.password', $u) }}" class="actions">@csrf @method('PUT')
                                <input type="password" name="password" placeholder="{{ __('नवीन पासवर्ड (किमान 10)') }}" style="width:200px;" required />
                                <button class="btn btn-secondary btn-sm"><x-icon name="key" />{{ __('बदला') }}</button>
                            </form>
                        </td>
                        <td>@unless ($u->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('{{ __('यांचा admin प्रवेश काढायचा?') }}');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('प्रवेश काढा') }}</button></form>
                        @endunless</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">{{ __('नवीन admin जोडा') }}</h3>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field"><label>{{ __('नाव') }}</label><input type="text" name="name" value="{{ old('name') }}" required /></div>
                <div class="field"><label>{{ __('ई-मेल') }}</label><input type="email" name="email" value="{{ old('email') }}" required /></div>
                <div class="field"><label>{{ __('पासवर्ड (किमान 10 अक्षरे)') }}</label><input type="password" name="password" required /></div>
            </div>
            <button class="btn btn-primary"><x-icon name="plus" />{{ __('जोडा') }}</button>
        </form>
        <p class="hint">{{ __('सर्व admin ना सर्व विभागांचा पूर्ण प्रवेश असतो.') }}</p>
    </div>
@endsection
