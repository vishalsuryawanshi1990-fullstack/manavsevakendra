@extends('admin.layout')

@section('title', $notice->title)

@section('content')
    <div class="admin-topbar">
        <h2>{{ $notice->title }}</h2>
        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary btn-sm"><x-icon name="arrow-left" />{{ __('सर्व सूचना') }}</a>
    </div>

    <div class="card">
        <div class="detail-grid" style="margin-bottom:1rem;">
            <div class="item"><div class="k">{{ __('कोणाला') }}</div><div class="v">{{ __(\App\Models\Notice::AUDIENCES[$notice->audience] ?? $notice->audience) }}</div></div>
            <div class="item"><div class="k">{{ __('ई-मेल') }}</div><div class="v">{{ $notice->send_email ? $notice->email_sent_count.__(' यशस्वी · ').$notice->email_failed_count.__(' अयशस्वी') : __('पाठवला नाही') }}</div></div>
            <div class="item"><div class="k">{{ __('वेबसाईट') }}</div><div class="v">{{ $notice->show_on_website ? __('दिसते') : __('नाही') }}</div></div>
        </div>
        <div style="white-space:pre-line; background:var(--navy-50); padding:1rem; border-radius:.6rem;">{{ $notice->body }}</div>
        @if ($notice->link)<p><a href="{{ $notice->link }}" target="_blank" rel="noopener">{{ $notice->link }}</a></p>@endif
        <div class="actions" style="margin-top:1rem;">
            @if ($notice->audience !== 'public_only')
                <form method="POST" action="{{ route('admin.notices.resend', $notice) }}" class="inline" onsubmit="return confirm('{{ __('सर्वांना पुन्हा ई-मेल पाठवायचा?') }}');">@csrf<button class="btn btn-secondary btn-sm"><x-icon name="send" />{{ __('ई-मेल पुन्हा पाठवा') }}</button></form>
            @endif
            <a class="btn btn-secondary btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($text) }}"><x-icon name="message" />{{ __('WhatsApp ग्रुपवर शेअर') }}</a>
            <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" class="inline" onsubmit="return confirm('{{ __('सूचना हटवायची?') }}');">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><x-icon name="trash" />{{ __('हटवा') }}</button></form>
        </div>
    </div>

    @if ($recipients->isNotEmpty())
        <div class="card">
            <h3 style="margin-top:0;">{{ __('WhatsApp वर वैयक्तिक पाठवा (') }}{{ $recipients->count() }})</h3>
            <p class="hint" style="margin-bottom:.75rem;">{{ __('प्रत्येक बटण WhatsApp मध्ये संदेश तयार करून उघडते — फक्त "Send" दाबा. पाठवलेले बटण फिकट होते.') }}</p>
            <table>
                <thead><tr><th>{{ __('नाव') }}</th><th>{{ __('नंबर') }}</th><th></th></tr></thead>
                <tbody>
                    @foreach ($recipients as $r)
                        <tr>
                            <td>{{ $r['name'] }}</td>
                            <td>+{{ $r['whatsapp'] }}</td>
                            <td><a class="btn btn-sm sh-whatsapp" style="color:#fff;" target="_blank" rel="noopener" href="{{ $r['wa_link'] }}" onclick="this.style.opacity=.45"><x-icon name="message" />{{ __('WhatsApp पाठवा') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
