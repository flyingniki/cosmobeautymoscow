<x-layouts.app
    title="Контакты косметолога в Москве: Кантемировская и Юго-Западная"
    description="Бесплатная консультация косметолога в Москве на Кантемировской и Юго-Западной.">

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <h1 class="text-center text-4xl sm:text-5xl">Контакты</h1>

        <div class="mt-10 flex flex-wrap justify-center gap-4 text-sm">
            <a href="tel:{{ $site->phone }}" class="btn btn-primary">{{ $site->phone_display }}</a>
            @if ($site->whatsapp)<a href="{{ $site->whatsapp }}" class="btn btn-outline">WhatsApp</a>@endif
            @if ($site->instagram)<a href="{{ $site->instagram }}" rel="noopener" class="btn btn-outline">Instagram {{ $site->instagram_handle }}</a>@endif
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            @foreach ($site->locations ?? [] as $location)
                <div class="overflow-hidden rounded-3xl bg-sand">
                    <iframe src="{{ $location['map'] }}" title="{{ $location['title'] }}" loading="lazy" class="h-72 w-full border-0" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="p-6">
                        <h2 class="text-xl">{{ $location['title'] }}</h2>
                        <p class="mt-1 text-sm text-ink/70">{{ $location['address'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-8">@include('partials.booking-form')</div>
</x-layouts.app>
