<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin') {{ __('— मानव सेवा केंद्र') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admin.css') }}" />
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <h1>{{ __('मानव सेवा केंद्र') }}</h1>
            <p class="tagline">Admin Panel</p>
            @include('admin.partials.locale-switch')
            <nav class="admin-nav">
                @php
                    $nav = [
                        ['admin.dashboard', 'admin.dashboard', __('डॅशबोर्ड')],
                        __('सदस्य व संस्था'),
                        ['admin.registrations.index', 'admin.registrations.*', __('ऑनलाइन नोंदणी अर्ज')],
                        ['admin.members.index', 'admin.members.*', __('सदस्य यादी')],
                        ['admin.body.index', 'admin.body.*', __('कार्यकारी मंडळ')],
                        ['admin.activities.index', 'admin.activities.*', __('सामाजिक कार्य')],
                        __('देणगी व हिशेब'),
                        ['admin.campaigns.index', 'admin.campaigns.*', __('देणगी मोहीम / लिंक')],
                        ['admin.donations.index', 'admin.donations.*', __('देणग्या व पावत्या')],
                        ['admin.transactions.index', 'admin.transactions.*', __('जमा-खर्च हिशेब')],
                        __('संपर्क'),
                        ['admin.notices.index', 'admin.notices.*', __('सूचना / नोटिफिकेशन')],
                        ['admin.social.index', 'admin.social.*', __('सोशल मीडिया लिंक')],
                        __('वेबसाईट व प्रणाली'),
                        ['admin.cms.index', 'admin.cms.*', __('वेबसाईट CMS')],
                        ['admin.settings.edit', 'admin.settings.*', __('सेटिंग्स व पेमेंट')],
                        ['admin.users.index', 'admin.users.*', __('Admin वापरकर्ते')],
                    ];
                @endphp
                @foreach ($nav as $item)
                    @if (is_string($item))
                        <div class="nav-heading">{{ $item }}</div>
                    @else
                        <a href="{{ route($item[0]) }}" class="{{ request()->routeIs($item[1]) ? 'active' : '' }}">{{ $item[2] }}</a>
                    @endif
                @endforeach
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top:2rem;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm" style="width:100%; background:transparent; border-color:rgba(255,255,255,.3); color:#fff;">{{ __('लॉगआऊट') }}</button>
            </form>
        </aside>
        <main class="admin-main">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
