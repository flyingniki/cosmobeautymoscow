<x-layouts.app
    :title="$category->meta_title ?: $category->title"
    :description="$category->meta_description ?: strip_tags($category->intro ?? '')"
    :og-image="$category->image_url">

    <section class="mx-auto max-w-5xl px-4 pb-5 pt-12 text-center sm:px-6 sm:pt-16">
        <nav class="text-xs font-medium uppercase tracking-[0.12em] text-ink/60" aria-label="Хлебные крошки">
            <a href="{{ route('home') }}" class="hover:text-gold">Главная</a> / <span>Процедуры</span>
        </nav>
        <h1 class="mx-auto mt-5 max-w-4xl text-4xl leading-tight text-moss sm:text-5xl lg:text-6xl">{{ $category->title }}</h1>
        @if ($category->intro)
            <div class="prose-content mx-auto mt-5 max-w-2xl text-base text-ink/70 sm:text-lg">{!! str($category->intro)->sanitizeHtml() !!}</div>
        @endif
    </section>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:space-y-8 sm:px-6">
        @foreach ($procedures as $procedure)
            <article class="grid items-start gap-8 rounded-[2rem] border border-nude/50 bg-white/80 p-6 shadow-[0_12px_40px_-30px_rgba(52,68,59,0.35)] sm:gap-10 sm:p-10 {{ $procedure->image_url ? ($loop->even ? 'lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]' : 'lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]') : '' }}">
                @if ($procedure->image_url)
                    <img src="{{ $procedure->image_url }}" alt="{{ $procedure->title }}" loading="lazy" width="700" height="500"
                         class="aspect-[4/3] w-full rounded-[1.4rem] bg-sand object-cover lg:sticky lg:top-28 {{ $loop->even ? 'lg:order-2' : '' }}">
                @endif
                <div class="{{ $procedure->image_url ? 'min-w-0' : 'mx-auto w-full max-w-3xl' }}">
                    <h2 class="max-w-2xl text-2xl leading-snug text-moss sm:text-3xl">{{ $procedure->title }}</h2>
                    <div class="prose-content mt-6">{!! str($procedure->description)->sanitizeHtml() !!}</div>
                    <a href="{{ route('procedures.show', $category) }}#booking" class="btn btn-primary mt-7">Записаться</a>
                </div>
            </article>
        @endforeach

        @if ($category->contraindications)
            <aside class="rounded-[2rem] border border-nude/60 bg-sand/60 p-6 sm:p-10">
                <h2 class="mb-5 text-2xl text-moss sm:text-3xl">Противопоказания</h2>
                <div class="prose-content prose-contraindications">{!! str($category->contraindications)->sanitizeHtml() !!}</div>
            </aside>
        @endif
    </div>

    <div class="mt-12">
        @include('partials.booking-form', ['selected' => $category->id])
    </div>
</x-layouts.app>
