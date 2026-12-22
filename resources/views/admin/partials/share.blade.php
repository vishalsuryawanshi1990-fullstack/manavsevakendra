{{-- Share a public URL: copy box + one-click social share buttons + QR code. Params: $url, $text --}}
@php($enc = rawurlencode($url))
@php($encText = rawurlencode($text))
<div class="share-box">
    <input type="text" readonly value="{{ $url }}" id="share-{{ md5($url) }}" onclick="this.select()" />
    <button type="button" class="btn btn-secondary btn-sm" onclick="navigator.clipboard.writeText(document.getElementById('share-{{ md5($url) }}').value); this.textContent='{{ __('कॉपी झाले ✓') }}'"><x-icon name="copy" />{{ __('लिंक कॉपी') }}</button>
</div>
<div class="share-buttons">
    <a class="sh-whatsapp" target="_blank" rel="noopener" href="https://wa.me/?text={{ $encText }}%0A{{ $enc }}">WhatsApp</a>
    <a class="sh-facebook" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $enc }}">Facebook</a>
    <a class="sh-x" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ $enc }}&text={{ $encText }}">X</a>
    <a class="sh-telegram" target="_blank" rel="noopener" href="https://t.me/share/url?url={{ $enc }}&text={{ $encText }}">Telegram</a>
    <a class="sh-linkedin" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $enc }}">LinkedIn</a>
    <a class="sh-email" href="mailto:?subject={{ $encText }}&body={{ $encText }}%0A{{ $enc }}">{{ __('ई-मेल') }}</a>
</div>
