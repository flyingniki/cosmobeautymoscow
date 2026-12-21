<x-layouts.app
    :title="$category->meta_title ?: $category->title"
    :description="$category->meta_description ?: $category->intro"
    :og-image="$category->image_url">

    <section class="mx-auto max-w-5xl px-4 pb-6 pt-12 text-center sm:px-6">
        <nav class="text-xs text-ink/60" aria-label="Хлебные крошки">
            <a href="{{ route('home') }}" class="hover:text-gold">Главная</a> / <span>Процедуры</span>
        </nav>
        <h1 class="mt-4 text-4xl sm:text-5xl">{{ $category->title }}</h1>
        @if ($category->intro)
            <p class="mx-auto mt-4 max-w-2xl text-ink/70">{{ $category->intro }}</p>
        @endif
    </section>

    <div class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6">
        @foreach ($procedures as $procedure)
            <article class="grid items-center gap-8 rounded-[2rem] bg-sand p-6 sm:p-10 lg:grid-cols-2">
                @if ($procedure->image_url)
                    <img src="{{ $procedure->image_url }}" alt="{{ $procedure->title }}" loading="lazy" width="700" height="500"
                         class="w-full rounded-3xl object-cover shadow-md {{ $loop->even ? 'lg:order-2' : '' }}">
                @endif
                <div class="{{ $procedure->image_url ? '' : 'lg:col-span-2' }}">
                    <h2 class="text-2xl sm:text-3xl">{{ $procedure->title }}</h2>
                    <div class="prose-content mt-4 text-ink/80">{!! $procedure->description !!}</div>
                    <a href="{{ route('procedures.show', $category) }}#booking" class="btn btn-primary mt-4">Записаться</a>
                </div>
            </article>
        @endforeach

        @if ($category->contraindications)
            <aside class="rounded-3xl border border-nude p-6 text-sm sm:p-8">
                <h2 class="mb-3 text-xs font-sans font-semibold uppercase tracking-[0.2em] text-gold">Противопоказания</h2>
                <div class="prose-content italic text-ink/70">{!! $category->contraindications !!}</div>
            </aside>
        @endif
    </div>

    <div class="mt-12">
        @include('partials.booking-form', ['selected' => $category->id])
    </div>
</x-layouts.app>
