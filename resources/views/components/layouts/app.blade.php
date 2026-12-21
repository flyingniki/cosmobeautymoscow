<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('site.name') }}</title>
    <meta name="description" content="{{ $description ?? 'Косметолог в Москве: инъекционные процедуры, пилинги, чистки, лазер. Бесплатная консультация.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? config('site.name') }}">
    <meta property="og:description" content="{{ $description ?? '' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/main/main_photo.jpg') }}">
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
        'name' => config('site.name'),
        'telephone' => config('site.phone'),
        'url' => url('/'),
        'image' => asset('images/main/main_photo.jpg'),
        'sameAs' => [config('site.instagram')],
        'address' => collect(config('site.locations'))->map(fn ($l) => [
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
       class="fixed bottom-6 right-6 z-40 hidden h-11 w-11 items-center justify-center rounded-full bg-gold text-cream shadow-lg transition hover:bg-gold-dark md:flex">&uarr;</a>

    <div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-px bg-nude md:hidden">
        <a href="tel:{{ config('site.phone') }}" class="bg-moss py-3 text-center text-sm font-medium text-cream">Позвонить</a>
        <a href="{{ config('site.whatsapp') }}" class="bg-gold py-3 text-center text-sm font-medium text-cream">WhatsApp</a>
    </div>
</body>
</html>
