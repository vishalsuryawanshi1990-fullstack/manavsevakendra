@extends('admin.layout')

@section('title', 'सूचना')

@section('content')
    <div class="admin-topbar">
        <h2>सूचना / सदस्य नोटिफिकेशन</h2>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary btn-sm">+ नवीन सूचना पाठवा</a>
    </div>

    <div class="card">
        <table>
            <thead><tr><th>दिनांक</th><th>शीर्षक</th><th>कोणाला</th><th>ई-मेल</th><th>वेबसाईट</th><th></th></tr></thead>
            <tbody>
                @forelse ($notices as $n)
                    <tr>
                        <td>{{ $n->created_at->format('d-M-Y H:i') }}</td>
                        <td>{{ $n->title }}</td>
                        <td>{{ \App\Models\Notice::AUDIENCES[$n->audience] ?? $n->audience }}</td>
                        <td>@if ($n->send_email){{ $n->email_sent_count }} ✓ @if ($n->email_failed_count)<span class="amount-out">· {{ $n->email_failed_count }} ✗</span>@endif @else — @endif</td>
                        <td>{{ $n->show_on_website ? '✓' : '—' }}</td>
                        <td><a href="{{ route('admin.notices.show', $n) }}" class="btn btn-secondary btn-sm">पहा / WhatsApp</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">अद्याप सूचना पाठवलेली नाही.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $notices->links() }}</div>
    </div>
@endsection
