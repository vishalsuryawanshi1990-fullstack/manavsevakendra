<!DOCTYPE html>
<html lang="mr">
<body style="margin:0;background:#fbf5e6;font-family:'Noto Sans Devanagari','Segoe UI',sans-serif;color:#0a1c42;">
    <div style="max-width:560px;margin:24px auto;background:#fff;border:1px solid #f0d98d;border-radius:14px;overflow:hidden;">
        <div style="background:#081533;color:#fbf5e6;padding:16px 22px;font-weight:700;">मानव सेवा केंद्र</div>
        <div style="padding:22px;line-height:1.6;font-size:15px;">
            <h2 style="margin:0 0 12px;font-size:18px;">{{ $mailSubject }}</h2>
            {!! nl2br(e($body)) !!}
            @if ($link)
                <p style="margin-top:20px;"><a href="{{ $link }}" style="background:#7a1e1a;color:#fff;padding:10px 18px;border-radius:999px;text-decoration:none;font-weight:700;">अधिक माहिती</a></p>
            @endif
        </div>
        <div style="padding:12px 22px;font-size:12px;color:#64748b;border-top:1px solid #eaf1fb;">"मानव सेवा हीच ईश्वर सेवा"</div>
    </div>
</body>
</html>
