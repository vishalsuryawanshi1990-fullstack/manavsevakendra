@extends('admin.layout')

@section('title', __('सूचना'))

@section('content')
    <div class="admin-topbar">
        <h2>{{ __('सूचना / सदस्य नोटिफिकेशन') }}</h2>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" />{{ __('नवीन सूचना पाठवा') }}</a>
    </div>

    <div class="card">
        <table>
            <thead><tr><th>{{ __('दिनांक') }}</th><th>{{ __('शीर्षक') }}</th><th>{{ __('कोणाला') }}</th><th>{{ __('ई-मेल') }}</th><th>{{ __('वेबसाईट') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($notices as $n)
                    <tr>
                        <td>{{ $n->created_at->format('d-M-Y H:i') }}</td>
                        <td>{{ $n->title }}</td>
                        <td>{{ __(\App\Models\Notice::AUDIENCES[$n->audience] ?? $n->audience) }}</td>
                        <td>@if ($n->send_email){{ $n->email_sent_count }} ✓ @if ($n->email_failed_count)<span class="amount-out">· {{ $n->email_failed_count }} ✗</span>@endif @else — @endif</td>
                        <td>{{ $n->show_on_website ? '✓' : '—' }}</td>
                        <td><a href="{{ route('admin.notices.show', $n) }}" class="btn btn-secondary btn-sm"><x-icon name="eye" />{{ __('पहा / WhatsApp') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">{{ __('अद्याप सूचना पाठवलेली नाही.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $notices->links() }}</div>
    </div>
@endsection
