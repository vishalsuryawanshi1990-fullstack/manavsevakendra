<div class="locale-switch" role="group" aria-label="Language">
    @foreach (\App\Http\Middleware\SetAdminLocale::LOCALES as $code => $name)
        <a href="{{ route('admin.locale', $code) }}" class="{{ app()->getLocale() === $code ? 'on' : '' }}" lang="{{ $code }}">{{ $name }}</a>
    @endforeach
</div>
