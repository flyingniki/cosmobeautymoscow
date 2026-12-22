<x-layouts.app
    title="Контакты косметолога в Москве на Кантемировской"
    description="Контакты косметолога в Москве на Кантемировской.">

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="text-center text-4xl leading-tight text-moss sm:text-5xl lg:text-6xl">Контакты</h1>

        <div class="mt-10 flex flex-wrap justify-center gap-4 text-sm">
            <a href="tel:{{ $site->phone }}" class="btn btn-primary">{{ $site->phone_display }}</a>
            @if ($site->telegram)<a href="{{ $site->telegram }}" rel="noopener" class="btn btn-outline">Telegram</a>@endif
            @if ($site->max)<a href="{{ $site->max }}" rel="noopener" class="btn btn-outline">MAX</a>@endif
            @if ($site->whatsapp)<a href="{{ $site->whatsapp }}" class="btn btn-outline">WhatsApp</a>@endif
            @if ($site->instagram)<a href="{{ $site->instagram }}" rel="noopener" class="btn btn-outline">Instagram {{ $site->instagram_handle }}</a>@endif
        </div>

        <div class="mx-auto mt-12 grid max-w-4xl gap-8 {{ count($site->locations ?? []) > 1 ? 'md:grid-cols-2' : '' }}">
            @foreach ($site->locations ?? [] as $location)
                <div class="overflow-hidden rounded-[2rem] border border-nude/50 bg-white">
                    <iframe src="{{ $location['map'] }}" title="{{ $location['title'] }}" loading="lazy" class="h-72 w-full border-0 sm:h-96" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="p-7 sm:p-8">
                        <h2 class="text-2xl text-moss">{{ $location['title'] }}</h2>
                        <p class="mt-2 leading-relaxed text-ink/70">{{ $location['address'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="mt-8">@include('partials.booking-form')</div>
</x-layouts.app>
