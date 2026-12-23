<x-layouts.app
    title="Косметолог в Москве: процедуры для лица и тела на Кантемировской"
    :description="$site->meta_description">

    <section class="mx-auto grid max-w-7xl items-center gap-10 overflow-x-clip px-4 py-12 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:py-20">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.24em] text-gold-dark">{{ $site->hero_eyebrow }}</p>
            <h1 class="mt-5 text-4xl leading-tight text-moss sm:text-5xl lg:text-6xl">{!! nl2br(e($site->hero_title)) !!}</h1>
            <div class="prose-content mt-6 max-w-md text-lg text-ink/70">{!! str($site->hero_text)->sanitizeHtml() !!}</div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#booking" class="btn btn-primary">Записаться</a>
                <a href="{{ route('price') }}" class="btn btn-outline">Цены</a>
            </div>
        </div>
        @if ($site->hero_image_url)
            <div class="relative">
                <div class="absolute -inset-3 -z-10 rotate-2 rounded-[2.5rem] bg-nude/50"></div>
                <img src="{{ $site->hero_image_url }}" alt="{{ $site->site_name }}" width="800" height="900"
                     class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-[0_24px_70px_-35px_rgba(52,68,59,0.5)]">
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl text-moss sm:text-4xl">{{ $site->procedures_title }}</h2>
            <div class="prose-content mt-5 text-ink/70 sm:text-lg">{!! str($site->procedures_text)->sanitizeHtml() !!}</div>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('procedures.show', $category) }}" class="group overflow-hidden rounded-[1.75rem] border border-nude/50 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    @if ($category->image_url)
                        <img src="{{ $category->image_url }}" alt="{{ $category->title }}" loading="lazy" width="400" height="300"
                             class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl leading-snug text-moss">{{ $category->title }}</h3>
                        <span class="mt-3 inline-block text-sm font-medium text-gold-dark">Подробнее →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="my-16 border-y border-nude/40 bg-sand/60 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-center text-3xl text-moss sm:text-4xl">{{ $site->advantages_title }}</h2>
            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ($site->advantages ?? [] as $i => $advantage)
                    <div class="rounded-[1.75rem] border border-nude/40 bg-cream/90 p-8">
                        <span class="font-serif text-4xl text-gold">0{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-xl text-moss">{{ $advantage['title'] }}</h3>
                        <div class="prose-content mt-3 text-sm text-ink/70">{!! str($advantage['text'])->sanitizeHtml() !!}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.booking-form')
</x-layouts.app>
