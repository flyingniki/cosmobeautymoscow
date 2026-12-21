<x-layouts.app
    title="Косметолог в Москве: процедуры для лица и тела на Кантемировской и Юго-Западной"
    :description="$site->meta_description">

    <section class="mx-auto grid max-w-7xl items-center gap-10 overflow-x-clip px-4 py-12 sm:px-6 lg:grid-cols-2 lg:py-20">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gold">{{ $site->hero_eyebrow }}</p>
            <h1 class="mt-4 text-4xl leading-tight sm:text-5xl lg:text-6xl">{!! nl2br(e($site->hero_title)) !!}</h1>
            <p class="mt-6 max-w-md text-lg text-ink/70">{{ $site->hero_text }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#booking" class="btn btn-primary">Записаться</a>
                <a href="{{ route('price') }}" class="btn btn-outline">Цены</a>
            </div>
        </div>
        @if ($site->hero_image_url)
            <div class="relative">
                <div class="absolute -inset-3 -z-10 rotate-2 rounded-[2.5rem] bg-nude/50"></div>
                <img src="{{ $site->hero_image_url }}" alt="{{ $site->site_name }}" width="800" height="900"
                     class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-xl">
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl sm:text-4xl">{{ $site->procedures_title }}</h2>
            <p class="mt-4 text-ink/70">{{ $site->procedures_text }}</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('procedures.show', $category) }}" class="group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-nude/60 transition hover:-translate-y-1 hover:shadow-xl">
                    @if ($category->image_url)
                        <img src="{{ $category->image_url }}" alt="{{ $category->title }}" loading="lazy" width="400" height="300"
                             class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                    @endif
                    <div class="p-5">
                        <h3 class="text-lg leading-snug">{{ $category->title }}</h3>
                        <span class="mt-2 inline-block text-sm text-gold">Подробнее →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="my-16 bg-sand py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-center text-3xl sm:text-4xl">{{ $site->advantages_title }}</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ($site->advantages ?? [] as $i => $advantage)
                    <div class="rounded-3xl bg-cream p-8">
                        <span class="font-serif text-4xl text-gold">0{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-xl">{{ $advantage['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $advantage['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.booking-form')
</x-layouts.app>
