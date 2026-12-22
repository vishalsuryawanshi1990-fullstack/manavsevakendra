@extends('admin.layout')

@section('title', $notice->title)

@section('content')
    <div class="admin-topbar">
        <h2>{{ $notice->title }}</h2>
        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary btn-sm">&larr; सर्व सूचना</a>
    </div>

    <div class="card">
        <div class="detail-grid" style="margin-bottom:1rem;">
            <div class="item"><div class="k">कोणाला</div><div class="v">{{ \App\Models\Notice::AUDIENCES[$notice->audience] ?? $notice->audience }}</div></div>
            <div class="item"><div class="k">ई-मेल</div><div class="v">{{ $notice->send_email ? $notice->email_sent_count.' यशस्वी · '.$notice->email_failed_count.' अयशस्वी' : 'पाठवला नाही' }}</div></div>
            <div class="item"><div class="k">वेबसाईट</div><div class="v">{{ $notice->show_on_website ? 'दिसते' : 'नाही' }}</div></div>
        </div>
        <div style="white-space:pre-line; background:var(--navy-50); padding:1rem; border-radius:.6rem;">{{ $notice->body }}</div>
        @if ($notice->link)<p><a href="{{ $notice->link }}" target="_blank" rel="noopener">{{ $notice->link }}</a></p>@endif
        <div class="actions" style="margin-top:1rem;">
            @if ($notice->audience !== 'public_only')
                <form method="POST" action="{{ route('admin.notices.resend', $notice) }}" class="inline" onsubmit="return confirm('सर्वांना पुन्हा ई-मेल पाठवायचा?');">@csrf<button class="btn btn-secondary btn-sm">ई-मेल पुन्हा पाठवा</button></form>
            @endif
            <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($text) }}">WhatsApp ग्रुपवर शेअर</a>
            <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" class="inline" onsubmit="return confirm('सूचना हटवायची?');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">हटवा</button></form>
        </div>
    </div>

    @if ($recipients->isNotEmpty())
        <div class="card">
            <h3 style="margin-top:0;">WhatsApp वर वैयक्तिक पाठवा ({{ $recipients->count() }})</h3>
            <p class="hint" style="margin-bottom:.75rem;">प्रत्येक बटण WhatsApp मध्ये संदेश तयार करून उघडते — फक्त "Send" दाबा. पाठवलेले बटण फिकट होते.</p>
            <table>
                <thead><tr><th>नाव</th><th>नंबर</th><th></th></tr></thead>
                <tbody>
                    @foreach ($recipients as $r)
                        <tr>
                            <td>{{ $r['name'] }}</td>
                            <td>+{{ $r['whatsapp'] }}</td>
                            <td><a class="btn btn-sm sh-whatsapp" style="color:#fff;" target="_blank" rel="noopener" href="{{ $r['wa_link'] }}" onclick="this.style.opacity=.45">WhatsApp पाठवा</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
