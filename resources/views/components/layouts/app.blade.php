<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $site->site_name }}</title>
    <meta name="description" content="{{ $description ?? $site->meta_description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? $site->site_name }}">
    <meta property="og:description" content="{{ $description ?? $site->meta_description }}">
    <meta property="og:image" content="{{ $ogImage ?? $site->hero_image_url }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="yandex-verification" content="e542877134ddba95">
    <meta name="google-site-verification" content="XTEITQiJ-HPaTbMPzirETCp-iahQktdxY5tyIqpEdTk">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap&subset=cyrillic" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BeautySalon',
        'name' => $site->site_name,
        'telephone' => $site->phone,
        'url' => url('/'),
        'image' => $site->hero_image_url,
        'sameAs' => array_values(array_filter([$site->telegram, $site->max, $site->instagram])),
        'address' => collect($site->locations ?? [])->map(fn ($l) => [
            '@type' => 'PostalAddress', 'streetAddress' => $l['address'], 'addressLocality' => 'Москва', 'addressCountry' => 'RU',
        ])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
</head>
<body>
    @include('partials.header')

    <main>{{ $slot }}</main>

    @include('partials.footer')

    <a id="to-top" href="#" title="Наверх" aria-label="Наверх"
       class="fixed bottom-20 right-4 z-40 hidden h-11 w-11 items-center justify-center rounded-full bg-gold text-cream shadow-lg transition hover:bg-gold-dark sm:right-6 md:bottom-6">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5m-6 6 6-6 6 6"/></svg>
    </a>

    <div class="fixed inset-x-0 bottom-0 z-40 grid grid-flow-col auto-cols-fr gap-px bg-nude md:hidden">
        <a href="tel:{{ $site->phone }}" class="bg-moss py-3 text-center text-sm font-medium text-cream">Позвонить</a>
        @if ($site->telegram)
            <a href="{{ $site->telegram }}" class="bg-gold py-3 text-center text-sm font-medium text-cream">Telegram</a>
        @elseif ($site->whatsapp)
            <a href="{{ $site->whatsapp }}" class="bg-gold py-3 text-center text-sm font-medium text-cream">WhatsApp</a>
        @endif
    </div>
</body>
</html>
